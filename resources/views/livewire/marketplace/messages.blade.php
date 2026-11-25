<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between border-b border-slate-200 pb-4">
        <div>
            <div class="w-12 h-1.5 bg-[#FFC107] rounded-full mb-1"></div>
            <h1 class="text-3xl font-extrabold text-[#002447] tracking-tight">
                Mensajes y Coordinaciones
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Coordina de forma directa con compradores y vendedores sobre detalles del juguete y entrega.
            </p>
        </div>
    </div>

    <!-- Conversations Container -->
    @if ($conversations->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[550px]">
            
            <!-- Left List: Conversations -->
            <div class="md:col-span-5 lg:col-span-4 border-r border-slate-200 divide-y divide-slate-100 overflow-y-auto max-h-[600px]">
                @foreach ($conversations as $conv)
                    @php
                        $isMeSeller = auth()->id() === $conv->seller_id;
                        $otherUser = $isMeSeller ? $conv->buyer : $conv->seller;
                        $storeName = $isMeSeller ? $conv->buyer->name : ($conv->seller->store->name ?? $conv->seller->name);
                        $isSelected = $selectedConversationId === $conv->id;
                    @endphp
                    <button type="button" 
                            wire:click="selectConversation({{ $conv->id }})"
                            class="w-full text-left p-4 hover:bg-slate-50 transition-colors flex items-start gap-3 {{ $isSelected ? 'bg-amber-50/70 border-l-4 border-amber-400' : '' }}">
                        <div class="w-10 h-10 rounded-full bg-[#002447] text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            {{ Str::substr($storeName, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $storeName }}</p>
                                <span class="text-[10px] text-slate-400">{{ $conv->latestMessage?->created_at->diffForHumans(null, true) }}</span>
                            </div>
                            @if ($conv->product)
                                <p class="text-[11px] font-semibold text-amber-600 truncate">
                                    {{ $conv->product->name }}
                                </p>
                            @endif
                            <p class="text-xs text-slate-500 truncate mt-0.5">
                                {{ $conv->latestMessage?->message ?? 'Sin mensajes aún' }}
                            </p>
                        </div>
                    </button>
                @endforeach
            </div>

            <!-- Right Box: Active Chat -->
            <div class="md:col-span-7 lg:col-span-8 flex flex-col justify-between h-[600px] bg-slate-50">
                @if ($activeConversation)
                    @php
                        $isMeSeller = auth()->id() === $activeConversation->seller_id;
                        $partnerName = $isMeSeller ? $activeConversation->buyer->name : ($activeConversation->seller->store->name ?? $activeConversation->seller->name);
                    @endphp

                    <!-- Chat Header -->
                    <div class="p-4 bg-white border-b border-slate-200 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-[#002447] text-white flex items-center justify-center font-bold text-xs">
                                {{ Str::substr($partnerName, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-slate-900">{{ $partnerName }}</h3>
                                @if ($activeConversation->product)
                                    <a href="{{ route('products.show', $activeConversation->product->slug) }}" class="text-xs text-amber-600 hover:underline font-medium block truncate" wire:navigate>
                                        Juguete: {{ $activeConversation->product->name }} ({{ $activeConversation->product->formatted_price }})
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if ($activeConversation->product)
                            <a href="{{ route('products.show', $activeConversation->product->slug) }}" class="bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold text-xs px-3 py-1.5 rounded-lg transition-colors" wire:navigate>
                                Ver Publicación
                            </a>
                        @endif
                    </div>

                    <!-- Messages Scroll Area -->
                    <div class="p-4 overflow-y-auto flex-1 space-y-3">
                        @foreach ($activeConversation->messages as $msg)
                            @php $isMe = $msg->sender_id === auth()->id(); @endphp
                            <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-md rounded-2xl p-3 text-xs sm:text-sm shadow-xs {{ $isMe ? 'bg-[#002447] text-white rounded-br-none' : 'bg-white text-slate-800 border border-slate-200 rounded-bl-none' }}">
                                    <p class="leading-relaxed whitespace-pre-wrap">{{ $msg->message }}</p>
                                    <p class="text-[10px] mt-1 text-right {{ $isMe ? 'text-slate-300' : 'text-slate-400' }}">
                                        {{ $msg->created_at->format('H:i') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Send Form -->
                    <form wire:submit.prevent="send" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
                        <input type="text" 
                               wire:model="newMessage"
                               placeholder="Escribe tu mensaje o coordinar entrega..." 
                               class="flex-1 bg-slate-100 text-slate-900 rounded-full px-4 py-2.5 text-xs sm:text-sm border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#002447]">
                        
                        <button type="submit" 
                                class="bg-[#FFC107] hover:bg-amber-400 text-slate-950 font-bold px-5 py-2.5 rounded-full text-xs sm:text-sm flex items-center gap-1.5 shadow-xs transition-colors shrink-0">
                            <span>Enviar</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </form>
                @else
                    <div class="flex items-center justify-center h-full text-slate-400 text-sm">
                        Selecciona una conversación para ver los mensajes.
                    </div>
                @endif
            </div>

        </div>
    @else
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center space-y-3">
            <div class="w-16 h-16 mx-auto bg-amber-100 rounded-full flex items-center justify-center text-amber-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800">No tienes conversaciones activas</h3>
            <p class="text-sm text-slate-500 max-w-md mx-auto">
                Cuando consultes por un juguete en su ficha o los compradores te envíen un mensaje, las conversaciones aparecerán aquí.
            </p>
        </div>
    @endif

</div>
