<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
            SiteSettingSeeder::class,
            TagSeeder::class,
            SkillSeeder::class,
            ExperienceSeeder::class,
            EducationSeeder::class,
            CertificationSeeder::class,
            SocialLinkSeeder::class,
            ServiceSeeder::class,
            TestimonialSeeder::class,
            ClientSeeder::class,
            ProjectSeeder::class,
            PostSeeder::class,
            SeoMetaSeeder::class,
        ]);
    }
}
