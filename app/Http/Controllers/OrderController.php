<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Exceptions\InsufficientFundsException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Http\Requests\PayOrderRequest;
use App\Http\Requests\RequestReturnRequest;
use App\Http\Requests\ShipOrderRequest;
use App\Models\Listing;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orders,
        private readonly WalletService $wallets,
    ) {}

    /** Reserve a fixed-price listing for the buyer and send them to the payment step. */
    public function checkout(Listing $listing, Request $request): RedirectResponse
    {
        try {
            $order = $this->orders->reserve($listing, $request->user());
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['listing' => $e->getMessage()]);
        }

        return redirect()->route('orders.pay', $order);
    }

    public function pay(Order $order, Request $request): View|RedirectResponse
    {
        $this->authorize('pay', $order);

        if ($order->status !== OrderStatus::PendingPayment) {
            return redirect()->route('orders.show', $order);
        }

        $order->load('listing');
        $walletBalanceCents = $this->wallets->walletFor($request->user())->balance_cents;

        return view('orders.pay', ['order' => $order, 'walletBalanceCents' => $walletBalanceCents]);
    }

    public function processPayment(PayOrderRequest $request, Order $order): RedirectResponse
    {
        $data = $request->validated();

        try {
            $this->orders->pay(
                $order,
                $request->user(),
                PaymentMethod::from($data['payment_method']),
                $request->shippingData(),
                cardNumber: $data['card_number'] ?? null,
                cardExpiry: $data['card_expiry'] ?? null,
                cardCvv: $data['card_cvv'] ?? null,
            );
        } catch (InsufficientFundsException $e) {
            return back()->withErrors(['payment' => $e->getMessage()])->withInput();
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['payment' => $e->getMessage()])->withInput();
        }

        return redirect()->route('orders.show', $order)->with('status', 'Apmokėta! Lėšos saugomos BaiBai, kol patvirtinsite prekės gavimą.');
    }

    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'purchases') === 'sales' ? 'sales' : 'purchases';
        $user = $request->user();

        $orders = ($tab === 'sales' ? $user->sales() : $user->purchases())
            ->with('listing')
            ->latest()
            ->paginate(15);

        return view('orders.index', ['orders' => $orders, 'tab' => $tab]);
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load(['listing', 'buyer', 'seller', 'statusHistories.actor']);

        return view('orders.show', ['order' => $order]);
    }

    public function ship(ShipOrderRequest $request, Order $order): RedirectResponse
    {
        try {
            $this->orders->ship($order, $request->user(), $request->validated('tracking_number'));
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('status', 'Pažymėta kaip išsiųsta.');
    }

    public function confirmDelivery(Order $order, Request $request): RedirectResponse
    {
        $this->authorize('confirmDelivery', $order);

        try {
            $this->orders->confirmDelivery($order, $request->user());
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('status', 'Ačiū! Gavimas patvirtintas.');
    }

    public function requestReturn(RequestReturnRequest $request, Order $order): RedirectResponse
    {
        try {
            $this->orders->requestReturn($order, $request->user(), $request->validated('reason'));
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('status', 'Prašymas grąžinti išsiųstas pardavėjui.');
    }

    public function approveReturn(Order $order, Request $request): RedirectResponse
    {
        $this->authorize('respondToReturn', $order);

        try {
            $this->orders->approveReturn($order, $request->user());
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('status', 'Grąžinimas patvirtintas, lėšos grąžintos pirkėjui.');
    }

    public function rejectReturn(Order $order, Request $request): RedirectResponse
    {
        $this->authorize('respondToReturn', $order);

        try {
            $this->orders->rejectReturn($order, $request->user());
        } catch (InvalidOrderTransitionException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('status', 'Grąžinimas atmestas. Ginčas perduotas BaiBai administracijai.');
    }
}
