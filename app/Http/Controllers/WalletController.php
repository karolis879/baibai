<?php

namespace App\Http\Controllers;

use App\Enums\WalletTransactionReason;
use App\Exceptions\InsufficientFundsException;
use App\Http\Requests\WithdrawRequest;
use App\Services\WalletService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function __construct(private readonly WalletService $wallets) {}

    public function show(Request $request): View
    {
        $wallet = $this->wallets->walletFor($request->user());
        $transactions = $wallet->transactions()->with('order')->paginate(20);

        return view('wallet.show', ['wallet' => $wallet, 'transactions' => $transactions]);
    }

    public function withdraw(WithdrawRequest $request): RedirectResponse
    {
        $amountCents = Money::toCents((string) $request->validated('amount'));
        $iban = strtoupper(str_replace(' ', '', $request->validated('iban')));

        try {
            $this->wallets->debit(
                $request->user(),
                $amountCents,
                WalletTransactionReason::Withdrawal,
                meta: ['iban' => substr($iban, 0, 4).str_repeat('*', max(0, strlen($iban) - 8)).substr($iban, -4)],
            );
        } catch (InsufficientFundsException $e) {
            return back()->withErrors(['amount' => $e->getMessage()]);
        }

        return redirect()->route('wallet.show')->with('status', 'Lėšos išsiųstos į jūsų banko sąskaitą.');
    }
}
