<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\Store;
use App\Models\StoreImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MarketplaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Test Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@toybox.com'],
            [
                'name' => 'Administrador ToyBox',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $sellerUser = User::firstOrCreate(
            ['email' => 'shan@toybox.com'],
            [
                'name' => 'Importaciones Shan',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $buyerUser = User::firstOrCreate(
            ['email' => 'comprador@toybox.com'],
            [
                'name' => 'Carlos Mendoza',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Create Stores
        $shanStore = Store::firstOrCreate(
            ['user_id' => $sellerUser->id],
            [
                'name' => 'Importaciones Shan',
                'slug' => 'importaciones-shan',
                'description' => 'Somos una empresa comercializadora especializada en la importación directa y distribución de juguetes, artículos didácticos y productos de entretenimiento para todas las edades. Fundada con el objetivo de acercar las últimas tendencias del mercado internacional a las familias y emprendedores locales, nos destacamos por ofrecer un catálogo variado, precios competitivos y atención personalizada.',
                'ruc' => '20601234567',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Cercado de Lima',
                'city' => 'Lima',
                'address' => 'Jr. Andahuaylas 845, Galería Mina de Oro, Tienda 104',
                'avatar_path' => '/images/stores/shan-avatar.png',
                'banner_path' => '/images/stores/shan-banner.jpg',
                'rating' => 4.80,
                'reviews_count' => 500,
                'is_active' => true,
            ]
        );

        $buyerStore = Store::firstOrCreate(
            ['user_id' => $buyerUser->id],
            [
                'name' => 'Juguetes de Carlos',
                'slug' => 'juguetes-de-carlos',
                'description' => 'Coleccionista particular vendiendo juguetes y figuras en excelente estado y nuevos.',
                'contact_email' => 'carlos@toybox.com',
                'contact_phone' => '+51912345678',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Miraflores',
                'city' => 'Lima',
                'address' => 'Av. Larco 456',
                'rating' => 4.90,
                'reviews_count' => 42,
                'is_active' => true,
            ]
        );

        // Store gallery images for Shan
        for ($i = 1; $i <= 4; $i++) {
            StoreImage::create([
                'store_id' => $shanStore->id,
                'image_path' => "https://picsum.photos/seed/store{$i}/600/400",
                'sort_order' => $i,
            ]);
        }

        // 3. Find categories
        $autosCat = Category::where('name', 'Autos a escala y coleccionables (Hot Wheels, Matchbox)')->first()
            ?? Category::where('name', 'Vehículos, Pistas y Radiocontrol')->first()
            ?? Category::first();

        $rcCat = Category::where('name', 'Vehículos a radiocontrol (R/C)')->first()
            ?? Category::where('name', 'Vehículos, Pistas y Radiocontrol')->first()
            ?? Category::first();

        $trenesCat = Category::where('name', 'Pistas de carreras y trenes')->first()
            ?? Category::where('name', 'Vehículos, Pistas y Radiocontrol')->first()
            ?? Category::first();

        $dollsCat = Category::where('name', 'Muñecas articuladas y de moda')->first()
            ?? Category::where('name', 'Muñecas y Peluches')->first()
            ?? Category::first();

        $boardGamesCat = Category::where('name', 'Juegos familiares y de cartas')->first()
            ?? Category::where('name', 'Juegos de Mesa y Rompecabezas')->first()
            ?? Category::first();

        $legoCat = Category::where('name', 'Bloques y ladrillos plásticos (tipo LEGO/Mega Bloks)')->first()
            ?? Category::where('name', 'Juguetes de Construcción')->first()
            ?? Category::first();

        // 4. Create Products Matching Figma Design
        $productsData = [
            [
                'store_id' => $shanStore->id,
                'category_id' => $autosCat->id,
                'name' => 'Auto amarillo',
                'slug' => 'auto-amarillo',
                'description' => 'Auto deportivo coleccionable color amarillo brillante a escala 1:24. Fabricado en metal fundido Die-Cast con puertas que se abren, detalles interiores de alta precisión y llantas de goma.',
                'price' => 49.90,
                'stock' => 4,
                'condition' => 'Nuevo',
                'has_shipping' => true,
                'main_image' => 'https://images.unsplash.com/photo-1594787318286-3d835c1d207f?auto=format&fit=crop&w=600&q=80',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Miraflores',
                'city' => 'Lima',
                'address' => 'Av. José Pardo 350',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
            ],
            [
                'store_id' => $shanStore->id,
                'category_id' => $dollsCat->id,
                'name' => 'Barbie',
                'slug' => 'barbie',
                'description' => 'Muñeca Barbie original con accesorios de moda, peines, bolsito, calzado intercambiable y cabello largo estilizable. Ideal para incentivar el juego creativo y la narración de historias.',
                'price' => 55.90,
                'stock' => 6,
                'condition' => 'Nuevo',
                'has_shipping' => true,
                'main_image' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?auto=format&fit=crop&w=600&q=80',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'San Isidro',
                'city' => 'Lima',
                'address' => 'Calle Las Begonias 441',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
            ],
            [
                'store_id' => $shanStore->id,
                'category_id' => $rcCat->id,
                'name' => 'Helicóptero a control remoto',
                'slug' => 'helicoptero-a-control-remoto',
                'description' => "MINI HELICÓPTERO RC CON CONTROL REMOTO: A Inducción, movimiento arriba y abajo con sensor de altitud. Colores: Azul, Rojo o amarillo Material: Material + Plástico resistente a caídas.\nTiempo de vuelo: 8 - 10 minutos.\nDistancia del control remoto: 10 - 15 metros.\nTiempo de carga de batería: 30 minutos.\nAltura de vuelo: 20 metros.\nPosee luces para visión en vuelos nocturnos. ENVIOS A TODO EL PERU PRECIOS POR MAYOR Y MENOR ¡¡¡Un buen regalo para sus hijos y amigos!!!!",
                'price' => 79.90,
                'stock' => 2,
                'condition' => 'Nuevo',
                'has_shipping' => false, // No shipping (recojo directo)
                'main_image' => 'https://images.unsplash.com/photo-1508614589041-895b88991e3e?auto=format&fit=crop&w=600&q=80',
                'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Cercado de Lima',
                'city' => 'Lima',
                'address' => 'Jr. Andahuaylas 845, Tienda 104',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
            ],
            [
                'store_id' => $shanStore->id,
                'category_id' => $trenesCat->id,
                'name' => 'Tren generico',
                'slug' => 'tren-generico',
                'description' => 'Tren expreso clásico a pilas con locomotora iluminada, vagón de carbón y circuito ovalado de rieles ensamblables. Emite sonidos reales de tren en movimiento.',
                'price' => 9.90,
                'stock' => 15,
                'condition' => 'Nuevo',
                'has_shipping' => true,
                'main_image' => 'https://images.unsplash.com/photo-1515263487990-61b07816b324?auto=format&fit=crop&w=600&q=80',
                'department' => 'Arequipa',
                'province' => 'Arequipa',
                'district' => 'Cercado',
                'city' => 'Arequipa',
                'address' => 'Calle Mercaderes 210',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
            ],
            [
                'store_id' => $shanStore->id,
                'category_id' => $boardGamesCat->id,
                'name' => 'Monopoly',
                'slug' => 'monopoly',
                'description' => 'Juego de mesa clásico de finanzas y bienes raíces Hasbro Gaming Monopoly. Incluye tablero clásico, peones metálicos, tarjetas de Suerte y Caja de Comunidad, y billetes Monopoly.',
                'price' => 29.90,
                'stock' => 10,
                'condition' => 'Nuevo',
                'has_shipping' => true,
                'main_image' => 'https://images.unsplash.com/photo-1610890716171-6b1bb98ffd09?auto=format&fit=crop&w=600&q=80',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Surco',
                'city' => 'Lima',
                'address' => 'Av. El Polo 670',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
            ],
            [
                'store_id' => $buyerStore->id,
                'category_id' => $rcCat->id,
                'name' => 'Mando Midnight Black Playstation',
                'slug' => 'mando-midnight-black-playstation',
                'description' => 'Control inalámbrico DualSense Midnight Black para PS5 y PC. Con retroalimentación háptica, gatillos adaptativos y micrófono integrado. En caja sellada.',
                'price' => 299.00,
                'stock' => 2,
                'condition' => 'Nuevo',
                'has_shipping' => true,
                'main_image' => 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?auto=format&fit=crop&w=600&q=80',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'San Borja',
                'city' => 'Lima',
                'address' => 'Av. Javier Prado Este 2465',
                'contact_email' => 'carlos@toybox.com',
                'contact_phone' => '+51912345678',
            ],
            [
                'store_id' => $shanStore->id,
                'category_id' => $rcCat->id,
                'name' => 'Drone DJI Avata con cámara',
                'slug' => 'drone-dji-avata-con-camara',
                'description' => 'Drone de vuelo inmersivo FPV DJI Avata con protectores de hélice integrados, estabilización RockSteady 2.0 y grabación de video en ultra alta definición 4K a 60fps.',
                'price' => 1299.00,
                'stock' => 3,
                'condition' => 'Como nuevo',
                'has_shipping' => true,
                'main_image' => 'https://images.unsplash.com/photo-1527977966376-1c8408f9f108?auto=format&fit=crop&w=600&q=80',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Miraflores',
                'city' => 'Lima',
                'address' => 'Malecón Balta 780',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
            ],
            [
                'store_id' => $shanStore->id,
                'category_id' => $autosCat->id,
                'name' => 'Hot Wheels Colección 2025',
                'slug' => 'hot-wheels-coleccion-2025',
                'description' => 'Blister nuevo sellado edición coleccionista 2025 de Mattel Hot Wheels. Ferrari, Porsche y Muscle Cars disponibles.',
                'price' => 15.00,
                'stock' => 25,
                'condition' => 'Nuevo',
                'has_shipping' => true,
                'main_image' => 'https://images.unsplash.com/photo-1581235720704-06d3acfcb36f?auto=format&fit=crop&w=600&q=80',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Cercado de Lima',
                'city' => 'Lima',
                'address' => 'Jr. Andahuaylas 845',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
            ],
            [
                'store_id' => $buyerStore->id,
                'category_id' => $rcCat->id,
                'name' => 'Avión caza acrobático R/C',
                'slug' => 'avion-caza-acrobatico-rc',
                'description' => 'Avión de combate F-22 a control remoto fabricado en espuma EPP ultra resistente e indeformable. Giroscopio de 6 ejes de autoestabilización.',
                'price' => 120.00,
                'stock' => 5,
                'condition' => 'Nuevo',
                'has_shipping' => false,
                'main_image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=600&q=80',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'San Miguel',
                'city' => 'Lima',
                'address' => 'Av. La Marina 2000',
                'contact_email' => 'carlos@toybox.com',
                'contact_phone' => '+51912345678',
            ],
            [
                'store_id' => $shanStore->id,
                'category_id' => $legoCat->id,
                'name' => 'Lego Star Wars Nave X-Wing',
                'slug' => 'lego-star-wars-nave-x-wing',
                'description' => 'Set de construcción de la emblemática nave Luke Skywalker X-Wing Fighter con minifiguras de Luke, Princesa Leia y R2-D2. 474 piezas de diversión.',
                'price' => 189.00,
                'stock' => 4,
                'condition' => 'Nuevo',
                'has_shipping' => true,
                'main_image' => 'https://images.unsplash.com/photo-1585366119957-e9730b6d0f60?auto=format&fit=crop&w=600&q=80',
                'department' => 'Lima',
                'province' => 'Lima',
                'district' => 'Miraflores',
                'city' => 'Lima',
                'address' => 'Av. Larco 880',
                'contact_email' => 'ventas@importacionesshan.pe',
                'contact_phone' => '+51987654321',
            ],
        ];

        foreach ($productsData as $pData) {
            $product = Product::create($pData);

            // Create 4 gallery thumbnails for each product (as shown in Figma)
            for ($k = 1; $k <= 4; $k++) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $pData['main_image'],
                    'sort_order' => $k,
                ]);
            }

            // Create sample review
            Review::create([
                'product_id' => $product->id,
                'store_id' => $product->store_id,
                'user_id' => $buyerUser->id,
                'rating' => 5,
                'comment' => 'Excelente producto, exactamente como se describe. La coordinación con el vendedor fue muy rápida.',
            ]);
        }

        // 5. Seed Cart Items for the Buyer (Matching Figma screen Captura de pantalla 2026-11-22 031812.png)
        $helicopter = Product::where('slug', 'helicoptero-a-control-remoto')->first();
        $controller = Product::where('slug', 'mando-midnight-black-playstation')->first();
        $monopoly = Product::where('slug', 'monopoly')->first();

        if ($helicopter) {
            CartItem::firstOrCreate([
                'user_id' => $buyerUser->id,
                'product_id' => $helicopter->id,
            ], ['quantity' => 1]);
        }

        if ($controller) {
            CartItem::firstOrCreate([
                'user_id' => $buyerUser->id,
                'product_id' => $controller->id,
            ], ['quantity' => 1]);
        }

        if ($monopoly) {
            CartItem::firstOrCreate([
                'user_id' => $buyerUser->id,
                'product_id' => $monopoly->id,
            ], ['quantity' => 2]);
        }

        // 6. Seed Conversation and Message
        if ($helicopter) {
            $conv = Conversation::create([
                'product_id' => $helicopter->id,
                'buyer_id' => $buyerUser->id,
                'seller_id' => $sellerUser->id,
            ]);

            Message::create([
                'conversation_id' => $conv->id,
                'sender_id' => $buyerUser->id,
                'message' => '¡Hola! Me interesa el helicóptero a control remoto. ¿En qué horario puedo pasar a recogerlo por Jr. Andahuaylas?',
                'is_read' => true,
            ]);

            Message::create([
                'conversation_id' => $conv->id,
                'sender_id' => $sellerUser->id,
                'message' => '¡Hola Carlos! Atendemos de lunes a sábado de 10:00 am a 7:00 pm. Avísanos unos 30 minutos antes de venir para tenerlo probado y empacado.',
                'is_read' => false,
            ]);
        }
    }
}
