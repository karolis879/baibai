<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingRequest;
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
        ]);

        return view('product-page', [
            'listing' => $listing,
        ]);
    }

    public function create(): View
    {
        return view('sell-product');
    }

    public function store(StoreListingRequest $request): RedirectResponse
    {
        $data = $request->validated();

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

    private function nullableString(?string $value): ?string
    {
        $value = $value !== null ? trim($value) : null;

        return $value === '' ? null : $value;
    }
}

