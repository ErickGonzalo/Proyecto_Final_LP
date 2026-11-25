<?php

namespace App\Livewire\Marketplace;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.marketplace')]
class StoreProfile extends Component
{
    public Store $store;

    public string $activeMedia = '';

    public string $contactMessage = '';

    public bool $locationOpen = false;

    public function mount(Store $store): void
    {
        $this->store = $store->load(['products.category', 'images', 'reviews', 'user']);
        $this->activeMedia = $store->banner_path ?: ($store->images->first()?->image_path ?: 'https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?auto=format&fit=crop&w=1000&q=80');
    }

    public function selectMedia(string $path): void
    {
        $this->activeMedia = $path;
    }

    public function sendMessage(): void
    {
        $this->validate([
            'contactMessage' => 'required|min:2|max:1000',
        ]);

        if (! Auth::check()) {
            session()->flash('error', 'Debes iniciar sesión para comunicarte con esta tienda.');
            $this->redirectRoute('login');

            return;
        }

        if (Auth::id() === $this->store->user_id) {
            session()->flash('error', 'No puedes enviarte mensajes a tu propia tienda.');

            return;
        }

        $conversation = Conversation::firstOrCreate([
            'buyer_id' => Auth::id(),
            'seller_id' => $this->store->user_id,
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'message' => $this->contactMessage,
            'is_read' => false,
        ]);

        $this->contactMessage = '';
        session()->flash('success', '¡Mensaje enviado a la tienda con éxito!');
        $this->redirectRoute('messages.show', $conversation->id);
    }

    public function render()
    {
        return view('livewire.marketplace.store-profile');
    }
}
