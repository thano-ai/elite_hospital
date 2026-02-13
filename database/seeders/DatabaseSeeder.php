<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DoctorSeeder::class,
            ServiceSeeder::class,
            SiteSettingSeeder::class,
            TestimonialSeeder::class,
            TagSeeder::class,
            SidebarRecommendationSeeder::class,
            AppointmentSeeder::class,
            ContactMessageSeeder::class,
            BlogPostSeeder::class,
            NewsletterSubscriberSeeder::class,
        ]);
    }
}
