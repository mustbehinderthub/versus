<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Cutest Dogs', 'icon' => 'dog', 'description' => 'Show off your adorable pups'],
            ['name' => 'Best Vacation Pics', 'icon' => 'palmtree', 'description' => 'Your most stunning travel photos'],
            ['name' => 'Hottest Selfies', 'icon' => 'flame', 'description' => 'Your best selfie game'],
            ['name' => 'Funniest Memes', 'icon' => 'laugh', 'description' => 'The memes that make everyone LOL'],
            ['name' => 'Best Food Photography', 'icon' => 'utensils', 'description' => 'Food that looks too good to eat'],
            ['name' => 'Coolest Pets', 'icon' => 'paw', 'description' => 'All pets welcome - the cooler the better'],
            ['name' => 'Most Epic Adventures', 'icon' => 'mountain', 'description' => 'Your wildest adventure moments'],
            ['name' => 'Best Sunset/Nature Shots', 'icon' => 'sun', 'description' => 'Capture nature at its finest'],
            ['name' => 'Most Aesthetic Workspace', 'icon' => 'laptop', 'description' => 'Show off your dream setup'],
            ['name' => 'Wildest Party Pics', 'icon' => 'party', 'description' => 'The party never stops'],
            ['name' => 'Best Couple Pics', 'icon' => 'heart', 'description' => 'Couple goals on display'],
            ['name' => 'Most Creative Outfits', 'icon' => 'shirt', 'description' => 'Fashion-forward fits only'],
        ];

        foreach ($categories as $index => $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'sort_order' => $index,
                    'is_active' => true,
                ]
            );
        }
    }
}
