<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\User;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            Education::create([
                'user_id' => $user->id,
                'school' => 'University of Technology',
                'degree' => 'Bachelor of Science',
                'field_of_study' => 'Computer Science',
                'start_date' => '2016-09-01',
                'end_date' => '2020-05-31',
                'grade' => '3.8 GPA',
                'description' => 'Focused on software engineering and web development.',
            ]);
        }
    }
}

