<?php

namespace App\Livewire\Store;

use App\Models\Product;
use App\Models\Store;
use App\Models\StoreImage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.marketplace')]
class MyStore extends Component
{
    use WithFileUploads;

    public Store $store;

    public string $name = '';

    public string $description = '';

    public string $contact_email = '';

    public string $contact_phone = '';

    public string $department = '';

    public string $province = '';

    public string $district = '';

    public string $city = '';

    public string $address = '';

    public $bannerPhoto;

    public $galleryPhoto1;

    public $galleryPhoto2;

    public $galleryPhoto3;

    public $galleryPhoto4;

    public function mount(): void
    {
        $user = Auth::user();
        $this->store = $user->getOrCreateStore();

        $this->name = $this->store->name;
        $this->description = $this->store->description ?? '';
        $this->contact_email = $this->store->contact_email ?? '';
        $this->contact_phone = $this->store->contact_phone ?? '';
        $this->department = $this->store->department ?? '';
        $this->province = $this->store->province ?? '';
        $this->district = $this->store->district ?? '';
        $this->city = $this->store->city ?? '';
        $this->address = $this->store->address ?? '';
    }

    public function saveStore(): void
    {
        $this->validate([
            'name' => 'required|min:3|max:100',
            'description' => 'nullable|max:2000',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|max:20',
            'department' => 'nullable|max:50',
            'province' => 'nullable|max:50',
            'district' => 'nullable|max:50',
            'city' => 'nullable|max:50',
            'address' => 'nullable|max:200',
            'bannerPhoto' => 'nullable|image|max:3072',
            'galleryPhoto1' => 'nullable|image|max:3072',
            'galleryPhoto2' => 'nullable|image|max:3072',
            'galleryPhoto3' => 'nullable|image|max:3072',
            'galleryPhoto4' => 'nullable|image|max:3072',
        ]);

        $this->store->update([
            'name' => $this->name,
            'description' => $this->description,
            'contact_email' => $this->contact_email,
            'contact_phone' => $this->contact_phone,
            'department' => $this->department,
            'province' => $this->province,
            'district' => $this->district,
            'city' => $this->city,
            'address' => $this->address,
        ]);

        if ($this->bannerPhoto) {
            $path = $this->bannerPhoto->store('stores', 'public');
            $this->store->update(['banner_path' => '/storage/'.$path]);
        }

        $galleryInputs = [
            1 => $this->galleryPhoto1,
            2 => $this->galleryPhoto2,
            3 => $this->galleryPhoto3,
            4 => $this->galleryPhoto4,
        ];

        foreach ($galleryInputs as $order => $photo) {
            if ($photo) {
                $path = $photo->store('stores', 'public');
                StoreImage::updateOrCreate(
                    ['store_id' => $this->store->id, 'sort_order' => $order],
                    ['image_path' => '/storage/'.$path]
                );
            }
        }

        session()->flash('success', '¡Datos de tu tienda actualizados exitosamente!');
    }

    public function deleteProduct(int $productId): void
    {
        $product = Product::where('store_id', $this->store->id)->where('id', $productId)->first();
        if ($product) {
            $product->delete();
            session()->flash('success', 'Producto eliminado de tu tienda.');
        }
    }

    public function render()
    {
        $products = Product::where('store_id', $this->store->id)
            ->with('category')
            ->latest()
            ->get();

        $galleryImages = StoreImage::where('store_id', $this->store->id)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('sort_order');

        return view('livewire.store.my-store', [
            'products' => $products,
            'galleryImages' => $galleryImages,
        ]);
    }
}
