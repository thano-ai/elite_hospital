<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;

class SiteSettings extends Page
{
    use InteractsWithFormActions;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'الإعدادات';
    protected static ?string $navigationLabel = 'إعدادات الموقع';
    protected static ?string $title = 'إعدادات الموقع';
    protected static string $view = 'filament.pages.site-settings';
    protected static ?int $navigationSort = 99;

    public ?array $data = [];

    public function mount(): void
    {
        $groups = [
            'home' => [
                'home_hero_badge', 'home_hero_title', 'home_hero_subtitle',
                'home_stat_1_value', 'home_stat_1_label', 'home_stat_1_icon',
                'home_stat_2_value', 'home_stat_2_label', 'home_stat_2_icon',
                'home_stat_3_value', 'home_stat_3_label', 'home_stat_3_icon',
                'home_stat_4_value', 'home_stat_4_label', 'home_stat_4_icon',
                'home_services_heading', 'home_services_subtitle', 'home_doctors_heading',
                'home_testimonials_heading',
            ],
            'about' => [
                'about_hero_title', 'about_hero_subtitle', 'about_hero_btn_primary', 'about_hero_btn_secondary',
                'about_stat_1_icon', 'about_stat_1_label', 'about_stat_1_value',
                'about_stat_2_icon', 'about_stat_2_label', 'about_stat_2_value',
                'about_stat_3_icon', 'about_stat_3_label', 'about_stat_3_value',
                'about_stat_4_icon', 'about_stat_4_label', 'about_stat_4_value',
                'about_section_label', 'about_section_title', 'about_section_intro',
                'about_vision_title', 'about_vision_text', 'about_mission_title', 'about_mission_text',
                'about_image_url',
            ],
            'contact' => [
                'contact_address', 'contact_phone', 'contact_email',
            ],
            'blog' => [
                'blog_hero_badge', 'blog_hero_title', 'blog_hero_subtitle',
                'blog_sidebar_title', 'blog_topics_title',
            ],
        ];
        foreach ($groups as $group => $keys) {
            $settings = SiteSetting::getGroup($group);
            foreach ($keys as $key) {
                $this->data[$key] = $settings[$key] ?? '';
            }
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('الرئيسية')
                            ->icon('heroicon-o-home')
                            ->schema([
                                Section::make('القسم الرئيسي (Hero)')
                                    ->schema([
                                        TextInput::make('home_hero_badge')->label('شارة البطل')->placeholder('رعاية معتمدة عالمياً'),
                                        TextInput::make('home_hero_title')->label('العنوان الرئيسي')->placeholder('رعاية طبية تفوق التوقعات'),
                                        Textarea::make('home_hero_subtitle')->label('النص الفرعي')->rows(2),
                                    ])->columns(1),
                                Section::make('الإحصائيات (4 عناصر)')
                                    ->schema([
                                        TextInput::make('home_stat_1_value')->label('القيمة 1')->placeholder('25+'),
                                        TextInput::make('home_stat_1_label')->label('التسمية 1')->placeholder('سنة خبرة'),
                                        TextInput::make('home_stat_1_icon')->label('أيقونة 1 (Bootstrap Icon)')->placeholder('people'),
                                        TextInput::make('home_stat_2_value')->label('القيمة 2'),
                                        TextInput::make('home_stat_2_label')->label('التسمية 2'),
                                        TextInput::make('home_stat_2_icon')->label('أيقونة 2')->placeholder('heart-pulse'),
                                        TextInput::make('home_stat_3_value')->label('القيمة 3'),
                                        TextInput::make('home_stat_3_label')->label('التسمية 3'),
                                        TextInput::make('home_stat_3_icon')->label('أيقونة 3'),
                                        TextInput::make('home_stat_4_value')->label('القيمة 4'),
                                        TextInput::make('home_stat_4_label')->label('التسمية 4'),
                                        TextInput::make('home_stat_4_icon')->label('أيقونة 4'),
                                    ])->columns(3),
                                Section::make('عناوين الأقسام')
                                    ->schema([
                                        TextInput::make('home_services_heading')->label('عنوان قسم الخدمات'),
                                        Textarea::make('home_services_subtitle')->label('نص قسم الخدمات')->rows(2),
                                        TextInput::make('home_doctors_heading')->label('عنوان قسم الأطباء'),
                                        TextInput::make('home_testimonials_heading')->label('عنوان قسم آراء المرضى'),
                                    ])->columns(1),
                            ]),
                        Tab::make('من نحن')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Section::make('القسم الرئيسي')
                                    ->schema([
                                        TextInput::make('about_hero_title')->label('العنوان'),
                                        Textarea::make('about_hero_subtitle')->label('النص الفرعي')->rows(2),
                                        TextInput::make('about_hero_btn_primary')->label('نص الزر الرئيسي'),
                                        TextInput::make('about_hero_btn_secondary')->label('نص الزر الثانوي'),
                                    ])->columns(1),
                                Section::make('إحصائيات من نحن')
                                    ->schema([
                                        TextInput::make('about_stat_1_icon')->label('أيقونة 1')->placeholder('calendar3'),
                                        TextInput::make('about_stat_1_label')->label('التسمية 1'),
                                        TextInput::make('about_stat_1_value')->label('القيمة 1'),
                                        TextInput::make('about_stat_2_icon')->label('أيقونة 2'),
                                        TextInput::make('about_stat_2_label')->label('التسمية 2'),
                                        TextInput::make('about_stat_2_value')->label('القيمة 2'),
                                        TextInput::make('about_stat_3_icon')->label('أيقونة 3'),
                                        TextInput::make('about_stat_3_label')->label('التسمية 3'),
                                        TextInput::make('about_stat_3_value')->label('القيمة 3'),
                                        TextInput::make('about_stat_4_icon')->label('أيقونة 4'),
                                        TextInput::make('about_stat_4_label')->label('التسمية 4'),
                                        TextInput::make('about_stat_4_value')->label('القيمة 4'),
                                    ])->columns(3),
                                Section::make('الرؤية والرسالة')
                                    ->schema([
                                        TextInput::make('about_section_label')->label('تسمية القسم'),
                                        TextInput::make('about_section_title')->label('عنوان القسم'),
                                        Textarea::make('about_section_intro')->label('مقدمة')->rows(2),
                                        TextInput::make('about_vision_title')->label('عنوان الرؤية'),
                                        Textarea::make('about_vision_text')->label('نص الرؤية')->rows(3),
                                        TextInput::make('about_mission_title')->label('عنوان الرسالة'),
                                        Textarea::make('about_mission_text')->label('نص الرسالة')->rows(3),
                                        TextInput::make('about_image_url')->label('رابط صورة القسم (اختياري)'),
                                    ])->columns(1),
                            ]),
                        Tab::make('اتصل بنا')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Textarea::make('contact_address')->label('العنوان')->rows(2),
                                TextInput::make('contact_phone')->label('الهاتف')->placeholder('+966 11 123 4567'),
                                TextInput::make('contact_email')->label('البريد الإلكتروني'),
                            ]),
                        Tab::make('المدونة')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                TextInput::make('blog_hero_badge')->label('شارة البطل'),
                                TextInput::make('blog_hero_title')->label('عنوان صفحة المدونة'),
                                Textarea::make('blog_hero_subtitle')->label('النص الفرعي')->rows(2),
                                TextInput::make('blog_sidebar_title')->label('عنوان القائمة الجانبية (الأكثر قراءة)'),
                                TextInput::make('blog_topics_title')->label('عنوان سحابة المواضيع'),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        foreach ($data as $key => $value) {
            $group = match (true) {
                str_starts_with($key, 'home_') => 'home',
                str_starts_with($key, 'about_') => 'about',
                str_starts_with($key, 'contact_') => 'contact',
                str_starts_with($key, 'blog_') => 'blog',
                default => 'general',
            };
            SiteSetting::set($key, $value ?? '', $group);
        }
        $this->data = $data;
        \Illuminate\Support\Facades\Cache::forget('site_settings');
        Notification::make()
            ->success()
            ->title('تم حفظ الإعدادات بنجاح')
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            \Filament\Actions\Action::make('save')
                ->label('حفظ الإعدادات')
                ->submit('save'),
        ];
    }
}
