<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            $services = [
                [
                    'title' => 'Web Development',
                    'description' => 'Custom web applications built with modern technologies',
                    'icon' => 'code',
                    'price' => 5000.00,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Mobile App Development',
                    'description' => 'Native and cross-platform mobile applications',
                    'icon' => 'mobile',
                    'price' => 8000.00,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'UI/UX Design',
                    'description' => 'Beautiful and intuitive user interface designs',
                    'icon' => 'design',
                    'price' => 3000.00,
                    'sort_order' => 3,
                ],
            ];

            foreach ($services as $service) {
                Service::create(array_merge($service, ['user_id' => $user->id]));
            }
        }
    }
}

