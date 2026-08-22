<x-app-layout>
    @php
        $isBuyer = $order->isBuyer(auth()->user());
        $isSeller = $order->isSeller(auth()->user());
    @endphp
    <div class="container max-w-3xl py-8">
        <a href="{{ route('orders.index', ['tab' => $isSeller && ! $isBuyer ? 'sales' : 'purchases']) }}"
           class="flex items-center gap-2 text-muted-foreground hover:text-foreground transition-colors mb-6">
            ← Mano užsakymai
        </a>

        @if (session('status'))
            <div class="rounded-lg bg-success/10 border border-success/30 text-success text-sm p-4 mb-6">{{ session('status') }}</div>
        @endif
        @error('order')
            <div class="rounded-lg bg-destructive/10 border border-destructive/30 text-destructive text-sm p-4 mb-6">{{ $message }}</div>
        @enderror

        <div class="bg-card rounded-xl p-6 shadow-card mb-6">
            <div class="flex items-start justify-between gap-4 mb-2">
                <h1 class="font-display text-2xl font-bold text-foreground">{{ $order->listing->title }}</h1>
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold shrink-0">{{ $order->status->label() }}</span>
            </div>
            <p class="text-muted-foreground text-sm mb-4">Užsakymas #{{ $order->id }} · {{ $order->created_at->format('Y-m-d H:i') }}</p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <div class="text-muted-foreground">Suma</div>
                    <div class="font-medium">€{{ number_format($order->amount_euros, 2, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-muted-foreground">Pirkėjas</div>
                    <div class="font-medium">{{ $order->buyer->name }}</div>
                </div>
                <div>
                    <div class="text-muted-foreground">Pardavėjas</div>
                    <div class="font-medium">{{ $order->seller->name }}</div>
                </div>
                @if ($order->tracking_number)
                    <div>
                        <div class="text-muted-foreground">Sekimo nr.</div>
                        <div class="font-medium">{{ $order->tracking_number }}</div>
                    </div>
                @endif
            </div>

            @if ($order->shipping_address)
                <div class="mt-4 pt-4 border-t border-border text-sm">
                    <div class="text-muted-foreground mb-1">Pristatymo adresas</div>
                    <div>{{ $order->shipping_name }}, {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</div>
                </div>
            @endif
        </div>

        {{-- Role-conditional actions --}}
        <div class="bg-card rounded-xl p-6 shadow-card mb-6 space-y-4">
            <h2 class="font-semibold text-lg text-foreground">Veiksmai</h2>

            @if ($isSeller && $order->status->value === 'paid')
                <form method="POST" action="{{ route('orders.ship', $order) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="tracking_number" placeholder="Sekimo numeris"
                           class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11">
                    <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-11 rounded-md px-6 bg-primary text-primary-foreground hover:bg-primary/90 shrink-0">
                        Pažymėti kaip išsiųsta
                    </button>
                </form>
            @endif

            @if ($isBuyer && $order->status->value === 'shipped')
                <form method="POST" action="{{ route('orders.confirm-delivery', $order) }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-11 rounded-md px-6 bg-primary text-primary-foreground hover:bg-primary/90 w-full">
                        Patvirtinti gavimą
                    </button>
                </form>
                <p class="text-xs text-muted-foreground">Jei nepatvirtinsi, gavimas bus patvirtintas automatiškai po {{ config('marketplace.auto_confirm_days') }} d.</p>
            @endif

            @if ($isBuyer && $order->status->value === 'delivered')
                <div>
                    <p class="text-sm text-muted-foreground mb-3">
                        Grąžinimo laikotarpis baigiasi {{ $order->return_window_ends_at?->format('Y-m-d H:i') }}.
                        Jei viskas gerai, nieko daryti nereikia — lėšos automatiškai bus išmokėtos pardavėjui.
                    </p>
                    <form method="POST" action="{{ route('orders.return.request', $order) }}" class="space-y-2">
                        @csrf
                        <textarea name="reason" rows="2" placeholder="Grąžinimo priežastis"
                                  class="flex w-full rounded-md border border-input bg-background px-3 py-2 @error('reason') border-red-500 @enderror">{{ old('reason') }}</textarea>
                        @error('reason')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                        <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-11 rounded-md px-6 border border-destructive text-destructive hover:bg-destructive/10">
                            Prašyti grąžinimo
                        </button>
                    </form>
                </div>
            @endif

            @if ($isSeller && $order->status->value === 'return_requested')
                <div>
                    <p class="text-sm text-muted-foreground mb-3"><strong>Priežastis:</strong> {{ $order->return_reason }}</p>
                    <div class="flex gap-3">
                        <form method="POST" action="{{ route('orders.return.approve', $order) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-11 rounded-md px-6 bg-primary text-primary-foreground hover:bg-primary/90">
                                Patvirtinti grąžinimą
                            </button>
                        </form>
                        <form method="POST" action="{{ route('orders.return.reject', $order) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-11 rounded-md px-6 border border-destructive text-destructive hover:bg-destructive/10">
                                Atmesti (perduoti ginčą)
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($order->status->value === 'pending_payment' && $isBuyer)
                <a href="{{ route('orders.pay', $order) }}"
                   class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-11 rounded-md px-6 bg-primary text-primary-foreground hover:bg-primary/90">
                    Apmokėti
                </a>
            @endif

            @if ($order->status->value === 'disputed')
                <p class="text-sm text-muted-foreground">Šis užsakymas yra ginčo statuse. BaiBai administracija jį peržiūri ir priims sprendimą.</p>
            @endif

            @if (in_array($order->status->value, ['completed', 'refunded', 'cancelled']))
                <p class="text-sm text-muted-foreground">Šis užsakymas užbaigtas, daugiau veiksmų atlikti negalima.</p>
            @endif
        </div>

        <div class="bg-card rounded-xl p-6 shadow-card">
            <h2 class="font-semibold text-lg text-foreground mb-4">Užsakymo istorija</h2>
            <ol class="space-y-4">
                @foreach ($order->statusHistories as $history)
                    <li class="flex gap-3 text-sm">
                        <div class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></div>
                        <div>
                            <div class="font-medium text-foreground">{{ $history->to_status->label() }}</div>
                            <div class="text-muted-foreground">
                                {{ $history->actor?->name ?? 'BaiBai sistema' }} · {{ $history->created_at->format('Y-m-d H:i') }}
                                @if ($history->note)
                                    · {{ $history->note }}
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</x-app-layout>
