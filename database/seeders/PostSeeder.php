<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([UserSeeder::class, CategorySeeder::class]);

        $author = User::where('email', 'author@example.com')->first();
        $editor = User::where('email', 'editor@example.com')->first();
        $admin = User::where('email', 'admin@example.com')->first();

        if (!$author) {
            $author = User::first();
        }

        $posts = [
            [
                'title' => 'Welcome to Our Blog',
                'slug' => 'welcome-to-our-blog',
                'excerpt' => 'A short introduction to our new blog platform.',
                'content' => 'This is our first blog post. We are excited to share knowledge about Laravel, SOLID principles, and software development best practices.',
                'status' => 'published',
                'published_at' => now(),
                'user_id' => $admin?->id ?? $author->id,
                'category' => 'General',
            ],
            [
                'title' => 'Understanding SOLID Principles in Laravel',
                'slug' => 'understanding-solid-principles-in-laravel',
                'excerpt' => 'How to apply SOLID principles when building Laravel applications.',
                'content' => 'SOLID is an acronym for five design principles: Single Responsibility, Open/Closed, Liskov Substitution, Interface Segregation, and Dependency Inversion. Laravel provides excellent support for implementing these principles through its service container, interfaces, and clean architecture.',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'user_id' => $author->id,
                'category' => 'SOLID Principles',
            ],
            [
                'title' => 'Laravel 10 New Features',
                'slug' => 'laravel-10-new-features',
                'excerpt' => 'Explore the latest features in Laravel 10.',
                'content' => 'Laravel 10 brings several improvements including native type declarations, a new skeleton, and performance enhancements. This post covers the key updates you need to know.',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'user_id' => $editor?->id ?? $author->id,
                'category' => 'Laravel',
            ],
            [
                'title' => 'Implementing Role-Based Access Control',
                'slug' => 'implementing-role-based-access-control',
                'excerpt' => 'A guide to building ACL with roles and permissions.',
                'content' => 'Access Control Lists (ACL) with roles and permissions are essential for secure applications. Learn how to implement a flexible ACL system using Laravel\'s Eloquent relationships.',
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'user_id' => $admin?->id ?? $author->id,
                'category' => 'Technology',
            ],
            [
                'title' => 'Draft: Upcoming Post',
                'slug' => 'draft-upcoming-post',
                'excerpt' => 'This post is still in draft.',
                'content' => 'Content coming soon...',
                'status' => 'draft',
                'published_at' => null,
                'user_id' => $author->id,
                'category' => 'General',
            ],
        ];

        foreach ($posts as $postData) {
            $categoryName = $postData['category'];
            unset($postData['category']);

            $category = Category::where('name', $categoryName)->first();

            Post::firstOrCreate(
                ['slug' => $postData['slug']],
                array_merge($postData, [
                    'category_id' => $category?->id,
                ])
            );
        }
    }
}
