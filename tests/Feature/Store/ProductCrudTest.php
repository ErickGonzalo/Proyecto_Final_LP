<?php

use App\Livewire\Store\MyStore;
use App\Livewire\Store\ProductForm;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('authenticated user can publish a toy via Vender', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $cat = Category::create(['name' => 'Robots', 'slug' => 'robots']);

    $this->actingAs($user);

    $file = UploadedFile::fake()->image('robot.jpg');

    Livewire::test(ProductForm::class)
        ->set('name', 'Robot Inteligente R/C')
        ->set('description', 'Robot interactivo con luces led y sonidos, control remoto infrarrojo.')
        ->set('price', '149.90')
        ->set('stock', 4)
        ->set('category_id', $cat->id)
        ->set('condition', 'Nuevo')
        ->set('has_shipping', true)
        ->set('mainPhoto', $file)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('products', [
        'name' => 'Robot Inteligente R/C',
        'price' => 149.90,
        'stock' => 4,
        'has_shipping' => 1,
    ]);
});

test('user can delete their product from Mi Tienda', function () {
    $user = User::factory()->create();
    $store = $user->getOrCreateStore();
    $cat = Category::create(['name' => 'Bloques', 'slug' => 'bloques']);

    $product = Product::create([
        'store_id' => $store->id,
        'category_id' => $cat->id,
        'name' => 'Bloques para Quitar',
        'slug' => 'bloques-para-quitar',
        'price' => 40.00,
        'stock' => 1,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(MyStore::class)
        ->call('deleteProduct', $product->id)
        ->assertSee('Producto eliminado de tu tienda');

    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);
});

test('user can edit product, toggle shipping, and preserve existing image', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $store = $user->getOrCreateStore();
    $cat = Category::create(['name' => 'Puzzles', 'slug' => 'puzzles']);

    $product = Product::create([
        'store_id' => $store->id,
        'category_id' => $cat->id,
        'name' => 'Rompecabezas 1000 piezas',
        'slug' => 'rompecabezas-1000-piezas',
        'description' => 'Rompecabezas de paisaje alpino completo en caja original sellada.',
        'price' => 89.90,
        'stock' => 2,
        'condition' => 'Nuevo',
        'has_shipping' => true,
        'main_image' => '/storage/products/existing-puzzle.jpg',
        'status' => 'active',
    ]);

    $this->actingAs($user);

    Livewire::test(ProductForm::class, ['product' => $product])
        ->assertSet('has_shipping', true)
        ->set('has_shipping', false)
        ->set('name', 'Rompecabezas 1000 piezas Edición Especial')
        ->call('save')
        ->assertHasNoErrors();

    $product->refresh();
    expect($product->has_shipping)->toBeFalse();
    expect($product->name)->toBe('Rompecabezas 1000 piezas Edición Especial');
    expect($product->getRawOriginal('main_image'))->toBe('/storage/products/existing-puzzle.jpg');
});

test('user can edit product and upload new gallery images', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $store = $user->getOrCreateStore();
    $cat = Category::create(['name' => 'Autos', 'slug' => 'autos']);

    $product = Product::create([
        'store_id' => $store->id,
        'category_id' => $cat->id,
        'name' => 'Auto de Carreras R/C',
        'slug' => 'auto-de-carreras-rc',
        'description' => 'Auto de carreras a escala 1:16 con batería recargable y control.',
        'price' => 120.00,
        'stock' => 3,
        'condition' => 'Nuevo',
        'has_shipping' => false,
        'main_image' => '/storage/products/rc-car.jpg',
        'status' => 'active',
    ]);

    $this->actingAs($user);

    $thumb1 = UploadedFile::fake()->image('thumb1.jpg');
    $thumb2 = UploadedFile::fake()->image('thumb2.jpg');

    Livewire::test(ProductForm::class, ['product' => $product])
        ->set('galleryPhoto1', $thumb1)
        ->set('galleryPhoto2', $thumb2)
        ->set('has_shipping', true)
        ->call('save')
        ->assertHasNoErrors();

    $product->refresh();
    expect($product->has_shipping)->toBeTrue();
    $this->assertDatabaseHas('product_images', [
        'product_id' => $product->id,
        'sort_order' => 1,
    ]);
    $this->assertDatabaseHas('product_images', [
        'product_id' => $product->id,
        'sort_order' => 2,
    ]);
});

test('fluxStyles does not appear in rendered layout html', function () {
    $response = $this->get('/');
    $response->assertDontSee('@fluxStyles');

    $authResponse = $this->get('/login');
    $authResponse->assertDontSee('@fluxStyles');
});
