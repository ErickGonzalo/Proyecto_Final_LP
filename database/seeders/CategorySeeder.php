<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Juegos de Mesa y Rompecabezas',
                'icon' => 'puzzle-piece',
                'description' => 'Juegos de mesa, cartas, rol y rompecabezas para toda la familia.',
                'children' => [
                    'Juegos de estrategia y rol',
                    'Juegos familiares y de cartas',
                    'Rompecabezas (100 a 3000+ piezas)',
                    'Juegos educativos y de memoria',
                ],
            ],
            [
                'name' => 'Juguetes de Construcción',
                'icon' => 'cube',
                'description' => 'Bloques, sets magnéticos y maquetas para construir.',
                'children' => [
                    'Bloques y ladrillos plásticos (tipo LEGO/Mega Bloks)',
                    'Sets magnéticos',
                    'Maquetas y modelismo para armar',
                ],
            ],
            [
                'name' => 'Vehículos, Pistas y Radiocontrol',
                'icon' => 'truck',
                'description' => 'Autos, drones, helicópteros R/C y pistas de carreras.',
                'children' => [
                    'Autos a escala y coleccionables (Hot Wheels, Matchbox)',
                    'Vehículos a radiocontrol (R/C)',
                    'Pistas de carreras y trenes',
                ],
            ],
            [
                'name' => 'Figuras de Acción y Coleccionables',
                'icon' => 'sparkles',
                'description' => 'Superhéroes, anime, series, cine y estatuillas coleccionables.',
                'children' => [
                    'Animes y Manga',
                    'Cómics y Superhéroes (Marvel, DC)',
                    'Saga Cine y Series (Star Wars, Transformers)',
                    'Estatuillas y réplicas a escala',
                ],
            ],
            [
                'name' => 'Muñecas y Peluches',
                'icon' => 'heart',
                'description' => 'Muñecas articuladas, peluches interactivos y casitas.',
                'children' => [
                    'Muñecas articuladas y de moda',
                    'Peluches interactivos y de felpa',
                    'Casitas, accesorios y vestimenta',
                ],
            ],
            [
                'name' => 'Primera Infancia y Bebés',
                'icon' => 'face-smile',
                'description' => 'Estimulación temprana, sonajeros, gimnasios y caminadores.',
                'children' => [
                    'Juguetes estimulantes y sensoriales',
                    'Gimnasios y sonajeros',
                    'Montables y caminadores',
                ],
            ],
            [
                'name' => 'Aire Libre y Deportes',
                'icon' => 'sun',
                'description' => 'Lanzadores, juguetes de playa/jardín, scooters y rodados.',
                'children' => [
                    'Lanzadores (blasters de dardos/agua)',
                    'Camiones, palas y juguetes de jardín/playa',
                    'Patinetes, cascos y accesorios',
                ],
            ],
        ];

        foreach ($categories as $index => $catData) {
            $parent = Category::create([
                'name' => $catData['name'],
                'slug' => Str::slug($catData['name']),
                'icon' => $catData['icon'],
                'description' => $catData['description'],
                'sort_order' => $index + 1,
            ]);

            foreach ($catData['children'] as $childIndex => $childName) {
                Category::create([
                    'parent_id' => $parent->id,
                    'name' => $childName,
                    'slug' => Str::slug($childName),
                    'sort_order' => $childIndex + 1,
                ]);
            }
        }
    }
}
