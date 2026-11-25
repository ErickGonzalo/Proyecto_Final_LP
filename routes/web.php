<?php

use App\Livewire\Marketplace\Cart;
use App\Livewire\Marketplace\Home;
use App\Livewire\Marketplace\Messages;
use App\Livewire\Marketplace\ProductDetail;
use App\Livewire\Marketplace\StoreProfile;
use App\Livewire\Store\MyStore;
use App\Livewire\Store\ProductForm;
use Illuminate\Support\Facades\Route;

// Marketplace Público
Route::get('/', Home::class)->name('home');
Route::get('/productos/{product:slug}', ProductDetail::class)->name('products.show');
Route::get('/tienda/{store:slug}', StoreProfile::class)->name('stores.show');
Route::get('/carrito', Cart::class)->name('cart');

// Rutas de Usuario Autenticado
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', Home::class)->name('dashboard');

    // Gestión de Tienda y Venta de Juguetes
    Route::get('/mi-tienda', MyStore::class)->name('store.manage');
    Route::get('/vender', ProductForm::class)->name('products.create');
    Route::get('/productos/{product}/editar', ProductForm::class)->name('products.edit');

    // Mensajería y Coordinación Directa
    Route::get('/mensajes', Messages::class)->name('messages.index');
    Route::get('/mensajes/{conversation}', Messages::class)->name('messages.show');
});

require __DIR__.'/settings.php';
