<?php

namespace App\Livewire\Marketplace;

use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CartCounter extends Component
{
    public int $count = 0;

    public function mount(): void
    {
        $this->updateCount();
    }

    #[On('cart-updated')]
    public function updateCount(): void
    {
        if (Auth::check()) {
            $this->count = (int) CartItem::where('user_id', Auth::id())->sum('quantity');
        } else {
            $sessionCart = session()->get('cart', []);
            $this->count = (int) array_sum($sessionCart);
        }
    }

    public function render()
    {
        return view('livewire.marketplace.cart-counter');
    }
}
