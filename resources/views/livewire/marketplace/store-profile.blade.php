<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

    <!-- Header & Action Bar (Figma Screenshot 032444 Match) -->
    <div class="flex items-center justify-between border-b border-slate-200 pb-4">
        <div class="flex items-center gap-3">
            <!-- Back Button -->
            <a href="{{ route('home') }}" 
               class="w-10 h-10 rounded-full bg-[#FFC107] hover:bg-amber-400 text-slate-950 flex items-center justify-center shadow-xs transition-all"
               title="Volver"
               wire:navigate>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>

            <!-- Location Popover Toggle Button -->
            <div class="relative">
                <button type="button" 
                        wire:click="$toggle('locationOpen')"
                        class="w-10 h-10 rounded-full bg-[#FFC107] hover:bg-amber-400 text-slate-950 flex items-center justify-center shadow-xs transition-all"
                        title="Ver ubicación de la tienda">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>

                @if ($locationOpen)
                    <div class="absolute left-0 mt-2 w-64 bg-[#002447] text-white rounded-xl shadow-2xl p-4 z-30 border border-sky-800 text-xs space-y-2">
                        <p class="font-bold text-amber-400 border-b border-sky-900 pb-1 uppercase tracking-wide">
                            Ubicación de la tienda
                        </p>
                        <div class="space-y-1 text-slate-300">
                            <p><strong class="text-white">Departamento:</strong> {{ $store->department ?: 'Lima' }}</p>
                            <p><strong class="text-white">Provincia:</strong> {{ $store->province ?: 'Lima' }}</p>
                            <p><strong class="text-white">Distrito:</strong> {{ $store->district ?: 'Cercado de Lima' }}</p>
                            <p><strong class="text-white">Ciudad:</strong> {{ $store->city ?: 'Lima' }}</p>
                            <p><strong class="text-white">Dirección:</strong> {{ $store->address ?: 'Ubicación local' }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Page Title -->
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#002447] tracking-tight">
                Nuestra Tienda
            </h1>
        </div>

        @if ($store->contact_phone)
            @php
                $cleanPhone = preg_replace('/[^0-9]/', '', $store->contact_phone);
                $msg = urlencode("¡Hola {$store->name}! Los contacto a través de ToyBox.");
            @endphp
            <a href="https://wa.me/{{ $cleanPhone }}?text={{ $msg }}" 
               target="_blank"
               class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm px-4 py-2 rounded-xl flex items-center gap-1.5 shadow-xs transition-colors">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                </svg>
                <span>WhatsApp</span>
            </a>
        @endif
    </div>

    <!-- Store Profile Showcase (Figma Match) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        
        <!-- Left: Gallery Media (Main + 4 slots) -->
        <div class="lg:col-span-7 space-y-4">
            <div class="relative bg-slate-100 rounded-2xl border border-slate-200 overflow-hidden shadow-sm aspect-4/3 flex items-center justify-center">
                <img src="{{ $activeMedia }}" alt="{{ $store->name }}" class="w-full h-full object-cover">
            </div>

            <!-- 4 Thumbnails (Figma Match) -->
            <div class="grid grid-cols-4 gap-3">
                @if ($store->banner_path)
                    <button type="button" 
                            wire:click="selectMedia('{{ $store->banner_path }}')"
                            class="aspect-square rounded-xl border-2 overflow-hidden bg-slate-100 transition-all {{ $activeMedia === $store->banner_path ? 'border-amber-400 ring-2 ring-amber-200' : 'border-slate-200' }}">
                        <img src="{{ $store->banner_path }}" alt="Banner" class="w-full h-full object-cover">
                    </button>
                @endif

                @foreach ($store->images->take(4) as $img)
                    <button type="button" 
                            wire:click="selectMedia('{{ $img->image_path }}')"
                            class="aspect-square rounded-xl border-2 overflow-hidden bg-slate-100 transition-all {{ $activeMedia === $img->image_path ? 'border-amber-400 ring-2 ring-amber-200' : 'border-slate-200' }}">
                        <img src="{{ $img->image_path }}" alt="Foto Tienda" class="w-full h-full object-cover">
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Right: Store Info and Direct Contact (Figma Match) -->
        <div class="lg:col-span-5 space-y-6">
            
            <div class="space-y-3">
                <!-- Title & Avatar -->
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 rounded-full bg-[#002447] text-white flex items-center justify-center font-extrabold text-xl ring-4 ring-slate-100 shrink-0">
                        {{ Str::substr($store->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#002447] tracking-tight">
                            {{ $store->name }}
                        </h2>
                        <!-- Rating Stars (Figma Screenshot 032444 Match) -->
                        <div class="flex items-center gap-1.5 text-xs text-slate-500 pt-0.5">
                            <div class="flex text-amber-400">
                                <span>★</span><span>★</span><span>★</span><span>★</span><span class="text-slate-300">★</span>
                            </div>
                            <span class="font-bold text-slate-700">({{ $store->reviews_count ?: 500 }})</span>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="text-sm text-slate-600 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100">
                    {{ $store->description }}
                </div>
            </div>

            <!-- Direct Contact Box (Figma Match) -->
            <div class="bg-slate-100 rounded-2xl p-5 border border-slate-200 space-y-4">
                <p class="text-xs text-slate-800 font-bold uppercase tracking-wide">
                    Envía un mensaje al vendedor
                </p>

                <form wire:submit.prevent="sendMessage" class="space-y-3">
                    <div class="relative">
                        <input type="text" 
                               wire:model="contactMessage"
                               placeholder="Hola, me interesan sus productos..." 
                               class="w-full bg-white text-slate-900 rounded-full pl-4 pr-12 py-2.5 text-xs sm:text-sm border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#002447]">
                        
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
                </form>
            </div>

        </div>

    </div>

    <!-- Nuestros Productos Section (Figma Match) -->
    <div class="pt-8 border-t border-slate-200 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="w-12 h-1.5 bg-[#FFC107] rounded-full mb-1"></div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#002447] tracking-tight">
                    Nuestros Productos
                </h2>
            </div>
            <span class="text-xs text-slate-500 font-medium">
                {{ $store->products->count() }} artículo(s) disponible(s)
            </span>
        </div>

        @if ($store->products->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6">
                @foreach ($store->products as $item)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                        <a href="{{ route('products.show', $item->slug) }}" class="block aspect-square bg-slate-100 overflow-hidden" wire:navigate>
                            <img src="{{ $item->main_image }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </a>
                        <div class="p-3.5 space-y-2">
                            <a href="{{ route('products.show', $item->slug) }}" class="font-bold text-xs sm:text-sm text-slate-900 hover:text-amber-600 truncate block" wire:navigate>
                                {{ $item->name }}
                            </a>
                            <div class="flex items-baseline justify-between">
                                <span class="font-extrabold text-sm sm:text-base text-[#002447]">
                                    {{ $item->formatted_price }}
                                </span>
                                @if ($item->has_shipping)
                                    <span class="text-[10px] text-emerald-700 font-semibold">Envío SI</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-slate-50 rounded-2xl border border-dashed border-slate-300 p-8 text-center text-slate-500 text-sm">
                Esta tienda no tiene productos disponibles en este momento.
            </div>
        @endif
    </div>

</div>
