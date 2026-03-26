<x-shop-layout>
    <section class="hero-gradient relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-10 w-64 h-64 rounded-full bg-primary-foreground/20 blur-3xl"></div>
            <div class="absolute bottom-10 right-20 w-96 h-96 rounded-full bg-primary-foreground/15 blur-3xl"></div>
        </div>
        <div class="container relative py-16 md:py-24">
            <div class="mx-auto max-w-3xl text-center">
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-primary-foreground/15 px-4 py-2 text-sm font-medium text-primary-foreground backdrop-blur-sm mb-6 animate-fade-in">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         class="lucide lucide-shield-check h-4 w-4">
                        <path
                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <span>Saugiausias būdas pirkti ir parduoti Lietuvoje</span>
                </div>
                <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold text-primary-foreground mb-4 text-balance animate-slide-up">
                    Pirk ir parduok <span class="relative">saugiai<svg class="absolute -bottom-1 left-0 w-full"
                                                                               viewBox="0 0 200 12" fill="none"><path
                            d="M2 10C50 2 150 2 198 10" stroke="hsl(38 92% 50%)" stroke-width="3"
                            stroke-linecap="round"></path></svg></span>
                </h1>
                <p class="text-lg md:text-xl text-primary-foreground/80 mb-8 max-w-xl mx-auto animate-slide-up">Rask
                    geriausius pasiūlymus iš patikimų pardavėjų visoje Lietuvoje. Apsaugoti mokėjimai, patikrinti
                    pardavėjai.</p>

                <form method="GET" action="{{ route('listings.index') }}"
                      class="bg-primary-foreground rounded-2xl p-2 shadow-xl max-w-2xl mx-auto animate-scale-in">
                    <div class="flex flex-col sm:flex-row gap-2">
                        <div class="relative flex-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="lucide lucide-search absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-muted-foreground">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                            <input type="text"
                                   name="q"
                                   value="{{ $q }}"
                                   class="flex w-full rounded-md border-input px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground focus-visible:outline-none focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm pl-12 h-12 border-0 bg-transparent text-foreground placeholder:text-muted-foreground focus-visible:ring-0"
                                   placeholder="Ko ieškai? Pvz.: iPhone, dviratis, baldai...">
                        </div>

                        <div class="relative sm:w-48">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="lucide lucide-map-pin absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-muted-foreground">
                                <path
                                    d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <input type="text"
                                   name="city"
                                   value="{{ $city }}"
                                   class="flex w-full border-input px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground focus-visible:outline-none focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm pl-12 h-12 border-0 bg-secondary text-foreground placeholder:text-muted-foreground focus-visible:ring-0 rounded-xl"
                                   placeholder="Miestas">
                        </div>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 rounded-md h-12 px-8">
                            Ieškoti
                        </button>
                    </div>
                </form>

                <div class="flex flex-wrap justify-center gap-8 mt-10 animate-fade-in">
                    <div class="text-center">
                        <div class="text-2xl md:text-3xl font-bold text-primary-foreground">
                            {{ number_format((int) $totalListings, 0, ',', '.') }}+
                        </div>
                        <div class="text-sm text-primary-foreground/70">Aktyvūs skelbimai</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl md:text-3xl font-bold text-primary-foreground">
                            {{ number_format((int) $verifiedSellers, 0, ',', '.') }}+
                        </div>
                        <div class="text-sm text-primary-foreground/70">Patikrinti pardavėjai</div>
                    </div>
                    <div class="text-center">
                        <div
                            class="flex items-center justify-center gap-1 text-2xl md:text-3xl font-bold text-primary-foreground">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="lucide lucide-shield-check h-7 w-7 fill-accent text-accent">
                                <path
                                    d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </div>
                        <div class="text-sm text-primary-foreground/70">Saugus pirkimas ir pardavimas</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-12">
        <div class="mx-auto max-w-6xl">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-display text-2xl font-bold text-foreground">Naujausi skelbimai</h2>
                <div class="text-sm text-muted-foreground">
                    {{ $listings->count() }} skelbimai
                </div>
            </div>

            @if($listings->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($listings as $listing)
                        <a href="{{ route('listings.show', $listing) }}"
                           class="bg-card rounded-xl overflow-hidden border border-border shadow-card hover:shadow-card transition-shadow">
                            @if($listing->primaryImageUrl)
                                <img
                                    src="{{ $listing->primaryImageUrl }}"
                                    alt="{{ $listing->title }}"
                                    class="w-full h-44 object-cover"/>
                            @endif
                            <div class="p-5">
                                <div class="text-sm text-muted-foreground">{{ $listing->category }}</div>
                                <div class="font-semibold text-foreground mt-1 line-clamp-2">
                                    {{ $listing->title }}
                                </div>
                                <div class="flex items-center justify-between mt-4">
                                    <div class="text-lg font-bold text-primary">
                                        €{{ number_format((float) $listing->price, 2, ',', '.') }}
                                    </div>
                                    <div class="text-sm text-muted-foreground">
                                        {{ $listing->city }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-muted-foreground">Kol kas skelbimų dar nėra.</p>
            @endif
        </div>
    </section>
</x-shop-layout>
