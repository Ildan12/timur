<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Playstation 5',
            'price' => 99990,
            'image' => '/public/image/images.jpeg',
        ]);

        Product::create([
            'name' => 'MacBook',
            'price' => 149990,
            'image' => '/public/image/IMG_2153.jpeg'
        ]);

        Product::create([
            'name' => 'Наушники',
            'price' => 19990,
            'image' => '/public/image/image.jpeg'
        ]);
        Product::create([
            'name' => 'Iphone 14',
            'price' => 79990,
            'image' => '/public/image/iphone.jpg'
        ]);
        Product::create([
            'name' => 'Видеокарта RTX 4090',
            'price' => 94990,
            'image' => '/public/image/KART.jpeg'
        ]);
        Product::create([
            'name' => 'Оперативная память ddr5 МГц:6400',
            'price' => 159990,
            'image' => '/public/image/oper.jpg'
        ]);
    }
}