<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Home
            ['key' => 'home_hero_badge', 'value' => 'رعاية معتمدة عالمياً', 'group' => 'home'],
            ['key' => 'home_hero_title', 'value' => 'رعاية طبية تفوق التوقعات', 'group' => 'home'],
            ['key' => 'home_hero_subtitle', 'value' => 'نجمع بين الخبرة الطبية المتقدمة والتقنيات الحديثة لضمان راحتكم وسلامتكم في بيئة فاخرة.', 'group' => 'home'],
            ['key' => 'home_stat_1_value', 'value' => '25+', 'group' => 'home'],
            ['key' => 'home_stat_1_label', 'value' => 'سنة خبرة', 'group' => 'home'],
            ['key' => 'home_stat_1_icon', 'value' => 'people', 'group' => 'home'],
            ['key' => 'home_stat_2_value', 'value' => '150+', 'group' => 'home'],
            ['key' => 'home_stat_2_label', 'value' => 'طبيب متخصص', 'group' => 'home'],
            ['key' => 'home_stat_2_icon', 'value' => 'heart-pulse', 'group' => 'home'],
            ['key' => 'home_stat_3_value', 'value' => '10k+', 'group' => 'home'],
            ['key' => 'home_stat_3_label', 'value' => 'مريض متعافي', 'group' => 'home'],
            ['key' => 'home_stat_3_icon', 'value' => 'emoji-smile', 'group' => 'home'],
            ['key' => 'home_stat_4_value', 'value' => '500', 'group' => 'home'],
            ['key' => 'home_stat_4_label', 'value' => 'غرفة مجهزة', 'group' => 'home'],
            ['key' => 'home_stat_4_icon', 'value' => 'door-open', 'group' => 'home'],
            ['key' => 'home_services_heading', 'value' => 'رعاية شاملة لمختلف التخصصات الطبية', 'group' => 'home'],
            ['key' => 'home_services_subtitle', 'value' => 'نقدم مجموعة شاملة من التخصصات الطبية بأحدث التقنيات لضمان أفضل النتائج لمرضانا.', 'group' => 'home'],
            ['key' => 'home_doctors_heading', 'value' => 'نخبة من الاستشاريين والخبراء', 'group' => 'home'],
            ['key' => 'home_testimonials_heading', 'value' => 'ماذا يقول مرضانا', 'group' => 'home'],
            // About
            ['key' => 'about_hero_title', 'value' => 'تاريخ عريق.. ومستقبل مشرق', 'group' => 'about'],
            ['key' => 'about_hero_subtitle', 'value' => 'منذ عام 1998، ونحن نضع صحة المريض في قلب اهتماماتنا، مقدمين رعاية صحية تضاهي المعايير العالمية في بيئة مريحة وفاخرة.', 'group' => 'about'],
            ['key' => 'about_hero_btn_primary', 'value' => 'تعرف على أطبائنا', 'group' => 'about'],
            ['key' => 'about_hero_btn_secondary', 'value' => 'جولة افتراضية', 'group' => 'about'],
            ['key' => 'about_stat_1_icon', 'value' => 'calendar3', 'group' => 'about'],
            ['key' => 'about_stat_1_label', 'value' => 'سنة من الخبرة', 'group' => 'about'],
            ['key' => 'about_stat_1_value', 'value' => '+25', 'group' => 'about'],
            ['key' => 'about_stat_2_icon', 'value' => 'heart-pulse', 'group' => 'about'],
            ['key' => 'about_stat_2_label', 'value' => 'طبيب استشاري', 'group' => 'about'],
            ['key' => 'about_stat_2_value', 'value' => '+150', 'group' => 'about'],
            ['key' => 'about_stat_3_icon', 'value' => 'check2-circle', 'group' => 'about'],
            ['key' => 'about_stat_3_label', 'value' => 'عملية ناجحة', 'group' => 'about'],
            ['key' => 'about_stat_3_value', 'value' => '+10k', 'group' => 'about'],
            ['key' => 'about_stat_4_icon', 'value' => 'emoji-smile', 'group' => 'about'],
            ['key' => 'about_stat_4_label', 'value' => 'مريض سعيد', 'group' => 'about'],
            ['key' => 'about_stat_4_value', 'value' => '+50k', 'group' => 'about'],
            ['key' => 'about_section_label', 'value' => 'من نحن', 'group' => 'about'],
            ['key' => 'about_section_title', 'value' => 'رؤيتنا ورسالتنا السامية', 'group' => 'about'],
            ['key' => 'about_section_intro', 'value' => 'نسعى لأن نكون الخيار الأول في الرعاية الصحية في المنطقة، من خلال الجمع بين أحدث التقنيات الطبية واللمسة الإنسانية الدافئة.', 'group' => 'about'],
            ['key' => 'about_vision_title', 'value' => 'الرؤية', 'group' => 'about'],
            ['key' => 'about_vision_text', 'value' => 'أن نكون المستشفى الرائد في الشرق الأوسط بتقديم رعاية صحية متكاملة ومستدامة تفوق توقعات المرضى وعائلاتهم.', 'group' => 'about'],
            ['key' => 'about_mission_title', 'value' => 'الرسالة', 'group' => 'about'],
            ['key' => 'about_mission_text', 'value' => 'تقديم رعاية طبية آمنة وعالية الجودة تركز على المريض أولاً، باستخدام أحدث التقنيات وبأيدي أمهر الكوادر الطبية العالمية.', 'group' => 'about'],
            ['key' => 'about_image_url', 'value' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB7PU0N-7-7H63YH4LShgXa_UbRJWLAksyExS6q0fI3clHw3vgCQiSaJ8niGZblGcknHsZyQtgQQKdQICBTjE_3NyPOCrPb-DGNisf88hFWs2F2pZ4oqibNv2Y5Qr5Udcas4LyKQiFbsYaL7pfv6a8tfKuqpTaiIlbEStUabI-tBTqQJYny7qgmgoP__f8hRZ58Z0JlsBnBUPgxwjrmnGLVPRHAWIEWochVo4JhWkeb_n1GNo4MVJGywWJr2DSsdL0Hx3aN65pltMU', 'group' => 'about'],
            // Contact
            ['key' => 'contact_address', 'value' => 'شارع الملك فهد، حي النخيل، الرياض، المملكة العربية السعودية', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+966 11 123 4567', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'info@elitehospital.sa', 'group' => 'contact'],
            // Blog
            ['key' => 'blog_hero_badge', 'value' => 'مدونة الصحة والحياة', 'group' => 'blog'],
            ['key' => 'blog_hero_title', 'value' => 'بوابة المعرفة الطبية الموثوقة', 'group' => 'blog'],
            ['key' => 'blog_hero_subtitle', 'value' => 'اكتشف أحدث المقالات الطبية، أخبار المستشفى، ونصائح الخبراء لصحة أفضل وحياة أكثر سعادة لك ولعائلتك.', 'group' => 'blog'],
            ['key' => 'blog_sidebar_title', 'value' => 'الأكثر قراءة هذا الأسبوع', 'group' => 'blog'],
            ['key' => 'blog_topics_title', 'value' => 'مواضيع تهمك', 'group' => 'blog'],
        ];

        foreach ($settings as $s) {
            SiteSetting::updateOrCreate(
                ['key' => $s['key']],
                ['value' => $s['value'], 'group' => $s['group']]
            );
        }
    }
}
