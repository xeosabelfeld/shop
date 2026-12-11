<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $category = Category::firstOrCreate(
        ['slug' => 'pants'],
        ['name' => 'Штаны']
    );

    $items = [
        ['name' => 'Название штанов, чёрные', 'slug' => 'pants-black'],
        ['name' => 'Название штанов, белые', 'slug' => 'pants-white'],
    ];

    foreach ($items as $item) {
        $category->products()->updateOrCreate(
            ['slug' => $item['slug']],
            [
                'name' => $item['name'],
                'description' => 'Описание штанов.',
                'price' => 4500,
                'image' => null,
            ]
        );
    }
}
}
