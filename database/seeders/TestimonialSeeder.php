<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            Testimonial::create([
                'user_id' => $user->id,
                'client_name' => 'Jane Smith',
                'position' => 'CEO',
                'company' => 'ABC Corporation',
                'message' => 'Excellent work! The project was delivered on time and exceeded our expectations.',
                'is_featured' => true,
            ]);

            Testimonial::create([
                'user_id' => $user->id,
                'client_name' => 'Mike Johnson',
                'position' => 'CTO',
                'company' => 'XYZ Tech',
                'message' => 'Professional service and great attention to detail. Highly recommended!',
                'is_featured' => true,
            ]);
        }
    }
}

