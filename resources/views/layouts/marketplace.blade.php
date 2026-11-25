@php
    $categoriesMenu = $categoriesMenu ?? \App\Models\Category::with('children')->whereNull('parent_id')->orderBy('sort_order')->get();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'ToyBox - Marketplace de Juguetes' }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-800 antialiased flex flex-col font-sans" x-data="{
    categoriesOpen: false,
    priceOpen: false,
    userMenuOpen: false,
    searchQuery: '{{ request('q', '') }}',
    shippingOnly: {{ request('shipping') ? 'true' : 'false' }},
    minPrice: '{{ request('min', '') }}',
    maxPrice: '{{ request('max', '') }}',
    applyFilters() {
        let params = new URLSearchParams(window.location.search);
        if (this.searchQuery) params.set('q', this.searchQuery); else params.delete('q');
        if (this.shippingOnly) params.set('shipping', '1'); else params.delete('shipping');
        if (this.minPrice) params.set('min', this.minPrice); else params.delete('min');
        if (this.maxPrice) params.set('max', this.maxPrice); else params.delete('max');
        window.location.href = '{{ route('home') }}?' + params.toString();
    }
}">
    <!-- Top Navy Header (Figma Match) -->
    <header class="sticky top-0 z-50 bg-[#002447] text-white shadow-md border-b border-sky-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                
                <!-- Left: Logo & Nav Items -->
                <div class="flex items-center gap-4 lg:gap-6">
                    <!-- Brand Logo -->
                    <a href="{{ route('home') }}" class="shrink-0" wire:navigate>
                        <x-toybox-logo size="md" variant="dark-header" />
                    </a>

                    <!-- Nav Links -->
                    <nav class="hidden md:flex items-center gap-2 lg:gap-3 text-sm">
                        <!-- Inicio Button (Yellow pill) -->
                        <a href="{{ route('home') }}" 
                           class="px-3.5 py-1.5 rounded-full font-bold text-xs lg:text-sm inline-flex items-center gap-1.5 shadow-sm transition-all {{ request()->routeIs('home') && !request()->has('categoria') ? 'bg-[#FFC107] text-[#002447]' : 'bg-[#FFC107]/90 text-[#002447] hover:bg-[#FFC107]' }}" 
                           wire:navigate>
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                            </svg>
                            Inicio
                        </a>

                        <!-- Categorías Dropdown Toggle -->
                        <div class="relative">
                            <button @click="categoriesOpen = !categoriesOpen; priceOpen = false; userMenuOpen = false"
                                    type="button" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-white/90 hover:text-white hover:bg-white/10 rounded-lg transition-colors font-medium">
                                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <span>Categorías</span>
                                <svg class="w-3.5 h-3.5 transition-transform" :class="categoriesOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Precios Dropdown Toggle -->
                        <div class="relative">
                            <button @click="priceOpen = !priceOpen; categoriesOpen = false; userMenuOpen = false" 
                                    type="button" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-white/90 hover:text-white hover:bg-white/10 rounded-lg transition-colors font-medium">
                                <span class="text-amber-400 font-bold">$</span>
                                <span>Precios</span>
                                <svg class="w-3.5 h-3.5 transition-transform" :class="priceOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Precios Dropdown Box -->
                            <div x-show="priceOpen" 
                                 @click.outside="priceOpen = false"
                                 x-transition
                                 style="display: none;"
                                 class="absolute left-0 mt-3 w-72 bg-[#002447] border border-sky-800 rounded-xl shadow-2xl p-4 z-50">
                                <p class="text-xs text-slate-300 font-semibold mb-2">Rango de Precio (S/)</p>
                                <div class="flex items-center gap-2">
                                    <input type="number" 
                                           placeholder="Mínimo" 
                                           x-model="minPrice" 
                                           class="w-full bg-slate-800 border border-slate-700 text-white rounded px-2.5 py-1 text-xs focus:ring-1 focus:ring-amber-400 focus:outline-none">
                                    <span class="text-slate-400">-</span>
                                    <input type="number" 
                                           placeholder="Máximo" 
                                           x-model="maxPrice" 
                                           class="w-full bg-slate-800 border border-slate-700 text-white rounded px-2.5 py-1 text-xs focus:ring-1 focus:ring-amber-400 focus:outline-none">
                                    <button @click="applyFilters(); priceOpen = false;" 
                                            class="bg-[#FFC107] hover:bg-amber-400 text-slate-900 font-bold p-1.5 rounded transition-colors shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Envío Toggle Switch (Figma Match) -->
                        <div class="flex items-center gap-2 pl-2 border-l border-sky-800/80">
                            <button type="button" 
                                    @click="shippingOnly = !shippingOnly; applyFilters();"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold cursor-pointer select-none text-slate-200 hover:text-white">
                                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                </svg>
                                <span>Envío</span>
                                <!-- Pill switch indicator -->
                                <span class="w-9 h-5 flex items-center rounded-full p-0.5 transition-colors duration-200"
                                      :class="shippingOnly ? 'bg-amber-400 justify-end' : 'bg-slate-700 justify-start'">
                                    <span class="w-4 h-4 rounded-full bg-white shadow-sm"></span>
                                </span>
                            </button>
                        </div>
                    </nav>
                </div>

                <!-- Center/Right: Search Bar, User Profile & Cart -->
                <div class="flex items-center gap-3 lg:gap-4 flex-1 justify-end max-w-xl">
                    <!-- Search Input (Pill Shape with Magnifying Glass) -->
                    <form @submit.prevent="applyFilters()" class="relative w-full max-w-xs lg:max-w-sm">
                        <input type="text" 
                               x-model="searchQuery"
                               placeholder="¿Qué buscas?" 
                               class="w-full bg-white text-slate-900 placeholder:text-slate-400 rounded-full pl-4 pr-10 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 shadow-inner">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-800">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </form>

                    <!-- User Profile Dropdown -->
                    <div class="relative">
                        <button @click="userMenuOpen = !userMenuOpen; categoriesOpen = false; priceOpen = false" 
                                type="button" 
                                class="inline-flex items-center gap-1.5 text-white/90 hover:text-white text-sm font-medium focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-amber-400 text-slate-950 font-bold flex items-center justify-center text-xs ring-2 ring-white/20">
                                @auth
                                    {{ auth()->user()->initials() }}
                                @else
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                @endauth
                            </div>
                            <span class="hidden sm:inline-block max-w-[90px] truncate text-xs lg:text-sm">
                                @auth {{ auth()->user()->name }} @else Usuario @endauth
                            </span>
                            <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- User Menu Dropdown Panel (Figma Match) -->
                        <div x-show="userMenuOpen" 
                             @click.outside="userMenuOpen = false"
                             x-transition
                             style="display: none;"
                             class="absolute right-0 mt-3 w-56 bg-[#002447] border border-sky-800 rounded-xl shadow-2xl py-2 z-50 text-sm text-slate-200 divide-y divide-sky-900">
                            @auth
                                <div class="px-4 py-2">
                                    <p class="text-xs text-slate-400">Sesión iniciada como</p>
                                    <p class="font-bold text-white truncate">{{ auth()->user()->name }}</p>
                                </div>
                                <div class="py-1">
                                    <a href="{{ route('store.manage') }}" class="block px-4 py-2 hover:bg-sky-900 text-white font-medium" wire:navigate>
                                        Mi Tienda
                                    </a>
                                    <a href="{{ route('cart') }}" class="block px-4 py-2 hover:bg-sky-900 text-white font-medium" wire:navigate>
                                        Compras (Guardados)
                                    </a>
                                    <a href="{{ route('products.create') }}" class="block px-4 py-2 hover:bg-sky-900 text-white font-medium" wire:navigate>
                                        Vender
                                    </a>
                                    <a href="{{ route('messages.index') }}" class="block px-4 py-2 hover:bg-sky-900 text-white font-medium" wire:navigate>
                                        Mensajes
                                    </a>
                                </div>
                                <div class="py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-rose-300 hover:bg-sky-900 hover:text-rose-200">
                                            Salir
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="py-1">
                                    <a href="{{ route('login') }}" class="block px-4 py-2 hover:bg-sky-900 text-white font-medium" wire:navigate>
                                        Ingresar
                                    </a>
                                    <a href="{{ route('register') }}" class="block px-4 py-2 hover:bg-sky-900 text-white font-medium" wire:navigate>
                                        Crear Nueva Cuenta
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>

                    <!-- Cart Counter Badge Component -->
                    <livewire:marketplace.cart-counter />
                </div>
            </div>
        </div>

        <!-- Categorías Mega-Menu Dropdown Panel (Figma Screenshot 031703 Match) -->
        <div x-show="categoriesOpen" 
             @click.outside="categoriesOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             style="display: none;"
             class="absolute left-0 right-0 top-16 bg-[#001D3A] border-b-2 border-amber-400 shadow-2xl z-40 py-8 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-8 gap-y-6">
                    @foreach ($categoriesMenu as $cat)
                        @php
                            $catName = is_object($cat) ? $cat->name : ($cat['name'] ?? (string) $cat);
                            $catSlug = is_object($cat) ? $cat->slug : ($cat['slug'] ?? \Illuminate\Support\Str::slug($catName));
                            $catChildren = is_object($cat) ? ($cat->children ?? collect()) : collect($cat['children'] ?? []);
                        @endphp
                        <div class="space-y-2">
                            <!-- Parent Category Title -->
                            <a href="{{ route('home', ['categoria' => $catSlug]) }}" 
                               @click="categoriesOpen = false"
                               class="text-amber-400 hover:text-amber-300 font-bold text-sm block border-b border-sky-800 pb-1 uppercase tracking-wider"
                               wire:navigate>
                                {{ $catName }}
                            </a>
                            <!-- Child Subcategories -->
                            @if (count($catChildren) > 0)
                                <ul class="space-y-1 text-xs text-slate-300">
                                    @foreach ($catChildren as $child)
                                        @php
                                            $childName = is_object($child) ? $child->name : ($child['name'] ?? (string) $child);
                                            $childSlug = is_object($child) ? $child->slug : ($child['slug'] ?? \Illuminate\Support\Str::slug($childName));
                                        @endphp
                                        <li>
                                            <a href="{{ route('home', ['categoria' => $childSlug]) }}" 
                                               @click="categoriesOpen = false"
                                               class="hover:text-white hover:underline transition-colors flex items-center gap-1.5"
                                               wire:navigate>
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                                {{ $childName }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1">
        <!-- Flash messages -->
        @if (session('success'))
            <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-[#001D3A] border-t border-sky-950 text-slate-400 py-8 mt-16 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <x-toybox-logo size="sm" variant="dark-header" />
            <p class="text-xs text-slate-400 text-center">
                &copy; {{ date('Y') }} ToyBox Marketplace. Plataforma de trato directo entre particulares y tiendas de juguetes.
            </p>
            <div class="flex items-center gap-4 text-xs">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors">Inicio</a>
                <a href="{{ route('store.manage') }}" class="hover:text-amber-400 transition-colors">Mi Tienda</a>
                <a href="{{ route('products.create') }}" class="hover:text-amber-400 transition-colors">Vender</a>
            </div>
        </div>
    </footer>

    @fluxScripts
</body>
</html>
