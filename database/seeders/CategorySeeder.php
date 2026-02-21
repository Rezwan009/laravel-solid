<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Tech news, tutorials, and guides'],
            ['name' => 'Laravel', 'slug' => 'laravel', 'description' => 'Laravel framework articles and tips'],
            ['name' => 'SOLID Principles', 'slug' => 'solid-principles', 'description' => 'Clean code and design patterns'],
            ['name' => 'General', 'slug' => 'general', 'description' => 'General blog posts'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
