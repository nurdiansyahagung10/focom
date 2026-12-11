<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the five core FreshMart fruit categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tropical Fruits',
                'slug' => 'tropical-fruits',
                'description' => 'Sun-ripened Indonesian tropical favorites including sweet mangoes, dragon fruit, papaya, and pineapple.',
                'image_path' => 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 1,
            ],
            [
                'name' => 'Citrus Fruits',
                'slug' => 'citrus-fruits',
                'description' => 'Juicy, vitamin-rich oranges, mandarins, lemons, limes, and sweet pomelo harvested fresh.',
                'image_path' => 'https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 2,
            ],
            [
                'name' => 'Berries',
                'slug' => 'berries',
                'description' => 'Hand-picked highland strawberries, crisp blueberries, raspberries, and antioxidant-packed blackberries.',
                'image_path' => 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 3,
            ],
            [
                'name' => 'Apples & Pears',
                'slug' => 'apples-and-pears',
                'description' => 'Crisp, aromatic apples and honey-sweet pears chilled for maximum crunch from orchard to kitchen.',
                'image_path' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 4,
            ],
            [
                'name' => 'Seasonal Fruits',
                'slug' => 'seasonal-fruits',
                'description' => 'Limited-harvest specialties picked at peak season including mangosteen, rambutan, melon, and grapes.',
                'image_path' => 'https://images.unsplash.com/photo-1537640538966-79f369143f8f?auto=format&fit=crop&w=800&q=80',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [...$category, 'is_active' => true],
            );
        }
    }
}
