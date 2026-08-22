<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidBidException;
use App\Http\Requests\PlaceBidRequest;
use App\Models\Listing;
use App\Services\BiddingService;
use Illuminate\Http\RedirectResponse;

class BidController extends Controller
{
    public function __construct(private readonly BiddingService $bidding) {}

    public function store(PlaceBidRequest $request, Listing $listing): RedirectResponse
    {
        try {
            $this->bidding->placeBid($listing, $request->user(), (float) $request->validated('amount'));
        } catch (InvalidBidException $e) {
            return back()->withErrors(['amount' => $e->getMessage()]);
        }

        return redirect()->route('listings.show', $listing)->with('status', 'Statymas priimtas!');
    }
}
