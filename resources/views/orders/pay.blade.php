<x-app-layout>
    <div class="container max-w-3xl py-8" x-data="{ method: '{{ old('payment_method', $walletBalanceCents >= $order->amount_cents ? 'wallet' : 'card') }}' }">
        <a href="{{ route('listings.show', $order->listing) }}"
           class="flex items-center gap-2 text-muted-foreground hover:text-foreground transition-colors mb-6">
            ← Grįžti į skelbimą
        </a>

        <div class="bg-card rounded-xl p-6 shadow-card mb-6">
            <h1 class="font-display text-2xl font-bold text-foreground mb-1">Apmokėjimas</h1>
            <p class="text-muted-foreground mb-4">{{ $order->listing->title }}</p>
            <div class="flex items-center justify-between text-lg">
                <span class="text-muted-foreground">Suma</span>
                <span class="font-bold text-primary">€{{ number_format($order->amount_euros, 2, ',', '.') }}</span>
            </div>
            <p class="text-xs text-muted-foreground mt-2">
                Turi apmokėti iki {{ $order->payment_due_at?->format('Y-m-d H:i') }}, kitaip rezervacija atšaukiama.
            </p>
        </div>

        @error('payment')
            <div class="rounded-lg bg-destructive/10 border border-destructive/30 text-destructive text-sm p-4 mb-6">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('orders.pay.store', $order) }}" class="space-y-6">
            @csrf

            <div class="bg-card rounded-xl p-6 shadow-card space-y-4">
                <h2 class="font-semibold text-lg text-foreground">Pristatymo adresas</h2>
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="shipping_name">Vardas, pavardė *</label>
                    <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 @error('shipping_name') border-red-500 @enderror"
                           id="shipping_name" name="shipping_name" value="{{ old('shipping_name', $order->buyer->name) }}" required>
                    @error('shipping_name')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="shipping_address">Adresas *</label>
                    <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 @error('shipping_address') border-red-500 @enderror"
                           id="shipping_address" name="shipping_address" value="{{ old('shipping_address') }}" required>
                    @error('shipping_address')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="shipping_city">Miestas *</label>
                        <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 @error('shipping_city') border-red-500 @enderror"
                               id="shipping_city" name="shipping_city" value="{{ old('shipping_city') }}" required>
                        @error('shipping_city')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="shipping_postal_code">Pašto kodas *</label>
                        <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 @error('shipping_postal_code') border-red-500 @enderror"
                               id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" required>
                        @error('shipping_postal_code')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="shipping_phone">Telefonas</label>
                    <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 @error('shipping_phone') border-red-500 @enderror"
                           id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone') }}">
                    @error('shipping_phone')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="bg-card rounded-xl p-6 shadow-card space-y-4">
                <h2 class="font-semibold text-lg text-foreground">Mokėjimo būdas</h2>

                <label class="flex items-center gap-3 rounded-lg border-2 p-4 cursor-pointer"
                       :class="method === 'wallet' ? 'border-primary bg-primary/5' : 'border-border'">
                    <input type="radio" name="payment_method" value="wallet" x-model="method">
                    <span class="flex-1">
                        <span class="block font-medium text-foreground">BaiBai piniginė</span>
                        <span class="block text-sm text-muted-foreground">Balansas: €{{ number_format($walletBalanceCents / 100, 2, ',', '.') }}</span>
                    </span>
                </label>

                <label class="flex items-center gap-3 rounded-lg border-2 p-4 cursor-pointer"
                       :class="method === 'card' ? 'border-primary bg-primary/5' : 'border-border'">
                    <input type="radio" name="payment_method" value="card" x-model="method">
                    <span class="font-medium text-foreground">Banko kortelė</span>
                </label>

                <div x-show="method === 'card'" x-cloak class="space-y-4 pt-2 border-t border-border">
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="card_number">Kortelės numeris *</label>
                        <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 @error('card_number') border-red-500 @enderror"
                               id="card_number" name="card_number" value="{{ old('card_number') }}" placeholder="4242 4242 4242 4242" autocomplete="cc-number">
                        @error('card_number')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                        <p class="text-xs text-muted-foreground">Testavimui: 4242 4242 4242 4242 (pavyks) arba 4000 0000 0000 0002 (bus atmesta).</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-medium" for="card_expiry">Galiojimas (MM/YY) *</label>
                            <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 @error('card_expiry') border-red-500 @enderror"
                                   id="card_expiry" name="card_expiry" value="{{ old('card_expiry') }}" placeholder="12/30" autocomplete="cc-exp">
                            @error('card_expiry')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium" for="card_cvv">CVV *</label>
                            <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 @error('card_cvv') border-red-500 @enderror"
                                   id="card_cvv" name="card_cvv" value="{{ old('card_cvv') }}" placeholder="123" autocomplete="cc-csc">
                            @error('card_cvv')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        Tai simuliuota mokėjimo forma demonstracijai — kortelės duomenys niekur nesaugomi.
                    </p>
                </div>
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium h-12 rounded-md px-8 w-full bg-primary text-primary-foreground hover:bg-primary/90">
                Apmokėti €{{ number_format($order->amount_euros, 2, ',', '.') }}
            </button>
        </form>
    </div>
</x-app-layout>
