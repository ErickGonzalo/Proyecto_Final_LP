<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

    <!-- Top Action Bar (Back, Location, Seller Dropdown, Add to Cart) - Figma Match -->
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <!-- Left: Back Button & Location Button -->
        <div class="flex items-center gap-3">
            <!-- Back Button (Yellow Circle with Arrow) -->
            <a href="{{ route('home') }}" 
               class="w-10 h-10 rounded-full bg-[#FFC107] hover:bg-amber-400 text-slate-950 flex items-center justify-center shadow-sm transition-all"
               title="Volver al catálogo"
               wire:navigate>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>

            <!-- Location Button & Popover (Yellow Circle with Pin) -->
            <div class="relative">
                <button type="button" 
                        wire:click="$toggle('locationOpen')"
                        class="w-10 h-10 rounded-full bg-[#FFC107] hover:bg-amber-400 text-slate-950 flex items-center justify-center shadow-sm transition-all"
                        title="Ver ubicación del vendedor">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>

                <!-- Location Details Dropdown (Figma Screenshot 032342 Match) -->
                @if ($locationOpen)
                    <div class="absolute left-0 mt-2 w-64 bg-[#002447] text-white rounded-xl shadow-2xl p-4 z-30 border border-sky-800 text-xs space-y-2">
                        <p class="font-bold text-amber-400 border-b border-sky-900 pb-1 uppercase tracking-wide">
                            Ubicación de entrega / recojo
                        </p>
                        <div class="space-y-1 text-slate-300">
                            <p><strong class="text-white">Departamento:</strong> {{ $product->department ?: 'Lima' }}</p>
                            <p><strong class="text-white">Provincia:</strong> {{ $product->province ?: 'Lima' }}</p>
                            <p><strong class="text-white">Distrito:</strong> {{ $product->district ?: 'Miraflores' }}</p>
                            <p><strong class="text-white">Ciudad:</strong> {{ $product->city ?: 'Lima' }}</p>
                            <p><strong class="text-white">Dirección:</strong> {{ $product->address ?: 'Coordinación con el vendedor' }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Seller Dropdown Button (Vendedor v) -->
            <div class="relative">
                <button type="button" 
                        wire:click="$toggle('vendorMenuOpen')"
                        class="inline-flex items-center gap-1.5 bg-[#002447] hover:bg-sky-900 text-white font-bold px-4 py-2 rounded-xl text-xs sm:text-sm shadow-xs transition-colors">
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                    <span>Vendedor</span>
                    <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                @if ($vendorMenuOpen)
                    <div class="absolute left-0 mt-2 w-52 bg-[#002447] text-white rounded-xl shadow-2xl py-2 z-30 border border-sky-800 text-xs divide-y divide-sky-900">
                        <div class="px-3 py-2">
                            <p class="font-bold text-amber-400 truncate">{{ $product->store->name }}</p>
                            <p class="text-[11px] text-slate-400">Rating: ★ {{ $product->store->rating }}</p>
                        </div>
                        <div class="py-1">
                            <a href="{{ route('stores.show', $product->store->slug) }}" class="block px-3 py-1.5 hover:bg-sky-900 text-slate-200" wire:navigate>
                                Nuestros Productos
                            </a>
                            <a href="{{ route('stores.show', $product->store->slug) }}" class="block px-3 py-1.5 hover:bg-sky-900 text-slate-200" wire:navigate>
                                Nosotros
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Add to Cart Button -->
        <div>
            <button wire:click="addToCart" 
                    type="button" 
                    class="bg-[#FFC107] hover:bg-amber-400 active:scale-98 text-slate-950 font-extrabold px-6 py-2.5 rounded-xl text-sm shadow-md flex items-center gap-2 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span>Agregar al carrito</span>
            </button>
        </div>
    </div>

    <!-- Product Showcase (2 Columns: Left Gallery 1+4, Right Details + Contact) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        
        <!-- Left Column: Media Gallery (Figma Match) -->
        <div class="lg:col-span-7 space-y-4">
            <!-- Main Large Media Display -->
            <div class="relative bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm aspect-4/3 flex items-center justify-center">
                @if ($isVideoActive && $product->video_url)
                    <video src="{{ $product->video_url }}" controls autoplay class="w-full h-full object-cover"></video>
                @else
                    <img src="{{ $activeMedia }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-contain p-4 bg-slate-50">
                    
                    @if ($product->video_url)
                        <!-- Video Play Button Overlay (Figma Match) -->
                        <button type="button" 
                                wire:click="selectMedia('{{ $product->video_url }}', true)"
                                class="absolute inset-0 flex items-center justify-center bg-black/20 hover:bg-black/30 transition-colors group">
                            <span class="w-16 h-16 rounded-full bg-white/90 text-[#002447] flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform pl-1">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                            </span>
                        </button>
                    @endif
                @endif
            </div>

            <!-- 4 Thumbnail Gallery Boxes (Figma Match) -->
            <div class="grid grid-cols-4 gap-3">
                <!-- Main image thumb -->
                <button type="button" 
                        wire:click="selectMedia('{{ $product->main_image }}', false)"
                        class="aspect-square rounded-xl border-2 overflow-hidden bg-slate-100 transition-all {{ $activeMedia === $product->main_image && !$isVideoActive ? 'border-amber-400 ring-2 ring-amber-200' : 'border-slate-200 hover:border-slate-300' }}">
                    <img src="{{ $product->main_image }}" alt="Vista 1" class="w-full h-full object-cover">
                </button>

                <!-- Additional Gallery Images -->
                @foreach ($product->images->take(3) as $thumb)
                    <button type="button" 
                            wire:click="selectMedia('{{ $thumb->image_path }}', false)"
                            class="aspect-square rounded-xl border-2 overflow-hidden bg-slate-100 transition-all {{ $activeMedia === $thumb->image_path && !$isVideoActive ? 'border-amber-400 ring-2 ring-amber-200' : 'border-slate-200 hover:border-slate-300' }}">
                        <img src="{{ $thumb->image_path }}" alt="Vista {{ $loop->iteration + 1 }}" class="w-full h-full object-cover">
                    </button>
                @endforeach

                <!-- If fewer than 4, fill placeholder slots -->
                @for ($i = $product->images->count(); $i < 3; $i++)
                    <div class="aspect-square rounded-xl border-2 border-dashed border-slate-200 flex items-center justify-center bg-slate-50 text-slate-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Right Column: Details & Direct Contact Box (Figma Match) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Header Info -->
            <div class="space-y-2">
                <!-- Shipping and Stock Badges (Figma Match) -->
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $product->has_shipping ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                        </svg>
                        Envío {{ $product->has_shipping ? '(SI)' : '(NO)' }}
                    </span>

                    <span class="bg-sky-100 text-sky-800 text-xs font-bold px-3 py-1 rounded-full">
                        Quedan {{ $product->stock }}
                    </span>
                </div>

                <!-- Product Title -->
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#002447] tracking-tight leading-snug">
                    {{ $product->name }}
                </h1>

                <!-- Rating Stars -->
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <div class="flex text-amber-400">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span class="text-slate-300">★</span>
                    </div>
                    <span class="font-medium text-xs text-slate-500">(127 reseñas)</span>
                    <span class="text-slate-300">|</span>
                    <span class="text-xs text-slate-500">Condición: <strong class="text-slate-800">{{ $product->condition }}</strong></span>
                </div>

                <!-- Large Price in Soles -->
                <div class="pt-2">
                    <p class="text-3xl sm:text-4xl font-extrabold text-[#002447]">
                        {{ $product->formatted_price }}
                    </p>
                </div>
            </div>

            <!-- Detalles Section (Figma Match) -->
            <div class="space-y-2 border-t border-slate-200 pt-4">
                <h3 class="font-bold text-slate-900 text-base">Detalles</h3>
                <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line bg-slate-50 p-4 rounded-xl border border-slate-100 max-h-56 overflow-y-auto">
                    {{ $product->description }}
                </div>
            </div>

            <!-- Direct Contact Box ("Envía un mensaje al vendedor" - Figma Match) -->
            <div class="bg-slate-100 rounded-2xl p-5 border border-slate-200 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-[#002447] text-white flex items-center justify-center font-bold text-xs">
                            {{ Str::substr($product->store->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900">{{ $product->store->name }}</p>
                            <p class="text-[11px] text-slate-500">Responde usualmente en minutos</p>
                        </div>
                    </div>
                    
                    @if ($product->contact_phone)
                        <!-- Direct WhatsApp Coordination Button -->
                        @php
                            $waNumber = preg_replace('/[^0-9]/', '', $product->contact_phone);
                            $waMsg = urlencode("¡Hola {$product->store->name}! Vi tu publicación en ToyBox sobre \"{$product->name}\" ({$product->formatted_price}) y me interesa coordinar la compra.");
                        @endphp
                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-3 py-1.5 rounded-lg shadow-xs transition-colors"
                           title="Coordinar directamente por WhatsApp">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                            </svg>
                            WhatsApp
                        </a>
                    @endif
                </div>

                <p class="text-xs text-slate-700 font-bold">
                    Envía un mensaje al vendedor
                </p>

                <!-- Message Form Matching Figma Screen -->
                <form wire:submit.prevent="sendMessage" class="space-y-3">
                    <div class="relative">
                        <input type="text" 
                               wire:model="contactMessage"
                               placeholder="Hola, ¿sigue disponible? ¿Podemos coordinar?" 
                               class="w-full bg-white text-slate-900 placeholder:text-slate-400 rounded-full pl-4 pr-12 py-2.5 text-xs sm:text-sm border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#002447]">
                        
                        <button type="submit" 
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-[#002447] hover:bg-sky-900 text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                    @error('contactMessage')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror

                    <div class="text-[11px] text-slate-500 italic">
                        * Trato directo: acuerda con el vendedor el recojo en persona o envío independiente.
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Productos Relacionados Section (Figma Match) -->
    @if ($relatedProducts->isNotEmpty())
        <div class="pt-8 border-t border-slate-200 space-y-4">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#002447] tracking-tight">
                Productos Relacionados
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($relatedProducts as $rel)
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                        <a href="{{ route('products.show', $rel->slug) }}" class="block aspect-square bg-slate-100 overflow-hidden" wire:navigate>
                            <img src="{{ $rel->main_image }}" alt="{{ $rel->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-200">
                        </a>
                        <div class="p-3 space-y-1.5">
                            <a href="{{ route('products.show', $rel->slug) }}" class="font-bold text-xs sm:text-sm text-slate-800 hover:text-amber-600 line-clamp-1 block" wire:navigate>
                                {{ $rel->name }}
                            </a>
                            <p class="font-extrabold text-sm text-[#002447]">{{ $rel->formatted_price }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
