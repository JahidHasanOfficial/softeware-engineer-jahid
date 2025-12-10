<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            $skills = [
                ['name' => 'Laravel', 'category' => 'Backend', 'level' => 'Expert', 'percent' => 95],
                ['name' => 'PHP', 'category' => 'Backend', 'level' => 'Expert', 'percent' => 90],
                ['name' => 'JavaScript', 'category' => 'Frontend', 'level' => 'Advanced', 'percent' => 85],
                ['name' => 'React', 'category' => 'Frontend', 'level' => 'Advanced', 'percent' => 80],
                ['name' => 'MySQL', 'category' => 'Database', 'level' => 'Advanced', 'percent' => 85],
            ];

            foreach ($skills as $skill) {
                Skill::create(array_merge($skill, ['user_id' => $user->id]));
            }
        }
    }
}

