<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DisputeController extends Controller
{
    public function __construct(private readonly OrderService $orders) {}

    public function index(): View
    {
        $orders = Order::query()
            ->where('status', OrderStatus::Disputed->value)
            ->with(['listing', 'buyer', 'seller'])
            ->latest('disputed_at')
            ->paginate(20);

        return view('admin.disputes.index', ['orders' => $orders]);
    }

    public function resolve(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'resolution' => ['required', 'string', Rule::in(['release', 'refund'])],
        ]);

        try {
            $this->orders->resolveDispute($order, $request->user(), $data['resolution']);
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('admin.disputes.index')->with('status', 'Ginčas išspręstas.');
    }
}
