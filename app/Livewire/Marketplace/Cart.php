<?php

namespace App\Livewire\Marketplace;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.marketplace')]
class Cart extends Component
{
    public function updateQuantity(int $itemId, int $change): void
    {
        if (Auth::check()) {
            $item = CartItem::where('user_id', Auth::id())->where('id', $itemId)->first();
            if ($item) {
                $newQty = $item->quantity + $change;
                if ($newQty > 0 && $newQty <= $item->product->stock) {
                    $item->quantity = $newQty;
                    $item->save();
                } elseif ($newQty <= 0) {
                    $item->delete();
                }
            }
        } else {
            $cart = session()->get('cart', []);
            if (isset($cart[$itemId])) {
                $product = Product::find($itemId);
                $newQty = $cart[$itemId] + $change;
                if ($newQty > 0 && (! $product || $newQty <= $product->stock)) {
                    $cart[$itemId] = $newQty;
                } else {
                    unset($cart[$itemId]);
                }
                session()->put('cart', $cart);
            }
        }

        $this->dispatch('cart-updated');
    }

    public function removeItem(int $itemId): void
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->where('id', $itemId)->delete();
        } else {
            $cart = session()->get('cart', []);
            unset($cart[$itemId]);
            session()->put('cart', $cart);
        }

        $this->dispatch('cart-updated');
        session()->flash('success', 'Producto quitado del carrito.');
    }

    public function clearCart(): void
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
        } else {
            session()->forget('cart');
        }

        $this->dispatch('cart-updated');
        session()->flash('success', 'El carrito se ha vaciado.');
    }

    public function render()
    {
        $items = collect();
        $totalAmount = 0.0;
        $totalQuantity = 0;
        $shippingCount = 0;

        if (Auth::check()) {
            $dbItems = CartItem::with(['product.store', 'product.category'])
                ->where('user_id', Auth::id())
                ->get();

            foreach ($dbItems as $item) {
                if ($item->product) {
                    $subtotal = (float) ($item->quantity * $item->product->price);
                    $totalAmount += $subtotal;
                    $totalQuantity += $item->quantity;
                    if ($item->product->has_shipping) {
                        $shippingCount++;
                    }

                    $items->push((object) [
                        'cart_id' => $item->id,
                        'product_id' => $item->product->id,
                        'name' => $item->product->name,
                        'slug' => $item->product->slug,
                        'image' => $item->product->main_image,
                        'stock' => $item->product->stock,
                        'price' => $item->product->price,
                        'formatted_price' => $item->product->formatted_price,
                        'quantity' => $item->quantity,
                        'subtotal' => $subtotal,
                        'formatted_subtotal' => 'S/'.number_format($subtotal, 2),
                        'has_shipping' => $item->product->has_shipping,
                        'store_name' => $item->product->store->name,
                        'store_slug' => $item->product->store->slug,
                        'store_phone' => $item->product->store->contact_phone,
                    ]);
                }
            }
        } else {
            $sessionCart = session()->get('cart', []);
            if (! empty($sessionCart)) {
                $products = Product::with(['store', 'category'])
                    ->whereIn('id', array_keys($sessionCart))
                    ->get();

                foreach ($products as $prod) {
                    $qty = (int) $sessionCart[$prod->id];
                    $subtotal = (float) ($qty * $prod->price);
                    $totalAmount += $subtotal;
                    $totalQuantity += $qty;
                    if ($prod->has_shipping) {
                        $shippingCount++;
                    }

                    $items->push((object) [
                        'cart_id' => $prod->id,
                        'product_id' => $prod->id,
                        'name' => $prod->name,
                        'slug' => $prod->slug,
                        'image' => $prod->main_image,
                        'stock' => $prod->stock,
                        'price' => $prod->price,
                        'formatted_price' => $prod->formatted_price,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                        'formatted_subtotal' => 'S/'.number_format($subtotal, 2),
                        'has_shipping' => $prod->has_shipping,
                        'store_name' => $prod->store->name,
                        'store_slug' => $prod->store->slug,
                        'store_phone' => $prod->store->contact_phone,
                    ]);
                }
            }
        }

        // Group items by seller for direct coordination
        $groupedBySeller = $items->groupBy('store_name');

        return view('livewire.marketplace.cart', [
            'items' => $items,
            'groupedBySeller' => $groupedBySeller,
            'totalAmount' => $totalAmount,
            'formattedTotal' => 'S/'.number_format($totalAmount, 2),
            'totalQuantity' => $totalQuantity,
            'shippingCount' => $shippingCount,
        ]);
    }
}
