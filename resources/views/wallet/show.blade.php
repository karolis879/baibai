<x-app-layout>
    <div class="container max-w-3xl py-8">
        <h1 class="font-display text-3xl font-bold text-foreground mb-6">Piniginė</h1>

        @if (session('status'))
            <div class="rounded-lg bg-success/10 border border-success/30 text-success text-sm p-4 mb-6">{{ session('status') }}</div>
        @endif

        <div class="bg-card rounded-xl p-6 shadow-card mb-6">
            <div class="text-sm text-muted-foreground mb-1">Balansas</div>
            <div class="text-4xl font-bold text-primary">€{{ number_format($wallet->balance_euros, 2, ',', '.') }}</div>
        </div>

        <div class="bg-card rounded-xl p-6 shadow-card mb-6">
            <h2 class="font-semibold text-lg text-foreground mb-4">Išsigryninti</h2>
            @error('amount')
                <p class="text-sm text-red-500 mb-3">{{ $message }}</p>
            @enderror
            <form method="POST" action="{{ route('wallet.withdraw') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @csrf
                <input type="number" name="amount" min="1" step="0.01" placeholder="Suma (€)"
                       class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 sm:col-span-1">
                <input type="text" name="iban" placeholder="IBAN (pvz. LT12 3456 7890 1234 5678)"
                       class="flex w-full rounded-md border border-input bg-background px-3 py-2 h-11 sm:col-span-1">
                <button type="submit"
                        class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-11 rounded-md px-6 bg-primary text-primary-foreground hover:bg-primary/90 sm:col-span-1">
                    Išsigryninti
                </button>
            </form>
        </div>

        <div class="bg-card rounded-xl p-6 shadow-card">
            <h2 class="font-semibold text-lg text-foreground mb-4">Operacijų istorija</h2>
            <div class="space-y-2">
                @forelse ($transactions as $tx)
                    <div class="flex items-center justify-between py-2 text-sm border-b border-border last:border-0">
                        <div>
                            <div class="font-medium text-foreground">{{ $tx->reason->label() }}</div>
                            <div class="text-muted-foreground text-xs">{{ $tx->created_at->format('Y-m-d H:i') }}</div>
                        </div>
                        <div class="font-semibold {{ $tx->type->value === 'credit' ? 'text-success' : 'text-destructive' }}">
                            {{ $tx->type->value === 'credit' ? '+' : '-' }}€{{ number_format($tx->amount_euros, 2, ',', '.') }}
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-muted-foreground">Operacijų dar nėra.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>
