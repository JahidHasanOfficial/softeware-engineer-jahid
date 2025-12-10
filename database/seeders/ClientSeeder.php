<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            Client::create([
                'user_id' => $user->id,
                'company' => 'ABC Corporation',
                'contact_name' => 'Jane Smith',
                'email' => 'jane@abccorp.com',
                'phone' => '+1234567890',
                'address' => '123 Main St, New York, NY',
                'notes' => 'Long-term client, prefers email communication',
            ]);

            Client::create([
                'user_id' => $user->id,
                'company' => 'XYZ Tech Solutions',
                'contact_name' => 'Mike Johnson',
                'email' => 'mike@xyztech.com',
                'phone' => '+0987654321',
                'address' => '456 Tech Ave, San Francisco, CA',
            ]);
        }
    }
}

