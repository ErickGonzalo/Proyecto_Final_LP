<?php

use App\Livewire\Marketplace\Cart;
use App\Livewire\Marketplace\Home;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Livewire\Livewire;

test('authenticated user can add product to cart and update quantity', function () {
    $user = User::factory()->create();
    $store = Store::create([
        'user_id' => $user->id,
        'name' => 'Tienda Cart Test',
        'slug' => 'tienda-cart-test',
    ]);
    $cat = Category::create(['name' => 'Puzzles', 'slug' => 'puzzles']);
    $product = Product::create([
        'store_id' => $store->id,
        'category_id' => $cat->id,
        'name' => 'Rompecabezas 1000 piezas',
        'slug' => 'rompecabezas-1000-piezas',
        'price' => 65.00,
        'stock' => 10,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    $this->actingAs($user);

    // Add to cart from Home
    Livewire::test(Home::class)
        ->call('addToCart', $product->id)
        ->assertDispatched('cart-updated');

    $this->assertDatabaseHas('cart_items', [
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    // View Cart
    Livewire::test(Cart::class)
        ->assertSee('Rompecabezas 1000 piezas')
        ->assertSee('S/65.00');
});

test('cart allows updating quantity and removing item', function () {
    $user = User::factory()->create();
    $store = Store::create([
        'user_id' => $user->id,
        'name' => 'Tienda Cart Test 2',
        'slug' => 'tienda-cart-test-2',
    ]);
    $cat = Category::create(['name' => 'Trenes', 'slug' => 'trenes-test']);
    $product = Product::create([
        'store_id' => $store->id,
        'category_id' => $cat->id,
        'name' => 'Tren Locomotora',
        'slug' => 'tren-locomotora',
        'price' => 20.00,
        'stock' => 5,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    $this->actingAs($user);

    $cartItem = CartItem::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    // Increment
    Livewire::test(Cart::class)
        ->call('updateQuantity', $cartItem->id, 1)
        ->assertDispatched('cart-updated');

    $this->assertDatabaseHas('cart_items', [
        'id' => $cartItem->id,
        'quantity' => 2,
    ]);

    // Remove
    Livewire::test(Cart::class)
        ->call('removeItem', $cartItem->id)
        ->assertDispatched('cart-updated');

    $this->assertDatabaseMissing('cart_items', [
        'id' => $cartItem->id,
    ]);
});
