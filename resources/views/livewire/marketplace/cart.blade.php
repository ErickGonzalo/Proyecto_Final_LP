<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <!-- Title with Yellow Line (Figma Screenshot 031812 Match) -->
    <div>
        <div class="w-12 h-1.5 bg-[#FFC107] rounded-full mb-1"></div>
        <h1 class="text-3xl font-extrabold text-[#002447] tracking-tight">
            Carrito de compras
        </h1>
    </div>

    @if ($items->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Cart Items List (Figma Match) -->
            <div class="lg:col-span-8 space-y-4">
                @foreach ($items as $item)
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        
                        <!-- Product Image + Stock Tag -->
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <div class="relative w-24 h-24 rounded-xl overflow-hidden bg-slate-100 shrink-0 border border-slate-200">
                                <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                <div class="absolute bottom-0 left-0 right-0 bg-sky-100 text-sky-800 text-[10px] font-bold text-center py-0.5">
                                    Quedan {{ $item->stock }}
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="space-y-1.5 flex-1 min-w-0">
                                <a href="{{ route('products.show', $item->slug) }}" 
                                   class="font-bold text-base text-slate-900 hover:text-amber-600 truncate block"
                                   wire:navigate>
                                    {{ $item->name }}
                                </a>

                                <!-- Seller Link Dropdown -->
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <span class="inline-flex items-center gap-1 font-semibold text-[#002447]">
                                        <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $item->store_name }}
                                    </span>
                                    @if ($item->has_shipping)
                                        <span class="text-emerald-700 font-medium">• Envío disponible</span>
                                    @else
                                        <span class="text-amber-700 font-medium">• Solo recojo</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Stepper and Price & Trash Button (Figma Match) -->
                        <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                            
                            <!-- Quantity Stepper (Yellow Pill Button) -->
                            <div class="inline-flex items-center bg-[#FFC107] text-slate-950 rounded-lg px-2 py-1 font-bold shadow-xs">
                                <button type="button" 
                                        wire:click="updateQuantity({{ $item->cart_id }}, -1)"
                                        class="w-7 h-7 flex items-center justify-center hover:bg-amber-400 rounded transition-colors text-base font-extrabold active:scale-95">
                                    -
                                </button>
                                <span class="w-8 text-center text-sm font-extrabold">
                                    {{ $item->quantity }}
                                </span>
                                <button type="button" 
                                        wire:click="updateQuantity({{ $item->cart_id }}, 1)"
                                        class="w-7 h-7 flex items-center justify-center hover:bg-amber-400 rounded transition-colors text-base font-extrabold active:scale-95"
                                        @if($item->quantity >= $item->stock) disabled @endif>
                                    +
                                </button>
                            </div>

                            <!-- Delete / Trash Button -->
                            <button type="button" 
                                    wire:click="removeItem({{ $item->cart_id }})"
                                    class="text-slate-400 hover:text-rose-600 transition-colors p-1.5 rounded-lg hover:bg-rose-50"
                                    title="Quitar juguete">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>

                            <!-- Subtotal Price in Soles -->
                            <div class="text-right min-w-[80px]">
                                <span class="font-extrabold text-base sm:text-lg text-[#002447]">
                                    {{ $item->formatted_subtotal }}
                                </span>
                            </div>

                        </div>

                    </div>
                @endforeach

                <!-- Direct Coordination Accordion by Seller -->
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 space-y-3">
                    <div class="flex items-center gap-2 text-[#002447]">
                        <svg class="w-5 h-5 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <h3 class="font-extrabold text-sm sm:text-base">Coordinación directa con los vendedores</h3>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Este marketplace opera mediante <strong>trato directo</strong>: no cobramos comisiones ni realizamos cobros con tarjeta en línea. Para adquirir tus artículos guardados, contacta a cada vendedor:
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        @foreach ($groupedBySeller as $sellerName => $sellerItems)
                            <div class="bg-white rounded-xl p-3 border border-amber-200/80 shadow-xs flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-xs font-bold text-slate-800">{{ $sellerName }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $sellerItems->count() }} producto(s)</p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    @php
                                        $sellerPhone = $sellerItems->first()->store_phone ?? null;
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $sellerPhone ?? '');
                                        $itemsList = $sellerItems->pluck('name')->join(', ');
                                        $waText = urlencode("¡Hola {$sellerName}! Tengo en mi carrito de ToyBox: {$itemsList}. Quisiera coordinar detalles para concretar la compra.");
                                    @endphp
                                    @if ($cleanPhone)
                                        <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waText }}" 
                                           target="_blank"
                                           class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-xs flex items-center gap-1">
                                            WhatsApp
                                        </a>
                                    @endif
                                    <a href="{{ route('stores.show', $sellerItems->first()->store_slug) }}" 
                                       class="bg-[#002447] hover:bg-sky-900 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-xs"
                                       wire:navigate>
                                        Ver Tienda
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Resumen de compra & ToyBox Promo Banner (Figma Match) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Resumen de Compra Card (Figma Match) -->
                <div class="bg-slate-100 rounded-2xl p-6 border border-slate-200 space-y-4">
                    <h2 class="text-xl font-extrabold text-[#002447]">
                        Resumen de compra
                    </h2>

                    <div class="space-y-3 text-sm text-slate-700 border-t border-slate-200 pt-4">
                        <div class="flex items-center justify-between">
                            <span>Productos ({{ $totalQuantity }})</span>
                            <span class="font-bold text-slate-900">{{ $formattedTotal }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="flex items-center gap-1">
                                Envíos independientes
                                <span class="text-slate-400 font-normal">({{ $shippingCount }} admiten envío)</span>
                            </span>
                            <span class="font-medium text-slate-600">Por coordinar</span>
                        </div>
                        <div class="flex items-center justify-between text-base font-extrabold text-[#002447] border-t border-slate-200 pt-3">
                            <span>Total estimado</span>
                            <span class="text-xl">{{ $formattedTotal }}</span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('home') }}" 
                           class="w-full bg-[#002447] hover:bg-sky-900 text-white font-bold py-2.5 rounded-xl text-xs sm:text-sm text-center block transition-colors"
                           wire:navigate>
                            Seguir explorando juguetes
                        </a>
                    </div>
                </div>

                <!-- Promotional Card with Welcome & Button (Figma Screenshot 031812 Match) -->
                <div class="bg-gradient-to-br from-amber-100 via-sky-50 to-amber-50 rounded-2xl p-6 border border-amber-200 shadow-sm space-y-4 text-center">
                    <x-toybox-logo size="md" variant="light" class="justify-center" />
                    <p class="text-xs text-slate-600 leading-relaxed font-medium">
                        Los mejores juguetes para grandes aventuras y sonrisas infinitas.
                    </p>
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center gap-1.5 bg-[#FFC107] hover:bg-amber-400 text-slate-950 font-bold px-5 py-2.5 rounded-xl text-xs sm:text-sm shadow-xs transition-all"
                       wire:navigate>
                        <span>Ver Productos</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    @else
        <!-- Empty Cart -->
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center space-y-4">
            <div class="w-16 h-16 mx-auto bg-amber-100 rounded-full flex items-center justify-center text-amber-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-800">Tu carrito de compras está vacío</h2>
            <p class="text-sm text-slate-500 max-w-md mx-auto">
                No tienes juguetes guardados en tu carrito en este momento. Explora nuestro catálogo y agrega los que te interesen para coordinar directamente con los vendedores.
            </p>
            <div class="pt-2">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center gap-2 bg-[#FFC107] hover:bg-amber-400 text-slate-950 font-bold px-6 py-2.5 rounded-xl shadow-xs transition-all text-sm"
                   wire:navigate>
                    Explorar Juguetes
                </a>
            </div>
        </div>
    @endif

</div>
