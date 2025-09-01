<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run()
    {
        $admin = User::where('email', 'admin@example.com')->first();

        $posts = [
            [
                'title' => '5 Tips for Choosing the Perfect Sofa',
                'excerpt' => 'Discover how to select a sofa that complements your style and space.',
                'content' => 'Choosing the perfect sofa involves considering style, size, material, and comfort. Start with measuring your space, then select a design that matches your aesthetic...',
                'image' => 'images/sofa_tips.jpg',
                'user_id' => $admin->id,
                'published_at' => now(),
            ],
            [
                'title' => 'Why Oak Furniture Never Goes Out of Style',
                'excerpt' => 'Explore the timeless appeal of oak furniture for your home.',
                'content' => 'Oak furniture is durable, versatile, and always in vogue. Its natural grain and warm tones make it a favorite for any room...',
                'image' => 'images/oak_furniture.jpg',
                'user_id' => $admin->id,
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Creating a Cozy Bedroom Retreat',
                'excerpt' => 'Tips for transforming your bedroom into a relaxing haven.',
                'content' => 'A cozy bedroom starts with soft lighting, comfortable bedding, and personal touches. Consider a neutral palette with pops of color...',
                'image' => 'images/cozy_bedroom.jpg',
                'user_id' => $admin->id,
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($posts as $post) {
            Blog::create($post);
        }
    }
}