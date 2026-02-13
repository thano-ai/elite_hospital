<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name_ar' => 'السكري', 'slug' => 'diabetes', 'sort_order' => 1],
            ['name_ar' => 'ضغط الدم', 'slug' => 'blood-pressure', 'sort_order' => 2],
            ['name_ar' => 'الرجيم', 'slug' => 'diet', 'sort_order' => 3],
            ['name_ar' => 'صحة الطفل', 'slug' => 'child-health', 'sort_order' => 4],
            ['name_ar' => 'الصحة النفسية', 'slug' => 'mental-health', 'sort_order' => 5],
            ['name_ar' => 'كوفيد-19', 'slug' => 'covid19', 'sort_order' => 6],
            ['name_ar' => 'تجميل', 'slug' => 'cosmetic', 'sort_order' => 7],
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(
                ['slug' => $tag['slug']],
                $tag
            );
        }
    }
}
