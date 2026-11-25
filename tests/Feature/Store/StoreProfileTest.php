<?php

use App\Livewire\Store\MyStore;
use App\Models\User;
use Livewire\Livewire;

test('user can update store profile details in Mi Tienda', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(MyStore::class)
        ->set('name', 'Tienda Juguetes Felices')
        ->set('description', 'Nos especializamos en juguetes de madera y didácticos para todas las edades.')
        ->set('contact_phone', '+51999888777')
        ->set('city', 'Lima')
        ->set('district', 'San Isidro')
        ->call('saveStore')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('stores', [
        'user_id' => $user->id,
        'name' => 'Tienda Juguetes Felices',
        'district' => 'San Isidro',
    ]);
});

test('public store profile can be visited', function () {
    $user = User::factory()->create();
    $store = $user->getOrCreateStore();
    $store->update(['name' => 'Juguetería Mágica']);

    $response = $this->get(route('stores.show', $store->slug));
    $response->assertOk();
    $response->assertSee('Juguetería Mágica');
});
