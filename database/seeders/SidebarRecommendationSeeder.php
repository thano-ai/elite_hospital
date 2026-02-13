<?php

namespace Database\Seeders;

use App\Models\SidebarRecommendation;
use Illuminate\Database\Seeder;

class SidebarRecommendationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title_ar' => '5 عادات يومية تضر بصحة الكلى دون أن تشعر', 'category_ar' => 'طب الباطنة', 'sort_order' => 1],
            ['title_ar' => 'دليل الحامل في الأشهر الثلاثة الأولى', 'category_ar' => 'النساء والولادة', 'sort_order' => 2],
            ['title_ar' => 'أعراض نقص فيتامين د وطرق العلاج', 'category_ar' => 'التغذية', 'sort_order' => 3],
            ['title_ar' => 'متى يجب عليك زيارة طبيب العيون؟', 'category_ar' => 'العيون', 'sort_order' => 4],
        ];

        foreach ($items as $item) {
            SidebarRecommendation::create($item);
        }
    }
}
