<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['slug' => 'pants'],
            ['name' => 'Pants']
        );

        $price = 4500;

        $colors = [
            'black' => ['Kuro', 'new'],
            'white' => ['Shiro', 'new'],
            'red' => ['Akane', 'new'],
            'purple' => ['Yoru', 'new'],
        ];

        foreach ($colors as $key => [$label, $rarity]) {
            $image = "images/pants-{$key}.jpg";

            $category->products()->updateOrCreate(
                ['slug' => "abandoned-dojang-pants-{$key}"],
                [
                    'name' => "Abandoned Dojang Pants, {$label}",
                    'description' => 'Dobok-inspired wide pants with a satin and matte fabric stripe and silver spiderweb embroidery.',
                    'price' => $price,
                    'rarity' => $rarity,
                    'image' => file_exists(public_path($image)) ? $image : null,
                ]
            );
        }
    }
}