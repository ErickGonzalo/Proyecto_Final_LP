<?php

namespace App\Livewire\Marketplace;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.marketplace')]
class Home extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public ?string $categoria = null;

    #[Url(as: 'min')]
    public ?string $minPrice = null;

    #[Url(as: 'max')]
    public ?string $maxPrice = null;

    #[Url]
    public bool $shipping = false;

    public function mount(): void
    {
        $this->search = request('q', $this->search);
        $this->categoria = request('categoria', $this->categoria);
        $this->minPrice = request('min', $this->minPrice);
        $this->maxPrice = request('max', $this->maxPrice);
        $this->shipping = (bool) request('shipping', $this->shipping);
    }

    public function selectCategory(?string $slug): void
    {
        $this->categoria = $slug;
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->categoria = null;
        $this->minPrice = null;
        $this->maxPrice = null;
        $this->shipping = false;
        $this->resetPage();
    }

    public function addToCart(int $productId): void
    {
        $product = Product::findOrFail($productId);

        if ($product->stock < 1) {
            session()->flash('error', 'El producto está agotado.');

            return;
        }

        if (Auth::check()) {
            $cartItem = CartItem::firstOrNew([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);

            $cartItem->quantity = min(($cartItem->quantity ?? 0) + 1, $product->stock);
            $cartItem->save();
        } else {
            $cart = session()->get('cart', []);
            $cart[$productId] = min(($cart[$productId] ?? 0) + 1, $product->stock);
            session()->put('cart', $cart);
        }

        $this->dispatch('cart-updated');
        session()->flash('success', "¡{$product->name} fue agregado a tu carrito!");
    }

    public function render()
    {
        $query = Product::with(['category', 'store'])
            ->where('status', 'active');

        // Text search filter
        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }

        // Category / Subcategory filter
        if (! empty($this->categoria)) {
            $category = Category::with('children')->where('slug', $this->categoria)->first();
            if ($category) {
                $categoryIds = $category->children->pluck('id')->prepend($category->id);
                $query->whereIn('category_id', $categoryIds);
            }
        }

        // Price range filters
        if (! empty($this->minPrice) && is_numeric($this->minPrice)) {
            $query->where('price', '>=', (float) $this->minPrice);
        }
        if (! empty($this->maxPrice) && is_numeric($this->maxPrice)) {
            $query->where('price', '<=', (float) $this->maxPrice);
        }

        // Shipping option filter
        if ($this->shipping) {
            $query->where('has_shipping', true);
        }

        $products = $query->latest()->paginate(15);
        $topCategories = Category::whereNull('parent_id')->orderBy('sort_order')->take(8)->get();

        return view('livewire.marketplace.home', [
            'products' => $products,
            'topCategories' => $topCategories,
        ]);
    }
}
