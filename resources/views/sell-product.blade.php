<x-app-layout>
    <div class="container max-w-3xl">
    <a href="{{ route('listings.index') }}"
       class="flex items-center gap-2 text-muted-foreground hover:text-foreground transition-colors mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
             class="lucide lucide-arrow-left h-4 w-4">
            <path d="m12 19-7-7 7-7"></path>
            <path d="M19 12H5"></path>
        </svg>
        Grįžti
    </a>
    <div class="mb-8"><h1 class="font-display text-3xl font-bold text-foreground mb-2">Sukurti skelbimą</h1>
        <p class="text-muted-foreground">Užpildyk informaciją apie savo prekę ir pradėk pardavinėti</p></div>
    <form class="space-y-8" method="POST" action="{{ route('listings.store') }}"
          enctype="multipart/form-data" x-data="{ listingType: '{{ old('listing_type', 'fixed') }}' }">
        @csrf
        <div class="bg-card rounded-xl p-6 shadow-card">
            <h2 class="font-semibold text-lg text-foreground mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide lucide-camera h-5 w-5 text-primary">
                    <path
                        d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"></path>
                    <circle cx="12" cy="13" r="3"></circle>
                </svg>
                Nuotraukos
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4"><label
                    class="aspect-square rounded-lg border-2 border-dashed border-border hover:border-primary/50 cursor-pointer flex flex-col items-center justify-center gap-2 transition-colors bg-muted/30">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         class="lucide lucide-upload h-6 w-6 text-muted-foreground">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" x2="12" y1="3" y2="15"></line>
                    </svg>
                    <span class="text-xs text-muted-foreground text-center px-2">Įkelti nuotrauką</span><input
                        type="file" name="images[]" accept="image/*" multiple="" class="hidden"></label></div>
            @error('images')
                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
            @enderror
            @error('images.*')
                <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
            @enderror
            <p class="text-sm text-muted-foreground mt-4 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide lucide-info h-4 w-4">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 16v-4"></path>
                    <path d="M12 8h.01"></path>
                </svg>
                Pridėk iki 8 nuotraukų. Pirma nuotrauka bus pagrindinė.
            </p>
        </div>
        <div class="bg-card rounded-xl p-6 shadow-card space-y-6"><h2
                class="font-semibold text-lg text-foreground mb-4">Pagrindinė informacija</h2>
            <div class="space-y-2"><label
                    class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                    for="title">Pavadinimas *</label><input
                    class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-12 @error('title') border-red-500 @enderror"
                    id="title" name="title" value="{{ old('title') }}" placeholder="Pvz.: iPhone 14 Pro Max 256GB" required="">
                @error('title')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2"><label
                        class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                        for="category">Kategorija *</label>
                    <button type="button" role="combobox" aria-controls="radix-:r0:" aria-expanded="false"
                            aria-required="true" aria-autocomplete="none" dir="ltr" data-state="closed"
                            data-placeholder=""
                            class="hidden flex w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 [&amp;&gt;span]:line-clamp-1 h-12">
                        <span style="pointer-events: none;">Pasirink kategoriją</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide lucide-chevron-down h-4 w-4 opacity-50" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <select id="category" name="category" required
                            class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-12 @error('category') border-red-500 @enderror">
                        <option value="">Pasirink kategoriją</option>
                        <option value="elektronika" {{ old('category') == 'elektronika' ? 'selected' : '' }}>Elektronika</option>
                        <option value="automobiliai" {{ old('category') == 'automobiliai' ? 'selected' : '' }}>Automobiliai</option>
                        <option value="nekilnojamas turtas" {{ old('category') == 'nekilnojamas turtas' ? 'selected' : '' }}>Nekilnojamas turtas</option>
                        <option value="drabužiai" {{ old('category') == 'drabužiai' ? 'selected' : '' }}>Drabužiai</option>
                        <option value="sportas" {{ old('category') == 'sportas' ? 'selected' : '' }}>Sportas</option>
                        <option value="pramogos" {{ old('category') == 'pramogos' ? 'selected' : '' }}>Pramogos</option>
                        <option value="vaikams" {{ old('category') == 'vaikams' ? 'selected' : '' }}>Vaikams</option>
                        <option value="baldai" {{ old('category') == 'baldai' ? 'selected' : '' }}>Baldai</option>
                        <option value="paslaugos" {{ old('category') == 'paslaugos' ? 'selected' : '' }}>Paslaugos</option>
                        <option value="kita" {{ old('category') == 'kita' ? 'selected' : '' }}>Kita</option>
                    </select>
                    @error('category')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2"><label
                        class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                        for="condition">Būklė *</label>
                    <button type="button" role="combobox" aria-controls="radix-:r1:" aria-expanded="false"
                            aria-required="true" aria-autocomplete="none" dir="ltr" data-state="closed"
                            data-placeholder=""
                            class="hidden flex w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 [&amp;&gt;span]:line-clamp-1 h-12">
                        <span style="pointer-events: none;">Pasirink būklę</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide lucide-chevron-down h-4 w-4 opacity-50" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <select id="condition" name="condition" required
                            class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-12 @error('condition') border-red-500 @enderror">
                        <option value="">Pasirink būklę</option>
                        <option value="new" {{ old('condition') == 'new' ? 'selected' : '' }}>Naujas</option>
                        <option value="like-new" {{ old('condition') == 'like-new' ? 'selected' : '' }}>Beveik naujas</option>
                        <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>Geros būklės</option>
                        <option value="fair" {{ old('condition') == 'fair' ? 'selected' : '' }}>Vidutinės būklės</option>
                        <option value="poor" {{ old('condition') == 'poor' ? 'selected' : '' }}>Blogos būklės</option>
                    </select>
                    @error('condition')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="space-y-2"><label
                    class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                    for="description">Aprašymas *</label><textarea
                    class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('description') border-red-500 @enderror"
                    id="description" name="description"
                    placeholder="Aprašyk savo prekę kuo detaliau. Įtraukk svarbiausias savybes, būklę ir kitus svarbius faktus."
                    rows="5" required="">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="bg-card rounded-xl p-6 shadow-card space-y-6">
            <h2 class="font-semibold text-lg text-foreground mb-4">Pardavimo būdas</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label
                    class="flex items-start gap-3 rounded-lg border-2 p-4 cursor-pointer transition-colors"
                    :class="listingType === 'fixed' ? 'border-primary bg-primary/5' : 'border-border'">
                    <input type="radio" name="listing_type" value="fixed" x-model="listingType" class="mt-1">
                    <span>
                        <span class="block font-medium text-foreground">Fiksuota kaina</span>
                        <span class="block text-sm text-muted-foreground">Pirkėjas gali pirkti iš karto už nurodytą kainą.</span>
                    </span>
                </label>
                <label
                    class="flex items-start gap-3 rounded-lg border-2 p-4 cursor-pointer transition-colors"
                    :class="listingType === 'auction' ? 'border-primary bg-primary/5' : 'border-border'">
                    <input type="radio" name="listing_type" value="auction" x-model="listingType" class="mt-1">
                    <span>
                        <span class="block font-medium text-foreground">Aukcionas</span>
                        <span class="block text-sm text-muted-foreground">Pirkėjai varžosi statymais, laimi didžiausią pasiūlęs.</span>
                    </span>
                </label>
            </div>
            @error('listing_type')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <div class="bg-card rounded-xl p-6 shadow-card space-y-6"><h2
                class="font-semibold text-lg text-foreground mb-4">Kaina ir vieta</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2"><label
                        class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                        for="price">
                        <span x-show="listingType === 'auction'">Pradinė kaina (€) *</span>
                        <span x-show="listingType !== 'auction'">Kaina (€) *</span>
                    </label><input type="number"
                                                              class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-12 @error('price') border-red-500 @enderror"
                                                              id="price" name="price" min="0" step="0.01" value="{{ old('price') }}" placeholder="0.00"
                                                              required="">
                    @error('price')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2"><label
                        class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                        for="city">Miestas *</label>
                    <button type="button" role="combobox" aria-controls="radix-:r2:" aria-expanded="false"
                            aria-required="true" aria-autocomplete="none" dir="ltr" data-state="closed"
                            data-placeholder=""
                            class="hidden flex w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 [&amp;&gt;span]:line-clamp-1 h-12">
                        <span style="pointer-events: none;">Pasirink miestą</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide lucide-chevron-down h-4 w-4 opacity-50" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>
                    <select id="city" name="city" required
                            class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-12 @error('city') border-red-500 @enderror">
                        <option value="">Pasirink miestą</option>
                        <option value="vilnius" {{ old('city') == 'vilnius' ? 'selected' : '' }}>Vilnius</option>
                        <option value="kaunas" {{ old('city') == 'kaunas' ? 'selected' : '' }}>Kaunas</option>
                        <option value="klaipėda" {{ old('city') == 'klaipėda' ? 'selected' : '' }}>Klaipėda</option>
                        <option value="šiauliai" {{ old('city') == 'šiauliai' ? 'selected' : '' }}>Šiauliai</option>
                        <option value="panevėžys" {{ old('city') == 'panevėžys' ? 'selected' : '' }}>Panevėžys</option>
                        <option value="alytus" {{ old('city') == 'alytus' ? 'selected' : '' }}>Alytus</option>
                        <option value="marijampolė" {{ old('city') == 'marijampolė' ? 'selected' : '' }}>Marijampolė</option>
                        <option value="mažeikiai" {{ old('city') == 'mažeikiai' ? 'selected' : '' }}>Mažeikiai</option>
                        <option value="jonava" {{ old('city') == 'jonava' ? 'selected' : '' }}>Jonava</option>
                        <option value="utena" {{ old('city') == 'utena' ? 'selected' : '' }}>Utena</option>
                    </select>
                    @error('city')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div x-show="listingType === 'auction'" x-cloak class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-border">
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="auction_duration_days">Trukmė (dienomis) *</label>
                    <select id="auction_duration_days" name="auction_duration_days"
                            class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('auction_duration_days') border-red-500 @enderror">
                        @foreach ([1, 3, 5, 7, 10] as $days)
                            <option value="{{ $days }}" {{ old('auction_duration_days', 7) == $days ? 'selected' : '' }}>{{ $days }} d.</option>
                        @endforeach
                    </select>
                    @error('auction_duration_days')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="min_bid_increment">Min. statymo žingsnis (€)</label>
                    <input type="number" min="0.5" step="0.5" id="min_bid_increment" name="min_bid_increment"
                           value="{{ old('min_bid_increment', 1.00) }}"
                           class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('min_bid_increment') border-red-500 @enderror">
                    @error('min_bid_increment')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="buy_now_price">"Pirkti dabar" kaina (€)</label>
                    <input type="number" min="0" step="0.01" id="buy_now_price" name="buy_now_price"
                           value="{{ old('buy_now_price') }}" placeholder="Neprivaloma"
                           class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('buy_now_price') border-red-500 @enderror">
                    @error('buy_now_price')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2 sm:col-span-3">
                    <label class="text-sm font-medium" for="reserve_price">Minimali priimtina kaina (€)</label>
                    <input type="number" min="0" step="0.01" id="reserve_price" name="reserve_price"
                           value="{{ old('reserve_price') }}" placeholder="Neprivaloma — jei niekas nepasiūlys tiek, aukcionas baigsis be pardavimo"
                           class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('reserve_price') border-red-500 @enderror">
                    @error('reserve_price')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        <div class="bg-card rounded-xl p-6 shadow-card space-y-6"><h2
                class="font-semibold text-lg text-foreground mb-4">Kontaktai</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2"><label
                        class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                        for="phone">Telefono numeris</label><input type="tel"
                                                                   class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-12 @error('phone') border-red-500 @enderror"
                                                                   id="phone" name="phone" value="{{ old('phone') }}" placeholder="+370 600 00000">
                    @error('phone')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2"><label
                        class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                        for="email">El. paštas</label><input type="email"
                                                             class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-12 @error('email') border-red-500 @enderror"
                                                             id="email" name="email" value="{{ old('email') }}" placeholder="tavo@pastas.lt">
                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-4 justify-end">
            <a
                href="{{ route('listings.index') }}"
                class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-11 rounded-md px-8"
            >Atšaukti</a>
            <button
                class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 h-11 rounded-md px-8"
                type="submit">Paskelbti skelbimą
            </button>
        </div>
    </form>
</div>
</x-app-layout>
