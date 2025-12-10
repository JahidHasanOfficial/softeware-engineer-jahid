<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'description' => 'Administrator with full access'],
            ['name' => 'editor', 'description' => 'Editor with content management access'],
            ['name' => 'visitor', 'description' => 'Regular visitor'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}

