<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'خالد العمري', 'email' => 'khalid@example.com', 'message' => 'أرغب في الاستفسار عن مواعيد العيادة الخارجية.'],
            ['name' => 'نورة السعيد', 'email' => 'nora@example.com', 'message' => 'شكراً لكم على الخدمة المميزة، أود حجز موعد للفحص السنوي.'],
        ];

        foreach ($items as $item) {
            ContactMessage::create($item);
        }
    }
}
