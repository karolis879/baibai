<x-app-layout>
    @php
        $statusLabels = [
            'active' => 'Aktyvus',
            'pending_payment' => 'Rezervuota',
            'sold' => 'Parduota',
            'ended' => 'Baigėsi',
            'ended_no_sale' => 'Baigėsi be pardavimo',
            'cancelled' => 'Atšaukta',
        ];
        $statusColors = [
            'active' => 'bg-success/10 text-success',
            'pending_payment' => 'bg-accent/10 text-accent',
            'sold' => 'bg-primary/10 text-primary',
            'ended' => 'bg-muted text-muted-foreground',
            'ended_no_sale' => 'bg-muted text-muted-foreground',
            'cancelled' => 'bg-destructive/10 text-destructive',
        ];
    @endphp
    <div class="container py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="font-display text-3xl font-bold text-foreground">Mano skelbimai</h1>
            <a href="{{ route('listings.create') }}"
               class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium h-10 rounded-md px-5 bg-primary text-primary-foreground hover:bg-primary/90">
                + Naujas skelbimas
            </a>
        </div>

        <div class="flex gap-2 mb-6 border-b border-border">
            <a href="{{ route('listings.mine', ['type' => 'all']) }}"
               class="px-4 py-2 text-sm font-medium border-b-2 {{ $type === 'all' ? 'border-primary text-primary' : 'border-transparent text-muted-foreground' }}">
                Visi ({{ $fixedCount + $auctionCount }})
            </a>
            <a href="{{ route('listings.mine', ['type' => 'fixed']) }}"
               class="px-4 py-2 text-sm font-medium border-b-2 {{ $type === 'fixed' ? 'border-primary text-primary' : 'border-transparent text-muted-foreground' }}">
                Fiksuota kaina ({{ $fixedCount }})
            </a>
            <a href="{{ route('listings.mine', ['type' => 'auction']) }}"
               class="px-4 py-2 text-sm font-medium border-b-2 {{ $type === 'auction' ? 'border-primary text-primary' : 'border-transparent text-muted-foreground' }}">
                Aukcionai ({{ $auctionCount }})
            </a>
        </div>

        <div class="space-y-4">
            @forelse ($listings as $listing)
                <div class="bg-card rounded-xl p-4 shadow-card flex items-center gap-4">
                    <img src="{{ $listing->primaryImageUrl ?? '' }}" alt="{{ $listing->title }}"
                         class="w-20 h-20 rounded-lg object-cover shrink-0 bg-muted">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-medium text-foreground truncate">{{ $listing->title }}</span>
                            @if ($listing->isAuction())
                                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs shrink-0">Aukcionas</span>
                            @endif
                        </div>
                        <div class="text-sm text-muted-foreground">
                            €{{ number_format((float) $listing->price, 2, ',', '.') }}
                            @if ($listing->isAuction())
                                · {{ $listing->bids_count }} statymai
                                @if ($listing->status->value === 'active')
                                    · baigiasi {{ $listing->auction_ends_at?->format('Y-m-d H:i') }}
                                @endif
                            @endif
                        </div>
                    </div>
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold shrink-0 {{ $statusColors[$listing->status->value] ?? 'bg-muted text-muted-foreground' }}">
                        {{ $statusLabels[$listing->status->value] ?? $listing->status->value }}
                    </span>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('listings.show', $listing) }}"
                           class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-9 rounded-md px-4 border border-input bg-background hover:bg-accent">
                            Peržiūrėti
                        </a>
                        @can('update', $listing)
                            <a href="{{ route('listings.edit', $listing) }}"
                               class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-9 rounded-md px-4 border border-input bg-background hover:bg-accent">
                                Redaguoti
                            </a>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="text-center py-16">
                    <p class="text-muted-foreground mb-4">
                        @if ($type === 'auction')
                            Kol kas neturi aukcionų.
                        @elseif ($type === 'fixed')
                            Kol kas neturi fiksuotos kainos skelbimų.
                        @else
                            Kol kas neturi skelbimų.
                        @endif
                    </p>
                    <a href="{{ route('listings.create') }}"
                       class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium h-10 rounded-md px-5 bg-primary text-primary-foreground hover:bg-primary/90">
                        Sukurti skelbimą
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $listings->links() }}</div>
    </div>
</x-app-layout>
