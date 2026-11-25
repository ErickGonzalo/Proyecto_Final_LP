<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Title with Yellow Accent Bar (Figma Screenshot 032250 Match) -->
    <div class="flex items-center justify-between border-b border-slate-200 pb-4">
        <div>
            <div class="w-12 h-1.5 bg-[#FFC107] rounded-full mb-1"></div>
            <h1 class="text-3xl font-extrabold text-[#002447] tracking-tight">
                {{ $isEditing ? 'Editar Juguete' : 'Vender' }}
            </h1>
        </div>

        <a href="{{ route('store.manage') }}"
           class="text-xs sm:text-sm font-bold text-slate-600 hover:text-[#002447] transition-colors"
           wire:navigate>
            Volver a Mi Tienda
        </a>
    </div>

    <!-- Main Publication Form (Figma Match) -->
    <form wire:submit.prevent="save" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

        <!-- Left Column: Image Uploads (1 Large + 4 Small slots with "+" icon) -->
        <div class="lg:col-span-6 space-y-4">

            <!-- Large Main Image Upload Box -->
            <label class="relative block aspect-4/3 rounded-2xl border-2 border-dashed border-slate-300 hover:border-amber-400 bg-slate-100 overflow-hidden cursor-pointer transition-colors group">
                <input type="file" wire:model="mainPhoto" accept="image/*" class="sr-only">

                @if ($mainPhoto)
                    <img src="{{ $mainPhoto->temporaryUrl() }}" alt="Previsualización" class="w-full h-full object-cover">
                @elseif ($product && $product->main_image)
                    <img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?auto=format&fit=crop&w=600&q=80';">
                @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 group-hover:text-amber-500">
                        <svg class="w-20 h-20 stroke-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="text-xs font-bold mt-2">Foto principal del juguete</span>
                    </div>
                @endif

                <div wire:loading wire:target="mainPhoto" class="absolute inset-0 bg-black/50 flex items-center justify-center text-white text-xs font-bold">
                    Procesando foto...
                </div>
            </label>
            @error('mainPhoto') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror

            <!-- 4 Thumbnail Slots (Figma Match) -->
            <div class="grid grid-cols-4 gap-3">
                @for ($i = 1; $i <= 4; $i++)
                    @php
                        $photoVar = "galleryPhoto{$i}";
                        $existingImage = $existingGalleryImages->get($i)?->image_path
                            ?? $existingGalleryImages->values()->get($i - 1)?->image_path
                            ?? null;
                    @endphp
                    <label class="relative aspect-square rounded-xl border-2 border-dashed border-slate-300 hover:border-amber-400 bg-slate-100 overflow-hidden cursor-pointer transition-colors flex items-center justify-center group">
                        <input type="file" wire:model="{{ $photoVar }}" accept="image/*" class="sr-only">

                        @if ($$photoVar)
                            <img src="{{ $$photoVar->temporaryUrl() }}" alt="Thumb {{ $i }}" class="w-full h-full object-cover">
                        @elseif ($existingImage)
                            <img src="{{ $existingImage }}" alt="Thumb {{ $i }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?auto=format&fit=crop&w=600&q=80';">
                        @else
                            <svg class="w-8 h-8 text-slate-400 group-hover:text-amber-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        @endif

                        <div wire:loading wire:target="{{ $photoVar }}" class="absolute inset-0 bg-black/40 flex items-center justify-center text-[10px] text-white">
                            ...
                        </div>
                    </label>
                @endfor
            </div>

            <p class="text-xs text-slate-500">
                Sube fotos nítidas desde diferentes ángulos para que los compradores conozcan tu juguete.
            </p>
        </div>

        <!-- Right Column: Product Data Inputs (Figma Screenshot 032250 Match) -->
        <div class="lg:col-span-6 space-y-5">

            <!-- Header bar with Shipping Toggle (Figma Match) -->
            <div class="flex items-center justify-end pb-1 border-b border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <svg class="w-4 h-4 text-[#002447]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                    </svg>
                    <span class="text-xs font-bold text-slate-800">Ofrezco Envío Externo</span>
                    <input type="checkbox" wire:model.live="has_shipping" class="sr-only peer">
                    <span class="w-9 h-5 flex items-center rounded-full p-0.5 transition-colors duration-200 {{ $has_shipping ? 'bg-amber-400' : 'bg-slate-300' }}">
                        <span class="w-4 h-4 rounded-full bg-white shadow-xs transition-transform duration-200 {{ $has_shipping ? 'translate-x-4' : 'translate-x-0' }}"></span>
                    </span>
                </label>
            </div>

            <!-- Agregar nombre del producto -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    Agregar nombre del producto
                </label>
                <input type="text"
                       wire:model="name"
                       placeholder="Ej: Helicóptero a control remoto con sensor de altitud"
                       class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]">
                @error('name') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Agregar precio y Cantidad / Stock -->
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                        Agregar precio (S/)
                    </label>
                    <input type="number"
                           step="0.10"
                           wire:model="price"
                           placeholder="79.90"
                           class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]">
                    @error('price') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                        Cantidad (Stock)
                    </label>
                    <input type="number"
                           wire:model="stock"
                           min="1"
                           placeholder="1"
                           class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]">
                    @error('stock') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Categoría y Condición -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                        Categoría
                    </label>
                    <select wire:model="category_id" class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2.5 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]">
                        <option value="">Selecciona una categoría...</option>
                        @foreach ($categories as $parent)
                            <optgroup label="{{ $parent->name }}">
                                <option value="{{ $parent->id }}">{{ $parent->name }} (General)</option>
                                @foreach ($parent->children as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                        Estado / Condición
                    </label>
                    <select wire:model="condition" class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl px-3 py-2.5 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]">
                        <option value="Nuevo">Nuevo (en caja/sellado)</option>
                        <option value="Como nuevo">Como nuevo (excelente estado)</option>
                        <option value="Usado">Usado (buen estado funcional)</option>
                    </select>
                </div>
            </div>

            <!-- Agrega los detalles del producto (Textarea) -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    Agrega los detalles del producto
                </label>
                <textarea wire:model="description"
                          rows="4"
                          placeholder="Describe el estado, materiales, dimensiones, accesorios incluidos, tiempo de uso y cualquier detalle relevante para el comprador..."
                          class="w-full bg-slate-100 text-slate-900 border border-slate-300 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#002447]"></textarea>
                @error('description') <p class="text-xs text-rose-600 font-medium">{{ $message }}</p> @enderror
            </div>

            <!-- Ubicación de entrega y contacto -->
            <div class="space-y-2 border-t border-slate-100 pt-3">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide">
                    Ubicación y Contacto Directo
                </label>
                <div class="grid grid-cols-2 gap-3 text-xs sm:text-sm">
                    <input type="text" wire:model="district" placeholder="Distrito (ej: Miraflores)" class="bg-slate-100 border border-slate-300 rounded-xl px-3 py-2">
                    <input type="text" wire:model="city" placeholder="Ciudad (ej: Lima)" class="bg-slate-100 border border-slate-300 rounded-xl px-3 py-2">
                    <input type="text" wire:model="contact_phone" placeholder="Teléfono / WhatsApp" class="bg-slate-100 border border-slate-300 rounded-xl px-3 py-2">
                    <input type="text" wire:model="address" placeholder="Punto de recojo / referencia" class="bg-slate-100 border border-slate-300 rounded-xl px-3 py-2">
                </div>
            </div>

            <!-- Bottom Action: Publicar Button (Yellow Button Matching Figma) -->
            <div class="pt-4 flex items-center justify-end">
                <button type="submit"
                        class="bg-[#FFC107] hover:bg-amber-400 active:scale-98 text-slate-950 font-extrabold px-10 py-3 rounded-xl text-base shadow-md transition-all">
                    {{ $isEditing ? 'Guardar Cambios' : 'Publicar' }}
                </button>
            </div>

        </div>

    </form>

</div>
