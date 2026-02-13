<?php

namespace Database\Seeders;

use App\Models\NewsletterSubscriber;
use Illuminate\Database\Seeder;

class NewsletterSubscriberSeeder extends Seeder
{
    public function run(): void
    {
        $emails = [
            'subscriber1@example.com',
            'subscriber2@example.com',
            'health@example.com',
        ];

        foreach ($emails as $email) {
            NewsletterSubscriber::firstOrCreate(
                ['email' => $email]
            );
        }
    }
}
