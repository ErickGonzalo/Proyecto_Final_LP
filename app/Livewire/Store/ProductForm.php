<?php

namespace App\Livewire\Store;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.marketplace')]
class ProductForm extends Component
{
    use WithFileUploads;

    public ?Product $product = null;

    public bool $isEditing = false;

    // Form inputs
    public string $name = '';

    public string $description = '';

    public string $price = '';

    public int $stock = 1;

    public ?int $category_id = null;

    public string $condition = 'Nuevo';

    public bool $has_shipping = false;

    public string $department = '';

    public string $province = '';

    public string $district = '';

    public string $city = '';

    public string $address = '';

    public string $contact_email = '';

    public string $contact_phone = '';

    public ?string $video_url = null;

    // Uploads
    public $mainPhoto;

    public $galleryPhoto1;

    public $galleryPhoto2;

    public $galleryPhoto3;

    public $galleryPhoto4;

    public function mount(?Product $product = null): void
    {
        $user = Auth::user();
        $store = $user->getOrCreateStore();

        if ($product && $product->exists) {
            // Ensure authorization
            if ($product->store_id !== $store->id) {
                abort(403, 'No tienes permiso para editar este producto.');
            }

            $this->product = $product;
            $this->isEditing = true;
            $this->name = $product->name;
            $this->description = $product->description ?? '';
            $this->price = (string) $product->price;
            $this->stock = $product->stock;
            $this->category_id = $product->category_id;
            $this->condition = $product->condition;
            $this->has_shipping = $product->has_shipping;
            $this->department = $product->department ?? '';
            $this->province = $product->province ?? '';
            $this->district = $product->district ?? '';
            $this->city = $product->city ?? '';
            $this->address = $product->address ?? '';
            $this->contact_email = $product->contact_email ?? '';
            $this->contact_phone = $product->contact_phone ?? '';
            $this->video_url = $product->video_url;
        } else {
            $this->isEditing = false;
            // Pre-fill location & contact from store profile
            $this->department = $store->department ?? 'Lima';
            $this->province = $store->province ?? 'Lima';
            $this->district = $store->district ?? 'Miraflores';
            $this->city = $store->city ?? 'Lima';
            $this->address = $store->address ?? '';
            $this->contact_email = $store->contact_email ?? $user->email;
            $this->contact_phone = $store->contact_phone ?? '';
            $this->category_id = Category::whereNotNull('parent_id')->first()?->id ?? Category::first()?->id;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|min:3|max:150',
            'description' => 'required|min:10|max:3000',
            'price' => 'required|numeric|min:0.5',
            'stock' => 'required|integer|min:1|max:9999',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:Nuevo,Como nuevo,Usado',
            'has_shipping' => 'boolean',
            'mainPhoto' => $this->isEditing ? 'nullable|image|max:3072' : 'required|image|max:3072',
            'galleryPhoto1' => 'nullable|image|max:3072',
            'galleryPhoto2' => 'nullable|image|max:3072',
            'galleryPhoto3' => 'nullable|image|max:3072',
            'galleryPhoto4' => 'nullable|image|max:3072',
        ], [
            'name.required' => 'Ingresa el nombre del juguete.',
            'description.required' => 'Ingresa los detalles y características del juguete.',
            'price.required' => 'Ingresa un precio válido en Soles.',
            'stock.required' => 'Ingresa la cantidad disponible.',
            'category_id.required' => 'Selecciona una categoría.',
            'mainPhoto.required' => 'Debes subir la foto principal del juguete.',
        ]);

        $store = Auth::user()->getOrCreateStore();

        $mainImagePath = $this->product?->getRawOriginal('main_image') ?? 'https://images.unsplash.com/photo-1596461404969-9ae70f2830c1?auto=format&fit=crop&w=600&q=80';
        if ($this->mainPhoto) {
            $path = $this->mainPhoto->store('products', 'public');
            $mainImagePath = '/storage/'.$path;
        }

        $data = [
            'store_id' => $store->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'stock' => $this->stock,
            'condition' => $this->condition,
            'has_shipping' => (bool) $this->has_shipping,
            'main_image' => $mainImagePath,
            'video_url' => $this->video_url,
            'department' => $this->department,
            'province' => $this->province,
            'district' => $this->district,
            'city' => $this->city,
            'address' => $this->address,
            'contact_email' => $this->contact_email,
            'contact_phone' => $this->contact_phone,
            'status' => 'active',
        ];

        if ($this->isEditing && $this->product) {
            $this->product->update($data);
            $savedProduct = $this->product;
            session()->flash('success', '¡Publicación actualizada con éxito!');
        } else {
            $data['slug'] = Str::slug($this->name.'-'.Str::random(5));
            $savedProduct = Product::create($data);
            session()->flash('success', '¡Tu juguete ha sido publicado con éxito en ToyBox!');
        }

        // Save Gallery Thumbnails
        $gallery = [
            1 => $this->galleryPhoto1,
            2 => $this->galleryPhoto2,
            3 => $this->galleryPhoto3,
            4 => $this->galleryPhoto4,
        ];

        foreach ($gallery as $order => $photo) {
            if ($photo) {
                $path = $photo->store('products', 'public');
                ProductImage::updateOrCreate(
                    ['product_id' => $savedProduct->id, 'sort_order' => $order],
                    ['image_path' => '/storage/'.$path]
                );
            }
        }

        $this->redirectRoute('products.show', $savedProduct->slug);
    }

    public function render()
    {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        $existingGalleryImages = $this->product
            ? $this->product->images()->orderBy('sort_order')->get()->keyBy('sort_order')
            : collect();

        return view('livewire.store.product-form', [
            'categories' => $categories,
            'existingGalleryImages' => $existingGalleryImages,
        ]);
    }
}
