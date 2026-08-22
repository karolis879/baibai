<x-shop-layout>
    @php
        $conditionLabels = [
            'new' => 'Naujas',
            'like-new' => 'Beveik naujas',
            'good' => 'Geros būklės',
            'fair' => 'Vidutinės būklės',
            'poor' => 'Blogos būklės',
        ];
    @endphp
    <div class="container">
    <a href="{{ route('listings.index') }}" class="flex items-center gap-2 text-muted-foreground hover:text-foreground transition-colors mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
             class="lucide lucide-arrow-left h-4 w-4">
            <path d="m12 19-7-7 7-7"></path>
            <path d="M19 12H5"></path>
        </svg>
        Grįžti
    </a>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card rounded-xl overflow-hidden shadow-card">
                <div class="relative aspect-[4/3]"><img
                        src="{{ $listing->primaryImageUrl ?? '' }}"
                        alt="{{ $listing->title }}" class="w-full h-full object-cover">
                    <button
                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-card/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-card transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide lucide-chevron-left h-5 w-5">
                            <path d="m15 18-6-6 6-6"></path>
                        </svg>
                    </button>
                    <button
                        class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-card/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-card transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide lucide-chevron-right h-5 w-5">
                            <path d="m9 18 6-6-6-6"></path>
                        </svg>
                    </button>
                    <div
                        class="absolute bottom-4 left-1/2 -translate-x-1/2 px-3 py-1.5 bg-foreground/80 text-background text-sm rounded-full">
                        1 / {{ max(1, $listing->images->count()) }}
                    </div>
                    <div class="absolute top-4 left-4 trust-badge">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide lucide-shield-check h-4 w-4">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                        <span>Patikrintas</span></div>
                </div>
                <div class="p-4 flex gap-2 overflow-x-auto">
                    @foreach($listing->images as $idx => $image)
                        @if($idx < 4)
                            <button
                                type="button"
                                class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 transition-colors {{ $idx === 0 ? 'border-primary' : 'border-transparent' }}">
                                <img
                                    src="{{ $image->url }}"
                                    alt="{{ $listing->title }}"
                                    class="w-full h-full object-cover">
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>
            <div class="bg-card rounded-xl p-6 shadow-card">
                <h2 class="font-semibold text-lg text-foreground mb-4">Aprašymas</h2>
                <p class="text-muted-foreground whitespace-pre-line leading-relaxed">
                    {{ $listing->description }}
                </p>
            </div>
            <div class="bg-accent/10 border border-accent/30 rounded-xl p-6">
                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         class="lucide lucide-triangle-alert h-5 w-5 text-accent flex-shrink-0 mt-0.5">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"></path>
                        <path d="M12 9v4"></path>
                        <path d="M12 17h.01"></path>
                    </svg>
                    <div><h3 class="font-semibold text-foreground mb-2">Saugumo patarimai</h3>
                        <ul class="text-sm text-muted-foreground space-y-1">
                            <li>• Visada mokėk tik per BaiBai — niekada tiesiogiai pardavėjui</li>
                            <li>• Lėšos saugomos BaiBai, kol patvirtinsi prekės gavimą</li>
                            <li>• Nepatiko prekė? Turi {{ config('marketplace.return_window_days') }} d. grąžinimui</li>
                            <li>• Kilus ginčui, sprendžia BaiBai administracija</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="space-y-6">
            <div class="bg-card rounded-xl p-6 shadow-card sticky top-24">
                <div class="flex items-start justify-between mb-4">
                    <div
                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80">
                        {{ $listing->category }}
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="w-10 h-10 rounded-full flex items-center justify-center transition-colors bg-muted text-muted-foreground hover:text-foreground">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="lucide lucide-heart h-5 w-5">
                                <path
                                    d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                            </svg>
                        </button>
                        <button
                            class="w-10 h-10 rounded-full bg-muted text-muted-foreground hover:text-foreground flex items-center justify-center transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="lucide lucide-share2 h-5 w-5">
                                <circle cx="18" cy="5" r="3"></circle>
                                <circle cx="6" cy="12" r="3"></circle>
                                <circle cx="18" cy="19" r="3"></circle>
                                <line x1="8.59" x2="15.42" y1="13.51" y2="17.49"></line>
                                <line x1="15.41" x2="8.59" y1="6.51" y2="10.49"></line>
                            </svg>
                        </button>
                    </div>
                </div>
                <h1 class="font-display text-2xl font-bold text-foreground mb-2">{{ $listing->title }}</h1>
                <div class="flex items-center gap-4 text-sm text-muted-foreground mb-4"><span
                        class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                             stroke-width="2" stroke-linecap="round"
                                                             stroke-linejoin="round"
                                                             class="lucide lucide-map-pin h-4 w-4"><path
                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle
                                cx="12" cy="10" r="3"></circle></svg>{{ $listing->city }}</span><span
                        class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                             stroke-width="2" stroke-linecap="round"
                                                             stroke-linejoin="round"
                                                             class="lucide lucide-calendar h-4 w-4"><path
                                d="M8 2v4"></path><path d="M16 2v4"></path><rect width="18" height="18" x="3" y="4"
                                                                                 rx="2"></rect><path
                                d="M3 10h18"></path></svg>{{ $listing->created_at?->format('Y-m-d') }}</span></div>
                <div class="flex items-center gap-2 mb-2"><span class="text-sm text-muted-foreground">Būklė:</span>
                    <div
                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 text-foreground">
                        {{ $conditionLabels[$listing->condition] ?? $listing->condition }}
                    </div>
                </div>
                @php
                    $isOwner = auth()->check() && auth()->id() === $listing->user_id;
                    $isAuction = $listing->isAuction();
                    $isActive = $listing->status === \App\Enums\ListingStatus::Active;
                    $statusLabels = [
                        'pending_payment' => 'Rezervuota',
                        'sold' => 'Parduota',
                        'ended' => 'Aukcionas baigėsi',
                        'ended_no_sale' => 'Aukcionas baigėsi be pardavimo',
                        'cancelled' => 'Atšaukta',
                    ];
                @endphp
                <div class="my-6">
                    <div class="text-sm text-muted-foreground mb-1">
                        {{ $isAuction ? 'Dabartinė kaina' : 'Kaina' }}
                    </div>
                    <div class="text-4xl font-bold text-primary">€{{ number_format((float) $listing->price, 2, ',', '.') }}</div>
                    @if ($isAuction && $isActive)
                        <div class="text-sm text-muted-foreground mt-2">
                            Aukcionas baigiasi: {{ $listing->auction_ends_at?->format('Y-m-d H:i') }}
                            · min. kitas statymas €{{ number_format($listing->minNextBid(), 2, ',', '.') }}
                        </div>
                    @endif
                </div>

                @if (! $isActive)
                    <div class="rounded-lg bg-muted p-4 text-sm font-medium text-muted-foreground text-center">
                        {{ $statusLabels[$listing->status->value] ?? $listing->status->value }}
                    </div>
                @elseif ($isOwner)
                    <div class="space-y-3">
                        <a href="{{ route('listings.edit', $listing) }}"
                           class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium h-11 rounded-md px-8 w-full border border-input bg-background hover:bg-accent">
                            Redaguoti skelbimą
                        </a>
                    </div>
                @elseif (! auth()->check())
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium h-11 rounded-md px-8 w-full bg-primary text-primary-foreground hover:bg-primary/90">
                        Prisijunk, kad pirktum
                    </a>
                @elseif ($isAuction)
                    <form method="POST" action="{{ route('bids.store', $listing) }}" class="space-y-3">
                        @csrf
                        <div class="flex gap-2">
                            <input type="number" name="amount" min="{{ $listing->minNextBid() }}" step="0.01"
                                   value="{{ old('amount', $listing->minNextBid()) }}"
                                   class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-11 @error('amount') border-red-500 @enderror"
                                   placeholder="€{{ number_format($listing->minNextBid(), 2) }}">
                            <button type="submit"
                                    class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium h-11 rounded-md px-6 bg-primary text-primary-foreground hover:bg-primary/90 shrink-0">
                                Statyti
                            </button>
                        </div>
                        @error('amount')<p class="text-sm text-red-500">{{ $message }}</p>@enderror
                    </form>
                    @if ($listing->buy_now_price)
                        <form method="POST" action="{{ route('bids.store', $listing) }}" class="mt-3">
                            @csrf
                            <input type="hidden" name="amount" value="{{ $listing->buy_now_price }}">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium h-11 rounded-md px-8 w-full border border-primary text-primary hover:bg-primary/5">
                                Pirkti dabar už €{{ number_format((float) $listing->buy_now_price, 2, ',', '.') }}
                            </button>
                        </form>
                    @endif
                @else
                    <form method="POST" action="{{ route('orders.checkout', $listing) }}" class="space-y-3">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-colors bg-primary text-primary-foreground hover:bg-primary/90 h-11 rounded-md px-8 w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                 class="lucide lucide-shield-check h-5 w-5 mr-2">
                                <path
                                    d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            Pirkti saugiai
                        </button>
                    </form>
                @endif
                @error('listing')<p class="text-sm text-red-500 mt-2 text-center">{{ $message }}</p>@enderror
                <div class="flex items-center gap-2 mt-4 pt-4 border-t border-border">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         class="lucide lucide-check h-4 w-4 text-success">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                    <span class="text-sm text-muted-foreground">Saugus mokėjimas per BaiBai</span></div>
            </div>
            @if ($isAuction)
                <div class="bg-card rounded-xl p-6 shadow-card">
                    <h3 class="font-semibold text-foreground mb-4">Statymų istorija</h3>
                    @forelse ($listing->bids as $bid)
                        <div class="flex items-center justify-between py-2 text-sm border-b border-border last:border-0">
                            <span class="text-muted-foreground">{{ $bid->user->name }}</span>
                            <span class="font-medium text-foreground">€{{ number_format($bid->amount_euros, 2, ',', '.') }}</span>
                            <span class="text-xs text-muted-foreground">{{ $bid->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-muted-foreground">Kol kas statymų nėra. Būk pirmas!</p>
                    @endforelse
                </div>
            @endif
            <div class="bg-card rounded-xl p-6 shadow-card"><h3 class="font-semibold text-foreground mb-4">
                    Pardavėjas</h3>
                    <div class="flex items-center gap-4 mb-4">
                    @php
                        $userName = trim($listing->user?->name ?? '');
                        $parts = $userName !== '' ? preg_split('/\\s+/', $userName) : [];
                        $initials = '';
                        if (!empty($parts[0])) {
                            $initials .= mb_strtoupper(mb_substr($parts[0], 0, 1, 'UTF-8'), 'UTF-8');
                        }
                        if (!empty($parts[1])) {
                            $initials .= mb_strtoupper(mb_substr($parts[1], 0, 1, 'UTF-8'), 'UTF-8');
                        }
                        if ($initials === '') {
                            $initials = 'U';
                        }
                    @endphp
                    <div class="relative">
                        <div class="w-14 h-14 rounded-full bg-primary/10 flex items-center justify-center text-primary font-semibold">
                            {{ $initials }}
                        </div>
                        <div
                            class="absolute -bottom-1 -right-1 w-5 h-5 bg-primary rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="lucide lucide-check h-3 w-3 text-primary-foreground">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <div class="font-semibold text-foreground">{{ $listing->user?->name }}</div>
                        <div class="flex items-center gap-1 text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="lucide lucide-star h-4 w-4 fill-accent text-accent">
                                <path
                                    d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path>
                            </svg>
                            <span class="text-muted-foreground">{{ $listing->user?->listings_count ?? 0 }} skelbimai</span></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                    <div>
                        <div class="text-muted-foreground">Narys nuo</div>
                        <div class="font-medium">{{ $listing->user?->created_at?->format('Y') }}</div>
                    </div>
                    <div>
                        <div class="text-muted-foreground">Parduota</div>
                        <div class="font-medium">{{ $listing->user?->listings_count ?? 0 }} prekės</div>
                    </div>
                    <div>
                        <div class="text-muted-foreground">Atsakymo laikas</div>
                        <div class="font-medium">Greitas atsakymas</div>
                    </div>
                </div>
                <div class="trust-badge w-full justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         class="lucide lucide-shield-check h-4 w-4">
                        <path
                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <span>Patikrintas pardavėjas</span></div>
            </div>
        </div>
    </div>
</div>
</x-shop-layout>
