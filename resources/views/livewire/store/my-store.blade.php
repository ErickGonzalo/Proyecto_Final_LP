<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

    <!-- Title and Action Bar (Figma Screenshot 032307 Match) -->
    <div class="flex items-center justify-between border-b border-slate-200 pb-4">
        <div>
            <div class="w-12 h-1.5 bg-[#FFC107] rounded-full mb-1"></div>
            <h1 class="text-3xl font-extrabold text-[#002447] tracking-tight">
                Mi Tienda
            </h1>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('stores.show', $store->slug) }}" 
               class="bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs sm:text-sm font-bold px-4 py-2 rounded-xl transition-colors"
               wire:navigate>
                Ver como cliente
            </a>
            <a href="{{ route('products.create') }}" 
               class="bg-[#002447] hover:bg-sky-900 text-white text-xs sm:text-sm font-bold px-5 py-2 rounded-xl flex items-center gap-1.5 shadow-sm transition-all"
               wire:navigate>
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Vender</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Store Profile Configuration (2 Columns: Left Gallery, Right Inputs) -->
    <form wire:submit.prevent="saveStore" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        
        <!-- Left Column: Store Photos (Main Banner + 4 Gallery slots) -->
        <div class="lg:col-span-6 space-y-4">
            
            <!-- Main Store Banner/Photo Upload Box -->
            <label class="relative block aspect-4/3 rounded-2xl border-2 border-dashed border-slate-300 hover:border-amber-400 bg-slate-100 overflow-hidden cursor-pointer transition-colors group">
                <input type="file" wire:model="bannerPhoto" accept="image/*" class="sr-only">
                
                @if ($bannerPhoto)
                    <img src="{{ $bannerPhoto->temporaryUrl() }}" alt="Previsualización Banner" class="w-full h-full object-cover">
                @elseif ($store->banner_path)
                    <img src="{{ $store->banner_path }}" alt="Banner de Tienda" class="w-full h-full object-cover">
                @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 group-hover:text-amber-500">
                        <svg class="w-16 h-16 stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="text-xs font-semibold mt-2">Subir foto principal de tu tienda</span>
                    </div>
                @endif

                <div wire:loading wire:target="bannerPhoto" class="absolute inset-0 bg-black/40 flex items-center justify-center text-white text-xs font-bold">
                    Cargando imagen...
                </div>
            </label>

            <!-- 4 Small Gallery Slots with "+" Placeholder (Figma Match) -->
            <div class="grid grid-cols-4 gap-3">
                @for ($k = 1; $k <= 4; $k++)
                    @php
                        $varName = "galleryPhoto{$k}";
                        $existingImage = $galleryImages[$k]->image_path ?? null;
                    @endphp
                    <label class="relative aspect-square rounded-xl border-2 border-dashed border-slate-300 hover:border-amber-400 bg-slate-100 overflow-hidden cursor-pointer transition-colors flex items-center justify-center group">
                        <input type="file" wire:model="{{ $varName }}" accept="image/*" class="sr-only">
                        
                        @if ($$varName)
                            <img src="{{ $$varName->temporaryUrl() }}" alt="Vista {{ $k }}" class="w-full h-full object-cover">
                        @elseif ($existingImage)
                            <img src="{{ $existingImage }}" alt="Vista {{ $k }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-8 h-8 text-slate-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        @endif

                        <div wire:loading wire:target="{{ $varName }}" class="absolute inset-0 bg-black/50 flex items-center justify-center text-[10px] text-white">
                            ...
                        </div>
                    </label>
                @endfor
            </div>

            <!-- Notice -->
            <p class="text-[11px] text-slate-500">
                Formatos permitidos: JPG, PNG, WEBP. Máx 3MB por foto.
            </p>
        </div>

        <!-- Right Column: Store Information Form (Figma Screenshot 032307 Match) -->
        <div class="lg:col-span-6 space-y-5">
            
            <!-- Store Avatar Icon & Name -->
            <div class="space-y-1.5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-[#002447] text-white flex items-center justify-center font-extrabold text-base ring-4 ring-slate-100 shrink-0">
                        {{ Str::substr($name ?: 'T', 0, 1) }}
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                            Agregar nombre de la Tienda
                        </label>
                        <input type="text" 
                               wire:model="name"
                               placeholder="Ej: Importaciones Shan"
                               class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]">
                    </div>
                </div>
                @error('name') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- ¿Quiénes somos? Description Textarea -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    ¿Quienes somos?
                </label>
                <textarea wire:model="description" 
                          rows="4" 
                          placeholder="Describe brevemente tu tienda, qué tipo de juguetes comercializas o coleccionas y tus garantías..."
                          class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]"></textarea>
                @error('description') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Contáctanos (Email & Phone) -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    Contáctanos
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <input type="email" 
                               wire:model="contact_email"
                               placeholder="E-mail de contacto"
                               class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]">
                        @error('contact_email') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <input type="text" 
                               wire:model="contact_phone"
                               placeholder="Número de teléfono / WhatsApp"
                               class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]">
                        @error('contact_phone') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Ubicación (Figma Screenshot 032307 Match) -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    Ubicación
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" wire:model="department" placeholder="Departamento (ej: Lima)" class="bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2 text-xs sm:text-sm">
                    <input type="text" wire:model="city" placeholder="Ciudad (ej: Lima)" class="bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2 text-xs sm:text-sm">
                    <input type="text" wire:model="province" placeholder="Provincia (ej: Lima)" class="bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2 text-xs sm:text-sm">
                    <input type="text" wire:model="address" placeholder="Dirección / Local" class="bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2 text-xs sm:text-sm">
                    <div class="col-span-2">
                        <input type="text" wire:model="district" placeholder="Distrito (ej: Miraflores, Cercado)" class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2 text-xs sm:text-sm">
                    </div>
                </div>
            </div>

            <!-- Action Buttons (Vender & Guardar Tienda) -->
            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('products.create') }}" 
                   class="bg-[#002447] hover:bg-sky-900 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition-colors"
                   wire:navigate>
                    Vender
                </a>
                <button type="submit" 
                        class="bg-[#FFC107] hover:bg-amber-400 text-slate-950 font-bold px-8 py-2.5 rounded-xl text-sm shadow-md transition-all active:scale-98">
                    Guardar Tienda
                </button>
            </div>

        </div>

    </form>

    <!-- Editar Productos Section (Figma Screenshot 032307 Match) -->
    <div class="pt-10 border-t border-slate-200 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-extrabold text-[#002447] tracking-tight">
                Editar Productos
            </h2>
            <span class="text-xs text-slate-500 font-medium">
                {{ $products->count() }} producto(s) publicado(s)
            </span>
        </div>

        @if ($products->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($products as $prod)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between group">
                        <div class="relative aspect-square bg-slate-100 overflow-hidden">
                            <img src="{{ $prod->main_image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover">
                            <span class="absolute top-2 right-2 bg-slate-900/80 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                                Stock: {{ $prod->stock }}
                            </span>
                        </div>

                        <div class="p-3.5 space-y-2">
                            <div>
                                <p class="font-bold text-xs sm:text-sm text-slate-900 truncate" title="{{ $prod->name }}">
                                    {{ $prod->name }}
                                </p>
                                <p class="text-xs font-extrabold text-[#002447]">
                                    {{ $prod->formatted_price }}
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-1.5 pt-1 border-t border-slate-100">
                                <a href="{{ route('products.edit', $prod->id) }}" 
                                   class="bg-amber-50 hover:bg-amber-100 text-amber-900 font-bold text-center text-xs py-1.5 rounded-lg transition-colors"
                                   wire:navigate>
                                    Editar
                                </a>
                                <button type="button" 
                                        wire:click="deleteProduct({{ $prod->id }})"
                                        wire:confirm="¿Seguro que deseas eliminar esta publicación?"
                                        class="bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-center text-xs py-1.5 rounded-lg transition-colors">
                                    Quitar
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-slate-50 rounded-2xl border border-dashed border-slate-300 p-8 text-center space-y-2">
                <p class="text-sm text-slate-600 font-medium">Aún no has publicado ningún juguete en tu tienda.</p>
                <a href="{{ route('products.create') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#002447] hover:underline" wire:navigate>
                    Comenzar a vender juguetes ahora →
                </a>
            </div>
        @endif
    </div>

</div>
