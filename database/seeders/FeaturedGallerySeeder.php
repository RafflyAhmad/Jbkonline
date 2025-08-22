<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class FeaturedGallerySeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Fortuner',
                'description' => '', // Silakan edit deskripsi
                'price' => 0, // Silakan edit harga
                'foto' => 'image/Fortuner.jpg',
                'odo' => '', // Silakan edit odo
                'category_id' => null, // Silakan edit kategori
            ],
            [
                'name' => 'MTB',
                'description' => '',
                'price' => 0,
                'foto' => 'image/MTB.jpg',
                'odo' => '',
                'category_id' => null,
            ],
            [
                'name' => 'Vario',
                'description' => '',
                'price' => 0,
                'foto' => 'image/Vario.jpg',
                'odo' => '',
                'category_id' => null,
            ],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}
