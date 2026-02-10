<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['title_ar' => 'القلب والأوعية الدموية', 'description_ar' => 'رعاية متكاملة لصحة القلب باستخدام أحدث أجهزة القسطرة والتشخيص.', 'icon' => 'heart-pulse', 'sort_order' => 1],
            ['title_ar' => 'جراحة العظام', 'description_ar' => 'علاج الكسور والمفاصل والعمود الفقري بأيدي أمهر الجراحين.', 'icon' => 'person-walking', 'sort_order' => 2],
            ['title_ar' => 'طب الأطفال', 'description_ar' => 'بيئة آمنة وودودة لأطفالكم مع رعاية متخصصة لحديثي الولادة.', 'icon' => 'heart', 'sort_order' => 3],
            ['title_ar' => 'طب الأعصاب', 'description_ar' => 'تشخيص وعلاج دقيق لاضطرابات الجهاز العصبي بأحدث الأجهزة.', 'icon' => 'activity', 'sort_order' => 4],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }
    }
}
