<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $tags = Tag::all();

        if ($user) {
            $project1 = Project::create([
                'user_id' => $user->id,
                'title' => 'E-Commerce Platform',
                'slug' => Str::slug('E-Commerce Platform'),
                'short_description' => 'A full-featured e-commerce platform built with Laravel',
                'description' => 'Complete e-commerce solution with payment integration, inventory management, and admin dashboard.',
                'project_url' => 'https://example.com/project1',
                'repo_url' => 'https://github.com/username/project1',
                'status' => 'completed',
                'start_date' => '2023-01-01',
                'end_date' => '2023-06-30',
                'budget' => 15000.00,
                'is_published' => true,
            ]);

            $project2 = Project::create([
                'user_id' => $user->id,
                'title' => 'Portfolio Website',
                'slug' => Str::slug('Portfolio Website'),
                'short_description' => 'Modern portfolio website with blog functionality',
                'description' => 'Responsive portfolio website built with React and Laravel backend.',
                'project_url' => 'https://example.com/project2',
                'status' => 'completed',
                'start_date' => '2023-07-01',
                'end_date' => '2023-09-30',
                'budget' => 5000.00,
                'is_published' => true,
            ]);

            // Attach tags
            if ($tags->count() > 0) {
                $project1->tags()->attach($tags->take(3)->pluck('id'));
                $project2->tags()->attach($tags->take(2)->pluck('id'));
            }
        }
    }
}

