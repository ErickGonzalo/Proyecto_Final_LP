<?php

use App\Livewire\Marketplace\Home;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Livewire\Livewire;

test('home page displays marketplace catalog', function () {
    $response = $this->get(route('home'));
    $response->assertOk();
});

test('catalog displays active products', function () {
    $user = User::factory()->create();
    $store = Store::create([
        'user_id' => $user->id,
        'name' => 'Tienda Test',
        'slug' => 'tienda-test',
    ]);
    $cat = Category::create([
        'name' => 'Autos Test',
        'slug' => 'autos-test',
    ]);
    $prod = Product::create([
        'store_id' => $store->id,
        'category_id' => $cat->id,
        'name' => 'Juguete Espectacular',
        'slug' => 'juguete-espectacular',
        'price' => 59.90,
        'stock' => 5,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    Livewire::test(Home::class)
        ->assertSee('Juguete Espectacular')
        ->assertSee('S/59.90');
});

test('catalog filters by category strictly', function () {
    $user = User::factory()->create();
    $store = Store::create([
        'user_id' => $user->id,
        'name' => 'Tienda Test 2',
        'slug' => 'tienda-test-2',
    ]);

    $cat1 = Category::create(['name' => 'Muñecas Exclusivas', 'slug' => 'munecas-exclusivas']);
    $cat2 = Category::create(['name' => 'Juegos de Mesa Test', 'slug' => 'juegos-de-mesa-test']);

    Product::create([
        'store_id' => $store->id,
        'category_id' => $cat1->id,
        'name' => 'Muñeca Princesa',
        'slug' => 'muneca-princesa',
        'price' => 45.00,
        'stock' => 3,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    Product::create([
        'store_id' => $store->id,
        'category_id' => $cat2->id,
        'name' => 'Ajedrez de Madera',
        'slug' => 'ajedrez-de-madera',
        'price' => 80.00,
        'stock' => 2,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    Livewire::test(Home::class)
        ->set('categoria', 'munecas-exclusivas')
        ->assertSee('Muñeca Princesa')
        ->assertDontSee('Ajedrez de Madera');
});

test('catalog filters by shipping option', function () {
    $user = User::factory()->create();
    $store = Store::create([
        'user_id' => $user->id,
        'name' => 'Tienda Test 3',
        'slug' => 'tienda-test-3',
    ]);
    $cat = Category::create(['name' => 'General', 'slug' => 'general-test']);

    Product::create([
        'store_id' => $store->id,
        'category_id' => $cat->id,
        'name' => 'Juguete Con Envio',
        'slug' => 'juguete-con-envio',
        'price' => 30.00,
        'stock' => 2,
        'has_shipping' => true,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    Product::create([
        'store_id' => $store->id,
        'category_id' => $cat->id,
        'name' => 'Juguete Solo Recojo',
        'slug' => 'juguete-solo-recojo',
        'price' => 30.00,
        'stock' => 2,
        'has_shipping' => false,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    Livewire::test(Home::class)
        ->set('shipping', true)
        ->assertSee('Juguete Con Envio')
        ->assertDontSee('Juguete Solo Recojo');
});
