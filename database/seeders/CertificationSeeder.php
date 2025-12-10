<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\User;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            Certification::create([
                'user_id' => $user->id,
                'title' => 'Laravel Certified Developer',
                'issuer' => 'Laravel',
                'issue_date' => '2023-01-15',
                'expire_date' => null,
                'credential_url' => 'https://example.com/certificate',
                'verification_status' => 'verified',
            ]);

            Certification::create([
                'user_id' => $user->id,
                'title' => 'AWS Certified Solutions Architect',
                'issuer' => 'Amazon Web Services',
                'issue_date' => '2022-06-01',
                'expire_date' => '2025-06-01',
                'verification_status' => 'verified',
            ]);
        }
    }
}

