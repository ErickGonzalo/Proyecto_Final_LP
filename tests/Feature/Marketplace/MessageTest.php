<?php

use App\Livewire\Marketplace\Messages;
use App\Livewire\Marketplace\ProductDetail;
use App\Models\Category;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Livewire\Livewire;

test('buyer can send message to seller from product detail page', function () {
    $seller = User::factory()->create();
    $sellerStore = Store::create([
        'user_id' => $seller->id,
        'name' => 'Tienda Vendedora',
        'slug' => 'tienda-vendedora',
    ]);
    $cat = Category::create(['name' => 'Muñecas', 'slug' => 'munecas-msg']);
    $product = Product::create([
        'store_id' => $sellerStore->id,
        'category_id' => $cat->id,
        'name' => 'Muñeca Colección',
        'slug' => 'muneca-coleccion',
        'price' => 50.00,
        'stock' => 2,
        'main_image' => 'https://via.placeholder.com/300',
        'status' => 'active',
    ]);

    $buyer = User::factory()->create();
    $this->actingAs($buyer);

    Livewire::test(ProductDetail::class, ['product' => $product])
        ->set('contactMessage', 'Hola, ¿dónde podemos coordinar la entrega?')
        ->call('sendMessage')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('conversations', [
        'product_id' => $product->id,
        'buyer_id' => $buyer->id,
        'seller_id' => $seller->id,
    ]);

    $this->assertDatabaseHas('messages', [
        'sender_id' => $buyer->id,
        'message' => 'Hola, ¿dónde podemos coordinar la entrega?',
    ]);
});

test('buyer and seller can view and reply to conversation in messages inbox', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();

    $conv = Conversation::create([
        'buyer_id' => $buyer->id,
        'seller_id' => $seller->id,
    ]);

    Message::create([
        'conversation_id' => $conv->id,
        'sender_id' => $buyer->id,
        'message' => '¿Tiene stock disponible?',
    ]);

    $this->actingAs($seller);

    Livewire::test(Messages::class, ['conversation' => $conv->id])
        ->assertSee('¿Tiene stock disponible?')
        ->set('newMessage', '¡Sí, tenemos disponible para entrega hoy!')
        ->call('send')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('messages', [
        'conversation_id' => $conv->id,
        'sender_id' => $seller->id,
        'message' => '¡Sí, tenemos disponible para entrega hoy!',
    ]);
});
