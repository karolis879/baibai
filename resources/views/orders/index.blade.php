<x-app-layout>
    <div class="container py-8">
        <h1 class="font-display text-3xl font-bold text-foreground mb-6">Mano užsakymai</h1>

        <div class="flex gap-2 mb-6 border-b border-border">
            <a href="{{ route('orders.index', ['tab' => 'purchases']) }}"
               class="px-4 py-2 text-sm font-medium border-b-2 {{ $tab === 'purchases' ? 'border-primary text-primary' : 'border-transparent text-muted-foreground' }}">
                Mano pirkimai
            </a>
            <a href="{{ route('orders.index', ['tab' => 'sales']) }}"
               class="px-4 py-2 text-sm font-medium border-b-2 {{ $tab === 'sales' ? 'border-primary text-primary' : 'border-transparent text-muted-foreground' }}">
                Mano pardavimai
            </a>
        </div>

        <div class="space-y-4">
            @forelse ($orders as $order)
                <a href="{{ route('orders.show', $order) }}"
                   class="block bg-card rounded-xl p-5 shadow-card hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <div class="font-medium text-foreground truncate">{{ $order->listing->title }}</div>
                            <div class="text-sm text-muted-foreground">{{ $order->created_at->format('Y-m-d H:i') }}</div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="font-semibold text-foreground">€{{ number_format($order->amount_euros, 2, ',', '.') }}</div>
                            <div class="text-xs inline-flex items-center rounded-full border px-2 py-0.5 mt-1">{{ $order->status->label() }}</div>
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-muted-foreground">Kol kas užsakymų nėra.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
