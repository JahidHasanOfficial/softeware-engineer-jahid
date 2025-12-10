<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'manage_users', 'description' => 'Manage users'],
            ['name' => 'manage_posts', 'description' => 'Manage blog posts'],
            ['name' => 'manage_projects', 'description' => 'Manage projects'],
            ['name' => 'manage_settings', 'description' => 'Manage site settings'],
            ['name' => 'view_analytics', 'description' => 'View analytics'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}

