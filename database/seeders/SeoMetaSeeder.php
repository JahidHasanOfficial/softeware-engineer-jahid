<?php

namespace Database\Seeders;

use App\Models\SeoMeta;
use Illuminate\Database\Seeder;

class SeoMetaSeeder extends Seeder
{
    public function run(): void
    {
        SeoMeta::create([
            'page' => 'home',
            'meta_title' => 'Portfolio Pro - Professional Portfolio Website',
            'meta_description' => 'Professional portfolio website showcasing projects, skills, and experience.',
            'meta_keywords' => 'portfolio, web development, software engineer, laravel, php',
        ]);

        SeoMeta::create([
            'page' => 'about',
            'meta_title' => 'About - Portfolio Pro',
            'meta_description' => 'Learn more about my background, skills, and experience.',
            'meta_keywords' => 'about, biography, experience, skills',
        ]);

        SeoMeta::create([
            'page' => 'projects',
            'meta_title' => 'Projects - Portfolio Pro',
            'meta_description' => 'Browse through my portfolio of completed projects.',
            'meta_keywords' => 'projects, portfolio, web development, applications',
        ]);
    }
}

