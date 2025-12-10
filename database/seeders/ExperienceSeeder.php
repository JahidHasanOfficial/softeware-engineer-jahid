<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            Experience::create([
                'user_id' => $user->id,
                'title' => 'Senior Software Engineer',
                'company' => 'Tech Company Inc.',
                'location' => 'Remote',
                'start_date' => '2022-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Leading development of web applications using Laravel and React.',
            ]);

            Experience::create([
                'user_id' => $user->id,
                'title' => 'Software Developer',
                'company' => 'Startup XYZ',
                'location' => 'New York, NY',
                'start_date' => '2020-06-01',
                'end_date' => '2021-12-31',
                'is_current' => false,
                'description' => 'Developed and maintained multiple web applications.',
            ]);
        }
    }
}

