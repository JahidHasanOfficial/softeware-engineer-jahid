<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $tags = Tag::all();

        if ($user) {
            $post1 = Post::create([
                'user_id' => $user->id,
                'title' => 'Getting Started with Laravel',
                'slug' => Str::slug('Getting Started with Laravel'),
                'excerpt' => 'Learn the basics of Laravel framework and build your first application.',
                'content' => 'Laravel is a powerful PHP framework that makes web development easy and enjoyable...',
                'status' => 'published',
                'published_at' => now(),
                'views' => 150,
            ]);

            $post2 = Post::create([
                'user_id' => $user->id,
                'title' => 'Best Practices for React Development',
                'slug' => Str::slug('Best Practices for React Development'),
                'excerpt' => 'Essential tips and tricks for building scalable React applications.',
                'content' => 'React has become one of the most popular frontend frameworks...',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'views' => 89,
            ]);

            // Attach tags
            if ($tags->count() > 0) {
                $post1->tags()->attach($tags->whereIn('name', ['Laravel', 'PHP'])->pluck('id'));
                $post2->tags()->attach($tags->whereIn('name', ['React', 'JavaScript'])->pluck('id'));
            }
        }
    }
}

