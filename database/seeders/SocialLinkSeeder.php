<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            $socialLinks = [
                ['platform' => 'GitHub', 'url' => 'https://github.com/username', 'sort_order' => 1],
                ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/in/username', 'sort_order' => 2],
                ['platform' => 'Twitter', 'url' => 'https://twitter.com/username', 'sort_order' => 3],
                ['platform' => 'Facebook', 'url' => 'https://facebook.com/username', 'sort_order' => 4],
            ];

            foreach ($socialLinks as $link) {
                SocialLink::create(array_merge($link, ['user_id' => $user->id]));
            }
        }
    }
}

