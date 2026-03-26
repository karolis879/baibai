<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18]">
<div class="min-h-screen bg-gray-100">
    @include('layouts.navigation')

    <!-- Page Heading -->
    @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>

    <footer class="bg-foreground text-background py-12">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-1"><a class="flex items-center gap-2 mb-4" href="/">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="lucide lucide-shield-check h-5 w-5 text-primary-foreground">
                                <path
                                    d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                        </div>
                        <span class="font-display text-xl font-bold">Bai<span class="text-primary">Bai</span></span></a>
                    <p class="text-background/60 text-sm mb-4">Saugiausias būdas pirkti ir parduoti Lietuvoje.
                        Patikrinti pardavėjai, apsaugoti mokėjimai.</p>
                    <div class="flex gap-3"><a href="#"
                                               class="w-9 h-9 rounded-lg bg-background/10 flex items-center justify-center hover:bg-background/20 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="lucide lucide-facebook h-4 w-4">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </a><a href="#"
                               class="w-9 h-9 rounded-lg bg-background/10 flex items-center justify-center hover:bg-background/20 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="lucide lucide-instagram h-4 w-4">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                            </svg>
                        </a><a href="#"
                               class="w-9 h-9 rounded-lg bg-background/10 flex items-center justify-center hover:bg-background/20 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" class="lucide lucide-linkedin h-4 w-4">
                                <path
                                    d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                                <rect width="4" height="12" x="2" y="9"></rect>
                                <circle cx="4" cy="4" r="2"></circle>
                            </svg>
                        </a></div>
                </div>
                <div><h4 class="font-semibold mb-4">Kategorijos</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Elektronika</a>
                        </li>
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Automobiliai</a>
                        </li>
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Drabužiai</a>
                        </li>
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Sportas</a>
                        </li>
                    </ul>
                </div>
                <div><h4 class="font-semibold mb-4">Pagalba</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Kaip
                                tai veikia</a></li>
                        <li><a href="#"
                               class="text-background/60 hover:text-background text-sm transition-colors">DUK</a></li>
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Saugūs
                                mokėjimai</a></li>
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Susisiekite</a>
                        </li>
                    </ul>
                </div>
                <div><h4 class="font-semibold mb-4">Teisė</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Privatumo
                                politika</a></li>
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Naudojimo
                                sąlygos</a></li>
                        <li><a href="#" class="text-background/60 hover:text-background text-sm transition-colors">Slapukai</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div
                class="border-t border-background/10 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-sm text-background/60">© 2025 BaiBai. Visos teisės saugomos.</p>
                <p class="text-sm text-background/60">Sukurta Lietuvoje 🇱🇹</p></div>
        </div>
    </footer>
</div>
</body>
</html>

