<x-app-layout>
    <div class="container py-8">
        <h1 class="font-display text-3xl font-bold text-foreground mb-6">Ginčai (Admin)</h1>

        @if (session('status'))
            <div class="rounded-lg bg-success/10 border border-success/30 text-success text-sm p-4 mb-6">{{ session('status') }}</div>
        @endif
        @error('order')
            <div class="rounded-lg bg-destructive/10 border border-destructive/30 text-destructive text-sm p-4 mb-6">{{ $message }}</div>
        @enderror

        <div class="space-y-4">
            @forelse ($orders as $order)
                <div class="bg-card rounded-xl p-6 shadow-card">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <div>
                            <div class="font-semibold text-foreground">{{ $order->listing->title }}</div>
                            <div class="text-sm text-muted-foreground">Užsakymas #{{ $order->id }} · €{{ number_format($order->amount_euros, 2, ',', '.') }}</div>
                        </div>
                        <a href="{{ route('orders.show', $order) }}" class="text-sm text-primary hover:underline">Peržiūrėti</a>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                        <div><div class="text-muted-foreground">Pirkėjas</div><div class="font-medium">{{ $order->buyer->name }}</div></div>
                        <div><div class="text-muted-foreground">Pardavėjas</div><div class="font-medium">{{ $order->seller->name }}</div></div>
                    </div>
                    @if ($order->return_reason)
                        <p class="text-sm text-muted-foreground mb-4"><strong>Grąžinimo priežastis:</strong> {{ $order->return_reason }}</p>
                    @endif
                    <div class="flex gap-3">
                        <form method="POST" action="{{ route('admin.disputes.resolve', $order) }}">
                            @csrf
                            <input type="hidden" name="resolution" value="release">
                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-10 rounded-md px-5 bg-primary text-primary-foreground hover:bg-primary/90">
                                Lėšas pardavėjui
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.disputes.resolve', $order) }}">
                            @csrf
                            <input type="hidden" name="resolution" value="refund">
                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-10 rounded-md px-5 border border-destructive text-destructive hover:bg-destructive/10">
                                Lėšas pirkėjui
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted-foreground">Aktyvių ginčų nėra.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
