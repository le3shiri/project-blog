<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $tech = Category::create(['name' => 'Technology', 'slug' => 'technology']);
        $life = Category::create(['name' => 'Lifestyle', 'slug' => 'lifestyle']);
        $design = Category::create(['name' => 'Design', 'slug' => 'design']);

        Post::create([
            'title' => 'The Future of AI',
            'slug' => 'the-future-of-ai',
            'excerpt' => 'Artificial Intelligence is changing the world rapidly.',
            'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
            'category_id' => $tech->id,
            'published_at' => now(),
            'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80'
        ]);

        Post::create([
            'title' => 'Minimalist Design Trends',
            'slug' => 'minimalist-design-trends',
            'excerpt' => 'Less is more in modern web design.',
            'content' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'category_id' => $design->id,
            'published_at' => now()->subDays(2),
            'image' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80'
        ]);

        Post::create([
            'title' => 'Healthy Living Tips',
            'slug' => 'healthy-living-tips',
            'excerpt' => 'Simple habits for a better life.',
            'content' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.',
            'category_id' => $life->id,
            'published_at' => now()->subDays(5),
            'image' => 'https://images.unsplash.com/photo-1511632765486-a01980968a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80'
        ]);
        
        // Add more dummy posts
        for ($i = 1; $i <= 10; $i++) {
             Post::create([
                'title' => 'Random Post ' . $i,
                'slug' => 'random-post-' . $i,
                'excerpt' => 'This is a random post excerpt number ' . $i,
                'content' => 'Content for random post ' . $i . '. Consectetur adipiscing elit.',
                'category_id' => $tech->id,
                'published_at' => now()->subDays($i),
                'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80'
            ]);
        }
    }
}
