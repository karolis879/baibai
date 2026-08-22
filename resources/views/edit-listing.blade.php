<x-app-layout>
    <div class="container max-w-3xl">
        <a href="{{ route('listings.show', $listing) }}"
           class="flex items-center gap-2 text-muted-foreground hover:text-foreground transition-colors mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="lucide lucide-arrow-left h-4 w-4">
                <path d="m12 19-7-7 7-7"></path>
                <path d="M19 12H5"></path>
            </svg>
            Grįžti
        </a>
        <div class="mb-8">
            <h1 class="font-display text-3xl font-bold text-foreground mb-2">Redaguoti skelbimą</h1>
            <p class="text-muted-foreground">Nuotraukų ir pardavimo būdo keisti negalima po paskelbimo.</p>
        </div>
        <form class="space-y-8" method="POST" action="{{ route('listings.update', $listing) }}">
            @csrf
            @method('PUT')
            <div class="bg-card rounded-xl p-6 shadow-card space-y-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="title">Pavadinimas *</label>
                    <input class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('title') border-red-500 @enderror"
                           id="title" name="title" value="{{ old('title', $listing->title) }}" required>
                    @error('title')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="category">Kategorija *</label>
                        <select id="category" name="category" required
                                class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('category') border-red-500 @enderror">
                            @foreach (\App\Http\Requests\StoreListingRequest::CATEGORIES as $category)
                                <option value="{{ $category }}" {{ old('category', $listing->category) === $category ? 'selected' : '' }}>{{ ucfirst($category) }}</option>
                            @endforeach
                        </select>
                        @error('category')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="condition">Būklė *</label>
                        @php($conditionLabels = ['new' => 'Naujas', 'like-new' => 'Beveik naujas', 'good' => 'Geros būklės', 'fair' => 'Vidutinės būklės', 'poor' => 'Blogos būklės'])
                        <select id="condition" name="condition" required
                                class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('condition') border-red-500 @enderror">
                            @foreach (\App\Http\Requests\StoreListingRequest::CONDITIONS as $condition)
                                <option value="{{ $condition }}" {{ old('condition', $listing->condition) === $condition ? 'selected' : '' }}>{{ $conditionLabels[$condition] }}</option>
                            @endforeach
                        </select>
                        @error('condition')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium" for="description">Aprašymas *</label>
                    <textarea class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm @error('description') border-red-500 @enderror"
                              id="description" name="description" rows="5" required>{{ old('description', $listing->description) }}</textarea>
                    @error('description')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="bg-card rounded-xl p-6 shadow-card space-y-6">
                <h2 class="font-semibold text-lg text-foreground">Kaina ir vieta</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="price">Kaina (€) *</label>
                        <input type="number" min="0.01" step="0.01"
                               class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('price') border-red-500 @enderror"
                               id="price" name="price" value="{{ old('price', $listing->price) }}" required>
                        @error('price')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="city">Miestas *</label>
                        <select id="city" name="city" required
                                class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('city') border-red-500 @enderror">
                            @foreach (\App\Http\Requests\StoreListingRequest::CITIES as $city)
                                <option value="{{ $city }}" {{ old('city', $listing->city) === $city ? 'selected' : '' }}>{{ ucfirst($city) }}</option>
                            @endforeach
                        </select>
                        @error('city')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
            <div class="bg-card rounded-xl p-6 shadow-card space-y-6">
                <h2 class="font-semibold text-lg text-foreground">Kontaktai</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="phone">Telefono numeris</label>
                        <input type="tel" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('phone') border-red-500 @enderror"
                               id="phone" name="phone" value="{{ old('phone', $listing->phone) }}">
                        @error('phone')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium" for="email">El. paštas</label>
                        <input type="email" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-base h-12 @error('email') border-red-500 @enderror"
                               id="email" name="email" value="{{ old('email', $listing->email) }}">
                        @error('email')<p class="text-sm text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 justify-between">
                <form method="POST" action="{{ route('listings.destroy', $listing) }}" onsubmit="return confirm('Ar tikrai ištrinti šį skelbimą?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium h-11 rounded-md px-8 border border-destructive text-destructive hover:bg-destructive/10">
                        Ištrinti skelbimą
                    </button>
                </form>
                <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium h-11 rounded-md px-8 bg-primary text-primary-foreground hover:bg-primary/90">
                    Išsaugoti pakeitimus
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
