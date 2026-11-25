<div class="space-y-8 pb-12">
    <!-- Hero Banner Carousel (Figma Screenshot 031645 Match) -->
    <div class="relative bg-gradient-to-r from-amber-100 via-sky-50 to-amber-50 border-b border-slate-200 overflow-hidden" 
         x-data="{
             currentSlide: 0,
             slides: [
                 {
                     title: '¡Bienvenidos a ToyBox!',
                     subtitle: 'Los mejores juguetes para grandes aventuras y sonrisas infinitas.',
                     btnText: 'Ver Productos',
                     image: 'https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?auto=format&fit=crop&w=1200&q=80'
                 },
                 {
                     title: 'Encuentra y Vende Juguetes',
                     subtitle: 'Conéctate directamente con coleccionistas y tiendas de todo el país.',
                     btnText: 'Explorar Ofertas',
                     image: 'https://images.unsplash.com/photo-1558060370-d644479cb6f7?auto=format&fit=crop&w=1200&q=80'
                 }
             ]
         }">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Left Text Content -->
                <div class="lg:col-span-6 space-y-4 text-center lg:text-left z-10">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        ¡Bienvenidos a <br/>
                        <span class="text-[#F5A623]">Toy</span><span class="text-[#002447]">Box</span>!
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 max-w-lg font-medium">
                        Los mejores juguetes para grandes aventuras y sonrisas infinitas.
                    </p>
                    <div class="pt-2">
                        <a href="#catalogo" 
                           class="inline-flex items-center gap-2 bg-[#FFC107] hover:bg-amber-400 text-slate-950 font-bold px-6 py-3 rounded-xl shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 text-sm sm:text-base">
                            <span>Ver Productos</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right Hero Image with Carousel Controls -->
                <div class="lg:col-span-6 relative">
                    <div class="relative h-64 sm:h-80 lg:h-96 w-full rounded-2xl overflow-hidden shadow-2xl border-4 border-white">
                        <template x-for="(slide, index) in slides" :key="index">
                            <div x-show="currentSlide === index" 
                                 x-transition:enter="transition ease-out duration-500"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 class="absolute inset-0">
                                <img :src="slide.image" 
                                     alt="ToyBox Juguetes" 
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/40 via-transparent to-transparent"></div>
                            </div>
                        </template>

                        <!-- Carousel Prev Button -->
                        <button @click="currentSlide = currentSlide === 0 ? slides.length - 1 : currentSlide - 1" 
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition-all backdrop-blur-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>

                        <!-- Carousel Next Button -->
                        <button @click="currentSlide = currentSlide === slides.length - 1 ? 0 : currentSlide + 1" 
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition-all backdrop-blur-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <!-- Carousel Dots -->
                        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5">
                            <template x-for="(slide, index) in slides" :key="index">
                                <button @click="currentSlide = index" 
                                        :class="currentSlide === index ? 'w-5 bg-amber-400' : 'w-2 bg-white/70'" 
                                        class="h-2 rounded-full transition-all duration-300"></button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div id="catalogo" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Active Filter Pills (Category, Search, Shipping, Price) -->
        @if ($categoria || $search || $shipping || $minPrice || $maxPrice)
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-bold text-slate-700">Filtros aplicados:</span>
                    @if ($categoria)
                        <span class="bg-amber-200 text-amber-900 px-2.5 py-1 rounded-full font-medium flex items-center gap-1">
                            Categoría: {{ \Illuminate\Support\Str::headline($categoria) }}
                            <button wire:click="selectCategory(null)" class="hover:text-black font-bold">×</button>
                        </span>
                    @endif
                    @if ($search)
                        <span class="bg-sky-100 text-sky-800 px-2.5 py-1 rounded-full font-medium flex items-center gap-1">
                            Búsqueda: "{{ $search }}"
                            <button wire:click="$set('search', '')" class="hover:text-black font-bold">×</button>
                        </span>
                    @endif
                    @if ($shipping)
                        <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full font-medium flex items-center gap-1">
                            Envío disponible
                            <button wire:click="$set('shipping', false)" class="hover:text-black font-bold">×</button>
                        </span>
                    @endif
                    @if ($minPrice || $maxPrice)
                        <span class="bg-purple-100 text-purple-800 px-2.5 py-1 rounded-full font-medium flex items-center gap-1">
                            Precio: S/{{ $minPrice ?: 0 }} - S/{{ $maxPrice ?: '∞' }}
                            <button wire:click="$set('minPrice', null); $set('maxPrice', null)" class="hover:text-black font-bold">×</button>
                        </span>
                    @endif
                </div>

                <button wire:click="clearFilters" class="text-xs font-bold text-amber-800 hover:text-amber-950 underline">
                    Limpiar todos los filtros
                </button>
            </div>
        @endif

        <!-- Section Title with Yellow Accent Bar (Figma Match) -->
        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
            <div>
                <!-- Yellow horizontal line indicator above title as in Figma -->
                <div class="w-12 h-1.5 bg-[#FFC107] rounded-full mb-1"></div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#002447] tracking-tight">
                    Productos
                </h2>
            </div>

            <!-- Total Results Count -->
            <p class="text-xs sm:text-sm text-slate-500 font-medium">
                Mostrando <span class="font-bold text-slate-800">{{ $products->total() }}</span> juguetes
            </p>
        </div>

        <!-- Category Horizontal Quick Chips -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none text-xs sm:text-sm">
            <button wire:click="selectCategory(null)" 
                    class="px-3.5 py-1.5 rounded-full font-semibold shrink-0 transition-colors {{ is_null($categoria) ? 'bg-[#002447] text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                Todos
            </button>
            @foreach ($topCategories as $topCat)
                <button wire:click="selectCategory('{{ $topCat->slug }}')" 
                        class="px-3.5 py-1.5 rounded-full font-semibold shrink-0 transition-colors {{ $categoria === $topCat->slug ? 'bg-[#002447] text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                    {{ $topCat->name }}
                </button>
            @endforeach
        </div>

        <!-- Products Grid (Figma Screenshot 031645 Match) -->
        @if ($products->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6">
                @foreach ($products as $product)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col group">
                        
                        <!-- Product Image Link -->
                        <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-square overflow-hidden bg-slate-100" wire:navigate>
                            <img src="{{ $product->main_image }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">

                            <!-- Shipping Badge Indicator on Card -->
                            @if ($product->has_shipping)
                                <span class="absolute top-2 left-2 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-xs flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Envío
                                </span>
                            @endif

                            @if ($product->stock <= 3 && $product->stock > 0)
                                <span class="absolute top-2 right-2 bg-amber-500 text-slate-950 text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-xs">
                                    Quedan {{ $product->stock }}
                                </span>
                            @endif
                        </a>

                        <!-- Card Content -->
                        <div class="p-3.5 sm:p-4 flex flex-col flex-1 justify-between gap-2.5">
                            <div class="space-y-1">
                                <!-- Title -->
                                <a href="{{ route('products.show', $product->slug) }}" 
                                   class="font-bold text-sm sm:text-base text-slate-900 hover:text-amber-600 line-clamp-1 block transition-colors" 
                                   title="{{ $product->name }}"
                                   wire:navigate>
                                    {{ $product->name }}
                                </a>

                                <!-- Category Pill (Soft blue-grey badge as in Figma) -->
                                <div class="inline-block">
                                    <span class="inline-block bg-sky-100 text-sky-800 text-[11px] font-semibold px-2 py-0.5 rounded-md">
                                        {{ $product->category?->name ?? 'Juguetes' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Price and Add to Cart Button -->
                            <div class="pt-2 border-t border-slate-100 space-y-2">
                                <div class="flex items-baseline justify-between">
                                    <span class="text-base sm:text-lg font-extrabold text-[#002447]">
                                        {{ $product->formatted_price }}
                                    </span>
                                    <span class="text-[11px] text-slate-400 font-medium">
                                        {{ $product->district ?? $product->city ?? 'Perú' }}
                                    </span>
                                </div>

                                <!-- Agregar al carrito Button (Yellow pill button as in Figma) -->
                                <button wire:click="addToCart({{ $product->id }})" 
                                        type="button" 
                                        class="w-full bg-[#FFC107] hover:bg-amber-400 active:scale-98 text-slate-950 font-bold py-2 px-3 rounded-xl text-xs sm:text-sm flex items-center justify-center gap-1.5 shadow-xs transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span>Agregar al carrito</span>
                                </button>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pt-6">
                {{ $products->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center space-y-3">
                <div class="w-16 h-16 mx-auto bg-amber-100 rounded-full flex items-center justify-center text-amber-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800">No encontramos juguetes que coincidan con tu búsqueda</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto">
                    Intenta cambiar la categoría, el rango de precio o borrar los términos de búsqueda.
                </p>
                <div>
                    <button wire:click="clearFilters" class="inline-flex items-center gap-2 bg-[#002447] text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-sky-900 transition-colors">
                        Restablecer todos los filtros
                    </button>
                </div>
            </div>
        @endif

    </div>
</div>
