<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $city = trim((string) $request->query('city', ''));
        $city = mb_strtolower($city, 'UTF-8');

        $totalListings = Listing::query()->count();
        $verifiedSellers = Listing::query()
            ->select('user_id')
            ->distinct()
            ->count('user_id');

        $listings = Listing::query()
            ->with(['primaryImage', 'user'])
            ->whereIn('status', ['active', 'pending_payment'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($where) use ($q) {
                    $where->where('title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($city !== '', function ($query) use ($city) {
                $query->where('city', $city);
            })
            ->latest()
            ->take(24)
            ->get();

        return view('landing-page', [
            'listings' => $listings,
            'q' => $q,
            'city' => $city,
            'totalListings' => $totalListings,
            'verifiedSellers' => $verifiedSellers,
        ]);
    }

    public function show(Listing $listing): View
    {
        $listing->load([
            'images',
            'primaryImage',
            'user' => function ($query) {
                $query->withCount('listings');
            },
            'bids' => function ($query) {
                $query->with('user')->latest()->limit(10);
            },
        ]);

        return view('product-page', [
            'listing' => $listing,
        ]);
    }

    public function create(): View
    {
        return view('sell-product');
    }

    /** The current user's own listings — every status/type, not just ones that have sold. */
    public function mine(Request $request): View
    {
        $type = $request->query('type');
        $type = in_array($type, ['fixed', 'auction'], true) ? $type : 'all';

        $listings = Listing::query()
            ->where('user_id', $request->user()->id)
            ->with('primaryImage')
            ->withCount('bids')
            ->when($type !== 'all', fn ($query) => $query->where('listing_type', $type))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Listing::query()
            ->where('user_id', $request->user()->id)
            ->selectRaw('listing_type, count(*) as c')
            ->groupBy('listing_type')
            ->pluck('c', 'listing_type');

        return view('listings.mine', [
            'listings' => $listings,
            'type' => $type,
            'fixedCount' => (int) ($counts['fixed'] ?? 0),
            'auctionCount' => (int) ($counts['auction'] ?? 0),
        ]);
    }

    public function store(StoreListingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $isAuction = $data['listing_type'] === 'auction';

        $listing = Listing::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'category' => $data['category'],
            'condition' => $data['condition'],
            'description' => $data['description'],
            'price' => $data['price'],
            'city' => $data['city'],
            'phone' => $this->nullableString($data['phone'] ?? null),
            'email' => $this->nullableString($data['email'] ?? null),
            'listing_type' => $data['listing_type'],
            'starting_price' => $isAuction ? $data['price'] : null,
            'min_bid_increment' => $data['min_bid_increment'] ?? config('marketplace.default_min_bid_increment'),
            'buy_now_price' => $isAuction ? ($data['buy_now_price'] ?? null) : null,
            'reserve_price' => $isAuction ? ($data['reserve_price'] ?? null) : null,
            'auction_ends_at' => $isAuction ? now()->addDays((int) $data['auction_duration_days']) : null,
        ]);

        $files = $request->file('images');
        foreach ($files as $index => $file) {
            $path = $file->store("listings/{$listing->id}", 'public');

            $listing->images()->create([
                'path' => $path,
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }

        return redirect()->route('listings.show', $listing);
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);

        return view('edit-listing', ['listing' => $listing]);
    }

    public function update(UpdateListingRequest $request, Listing $listing): RedirectResponse
    {
        $data = $request->validated();

        $listing->update([
            'title' => $data['title'],
            'category' => $data['category'],
            'condition' => $data['condition'],
            'description' => $data['description'],
            'price' => $data['price'],
            'city' => $data['city'],
            'phone' => $this->nullableString($data['phone'] ?? null),
            'email' => $this->nullableString($data['email'] ?? null),
        ]);

        return redirect()->route('listings.show', $listing);
    }

    public function destroy(Listing $listing): RedirectResponse
    {
        $this->authorize('delete', $listing);

        $listing->delete();

        return redirect()->route('listings.index');
    }

    private function nullableString(?string $value): ?string
    {
        $value = $value !== null ? trim($value) : null;

        return $value === '' ? null : $value;
    }
}
