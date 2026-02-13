<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name_ar' => 'محمد العبدالله',
                'role_ar' => 'مريض سابق',
                'quote_ar' => '"تجربة رائعة من اللحظة التي دخلت فيها المستشفى. طاقم التمريض ودود للغاية والدكتور أحمد كان محترفاً جداً."',
                'sort_order' => 1,
            ],
            [
                'name_ar' => 'سارة خالد',
                'role_ar' => 'مراجعة',
                'quote_ar' => '"مستشفى نظيف جداً ومجهز بأحدث التقنيات. شعرت بالأمان والراحة طوال فترة إقامتي."',
                'sort_order' => 2,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::create($item);
        }
    }
}
