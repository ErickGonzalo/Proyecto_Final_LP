<?php

namespace App\Livewire\Marketplace;

use App\Models\CartItem;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.marketplace')]
class ProductDetail extends Component
{
    public Product $product;

    public string $activeMedia;

    public bool $isVideoActive = false;

    public string $contactMessage = '';

    public bool $locationOpen = false;

    public bool $vendorMenuOpen = false;

    public function mount(Product $product): void
    {
        $this->product = $product->load(['store.user', 'category', 'images', 'reviews.user']);
        $this->activeMedia = $product->main_image;
        $this->isVideoActive = false;
    }

    public function selectMedia(string $url, bool $isVideo = false): void
    {
        $this->activeMedia = $url;
        $this->isVideoActive = $isVideo;
    }

    public function addToCart(): void
    {
        if ($this->product->stock < 1) {
            session()->flash('error', 'Este producto ya no tiene stock disponible.');

            return;
        }

        if (Auth::check()) {
            $cartItem = CartItem::firstOrNew([
                'user_id' => Auth::id(),
                'product_id' => $this->product->id,
            ]);

            $cartItem->quantity = min(($cartItem->quantity ?? 0) + 1, $this->product->stock);
            $cartItem->save();
        } else {
            $cart = session()->get('cart', []);
            $cart[$this->product->id] = min(($cart[$this->product->id] ?? 0) + 1, $this->product->stock);
            session()->put('cart', $cart);
        }

        $this->dispatch('cart-updated');
        session()->flash('success', "¡{$this->product->name} fue agregado a tu carrito!");
    }

    public function sendMessage(): void
    {
        $this->validate([
            'contactMessage' => 'required|min:2|max:1000',
        ], [
            'contactMessage.required' => 'Escribe un mensaje para el vendedor.',
        ]);

        if (! Auth::check()) {
            session()->flash('error', 'Debes iniciar sesión para comunicarte directamente con el vendedor.');
            $this->redirectRoute('login');

            return;
        }

        $buyerId = Auth::id();
        $sellerId = $this->product->store->user_id;

        if ($buyerId === $sellerId) {
            session()->flash('error', 'No puedes enviarte un mensaje a ti mismo.');

            return;
        }

        // Find or create conversation
        $conversation = Conversation::firstOrCreate([
            'product_id' => $this->product->id,
            'buyer_id' => $buyerId,
            'seller_id' => $sellerId,
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $buyerId,
            'message' => $this->contactMessage,
            'is_read' => false,
        ]);

        $this->contactMessage = '';
        session()->flash('success', '¡Mensaje enviado al vendedor exitosamente!');
        $this->redirectRoute('messages.show', $conversation->id);
    }

    public function render()
    {
        $relatedProducts = Product::where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->where('status', 'active')
            ->take(5)
            ->get();

        return view('livewire.marketplace.product-detail', [
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
