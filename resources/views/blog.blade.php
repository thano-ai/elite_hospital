@extends('layouts.app')

@section('title', 'أخبار ومدونة')

@section('content')
<main class="flex-1">
    <!-- Hero Section -->
    <section class="section-reveal relative">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style='background-image: linear-gradient(rgba(13, 127, 242, 0.7) 0%, rgba(16, 25, 34, 0.8) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuDZUvBPr1SHCJuuT-F-YD00jhvvh22RPozhEl5AAJapz1xCkdVjLLR7riHoufdnGezznJVVznlBw5KrtXHii-VnpqdEjFzFq0wIUDeH7sHCA6eKnTSW48sDC4tfquQcYTr21kQ_kbiPYSFkuprSjsyhHUtIUoqf6gHKL2fXGGI-y24ebW7zrmzeJbbUfaoxj2bOLVAljP1hYYjsva-2KZA1l6aoKctCi8iUl1Ec11h0Joay2GtfZESDLHAg3mwsUBY5jwlPygWLFXA");'></div>
        <div class="relative layout-container px-4 md:px-10 py-20 flex justify-center">
            <div class="max-w-[960px] flex flex-col items-center text-center gap-6">
                <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-medium text-white ring-1 ring-inset ring-white/30 backdrop-blur-sm">مدونة الصحة والحياة</span>
                <h1 class="text-white text-4xl md:text-6xl font-black leading-tight tracking-[-0.033em]">بوابة المعرفة الطبية الموثوقة</h1>
                <p class="text-white/90 text-lg md:text-xl font-normal max-w-2xl leading-relaxed">اكتشف أحدث المقالات الطبية، أخبار المستشفى، ونصائح الخبراء لصحة أفضل وحياة أكثر سعادة لك ولعائلتك.</p>
                <div class="flex flex-wrap gap-4 justify-center mt-4">
                    <button class="flex h-12 items-center justify-center rounded-xl bg-white px-6 text-primary font-bold shadow-lg hover:bg-gray-100 transition-colors">تصفح أحدث المقالات</button>
                    <button class="flex h-12 items-center justify-center rounded-xl bg-white/20 backdrop-blur-md border border-white/30 px-6 text-white font-bold hover:bg-white/30 transition-colors">اشترك في النشرة</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Content: filters + main + sidebar -->
    <div class="px-4 md:px-10 lg:px-16 py-12 flex justify-center">
        <div class="flex flex-col max-w-[1200px] w-full gap-10">
            <!-- Filters / Chips -->
            <div class="section-reveal flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-[#e5e7eb] dark:border-[#2a3441] pb-4">
                <div class="flex gap-2 overflow-x-auto no-scrollbar pb-2 md:pb-0 w-full md:w-auto">
                    <button class="flex h-9 shrink-0 items-center justify-center rounded-xl bg-primary text-white px-5 text-sm font-medium transition-all shadow-md">الكل</button>
                    <button class="flex h-9 shrink-0 items-center justify-center rounded-xl bg-[#f0f2f5] dark:bg-[#2d3748] hover:bg-[#e2e8f0] dark:hover:bg-[#4a5568] px-5 text-sm font-medium transition-all text-text-main dark:text-[#e2e8f0]">طب القلب</button>
                    <button class="flex h-9 shrink-0 items-center justify-center rounded-xl bg-[#f0f2f5] dark:bg-[#2d3748] hover:bg-[#e2e8f0] dark:hover:bg-[#4a5568] px-5 text-sm font-medium transition-all text-text-main dark:text-[#e2e8f0]">صحة الأسرة</button>
                    <button class="flex h-9 shrink-0 items-center justify-center rounded-xl bg-[#f0f2f5] dark:bg-[#2d3748] hover:bg-[#e2e8f0] dark:hover:bg-[#4a5568] px-5 text-sm font-medium transition-all text-text-main dark:text-[#e2e8f0]">التغذية</button>
                    <button class="flex h-9 shrink-0 items-center justify-center rounded-xl bg-[#f0f2f5] dark:bg-[#2d3748] hover:bg-[#e2e8f0] dark:hover:bg-[#4a5568] px-5 text-sm font-medium transition-all text-text-main dark:text-[#e2e8f0]">أخبار المستشفى</button>
                </div>
                <div class="flex items-center gap-2 text-sm text-text-secondary dark:text-gray-400 whitespace-nowrap">
                    <i class="bi bi-sort-down-alt text-lg"></i>
                    <span>فرز حسب:</span>
                    <select class="bg-transparent border-none p-0 pr-1 text-text-main dark:text-white font-medium focus:ring-0 cursor-pointer text-sm">
                        <option>الأحدث</option>
                        <option>الأكثر قراءة</option>
                    </select>
                </div>
            </div>

            <!-- Grid: Main + Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Main Content (Articles) -->
                <div class="section-reveal lg:col-span-8 flex flex-col gap-8">
                    <!-- Featured Article (Horizontal Card) -->
                    <a href="#" class="group flex flex-col md:flex-row items-stretch overflow-hidden rounded-2xl bg-surface-light dark:bg-surface-dark shadow-sm hover:shadow-xl transition-all duration-300 border border-[#f0f2f5] dark:border-[#2a3b4d]">
                        <div class="w-full md:w-2/5 relative h-60 md:h-auto overflow-hidden min-h-[240px]">
                            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDlyPo2Fpex2b_kHcWmyMjTTWs0aAMtpTOcp2sFQZAkQdKzFKeQtbSQgZ3vkWLexgV3b7m1_RlIs3liJpaIIH_0KiUdU3N0qPYsrogtXIYdHGmGe8roe79minVSQL8XTP0VfbEhKytPwwAstYZXhODIiqZjwI49m9et5TmWH2mQa-ZI-UnobG5uIQOLMggLesv7XNvQ89C7z2z5rWELReZzksx9-2qPPyPm1B6miSZAyN188khkO4NIQqbrFRMP42fGP496ULMPjOk');"></div>
                        </div>
                        <div class="flex flex-col justify-center p-6 md:p-8 gap-4 w-full md:w-3/5">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-primary">
                                <span class="size-2 rounded-full bg-primary"></span>
                                <span>مميز - طب القلب</span>
                            </div>
                            <h3 class="text-2xl font-bold text-text-main dark:text-white leading-tight group-hover:text-primary transition-colors">كيف تحافظ على صحة قلبك في فصل الشتاء؟ نصائح ذهبية</h3>
                            <p class="text-text-secondary dark:text-gray-400 text-sm leading-relaxed line-clamp-3">مع انخفاض درجات الحرارة، يزداد العبء على القلب لضخ الدم. اكتشف نصائح استشاريي القلب لدينا لتجنب أمراض الشتاء والحفاظ على لياقتك البدنية في الأجواء الباردة بخطوات بسيطة.</p>
                            <div class="flex items-center justify-between mt-2 pt-4 border-t border-[#f0f2f5] dark:border-[#2a3b4d]">
                                <span class="text-xs text-text-secondary dark:text-gray-500">منذ يومين • 5 دقائق قراءة</span>
                                <span class="text-primary text-sm font-bold flex items-center gap-1 group-hover:gap-2 transition-all">اقرأ المزيد <i class="bi bi-arrow-left text-base rtl:rotate-180"></i></span>
                            </div>
                        </div>
                    </a>

                    <!-- Grid of Article Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach([
                            ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBw35f80OHNUVS4MymB2Iu0ZFKR3DF3AqjSTxoEplO_3XnMhvJYV05jLRERlfudw4QmpJMDirpMTfsQHpSCOwX8L0XpLW5U0bbLeZRiNd4407e54kCjL0bGgin4-NLViS9Lt7MkB72iYs6bDhc76of7wlR3eMhnjYfrsx2AhWm9Ard6iTt4MpIL2bMKRmSXHS24QYYrsyTIShnLbI8vb6O5VdP6vyUAnfRo5HU9-1LRmtcsJLJ0OL4NWw99SjZ9Qjq7JjrMuDvLB1w', 'category' => 'التغذية', 'title' => 'أهم 5 أطعمة لتعزيز مناعة الأطفال', 'excerpt' => 'التغذية السليمة هي خط الدفاع الأول لطفلك. تعرفي على الأطعمة التي ينصح بها أطباؤنا.', 'author' => 'د. سارة أحمد', 'time' => 'منذ 3 ساعات'],
                            ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDyfhfviXaC5DeYn6_oRFCWmE3LpBp1eHT8HEdZPYCepjWKmHiHQv0N0YZ-1QOZD4gks3N2DqlcfeJiRfJ7Vv89EeUHVddvUMJvtganOGHh0bQattg3ix0I2DlUNFgo5w_AV9L8qVr8JFfcR3OjNa2H5YjnmjIo8HqI-Rmkla4t1rO9k-EFLO79vNQhaSq0C6FepARx02Z8Mde_-ktznl3beE-qjl6Hc7UG-D6GcHm-MFvydFsZP1rKopnKdJtYhlHvGYafehOOFIs', 'category' => 'تكنولوجيا طبية', 'title' => 'مستشفى النخبة يدشن أحدث جهاز رنين مغناطيسي', 'excerpt' => 'تقنية جديدة توفر دقة تشخيصية غير مسبوقة وراحة أكبر للمرضى أثناء الفحص.', 'author' => 'المكتب الإعلامي', 'time' => 'منذ يوم واحد'],
                            ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDI-8OJd9FCxRWems7NC89iOYWQbZu5CmEBdCd8XZOIyrVn8Xtg8v5z1nJezI_9O3NvY0wgeJhCGBaZN3Uk8-DDUIu99skYHncwjFTH075xi2XuaQYhKo7ZglcollpcRWTJYtojNvqt8pkgBJlrgCG7mjDc75iXY7Zeo9sEykYKNhnyqgzukiw0w8WeobZGFSM-TM3JOpBNRkExf8Wc01iAttadxs8ZxV-H2F1qcWe9P9uU3uQkN10mb4urScagtfJCQgpBohncAlQ', 'category' => 'صحة عامة', 'title' => 'فوائد الرياضة الصباحية للصحة النفسية', 'excerpt' => 'دراسة جديدة تؤكد أن 20 دقيقة من المشي صباحاً يمكن أن تغير حياتك للأفضل.', 'author' => 'د. خالد يوسف', 'time' => 'منذ 4 أيام'],
                            ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDocXgNQ9H-iMfE2KXfuF-YdnyJGIaZXOOz8krRHnSEAY36L02iJHlCBuZPy8F97dWj9JR2huh6wm84AcTOo-CTPWjeN0dMKz26jI7vufEKmaDje0yERasIl724LqT0KMOVZZsgeiq-Tp76CK2UyXkrViX12au7oAyqyyc7gkR_rfYD3YEjpK6PMG-bo0qTyNc5oZkk-e8vHljib68Wo2s4ZgL2v3v60vWtB__rToiCSg7xCgjypCtLQwmmBzmmFPpg-pupnhC8BQ8', 'category' => 'طب الأسنان', 'title' => '5 علامات تشير إلى حاجتك لزيارة طبيب الأسنان فوراً', 'excerpt' => 'لا تتجاهل هذه الأعراض البسيطة التي قد تخفي مشاكل أكبر في صحة الفم واللثة.', 'author' => 'د. منى علي', 'time' => 'منذ أسبوع'],
                        ] as $post)
                        <a href="#" class="group flex flex-col rounded-2xl bg-surface-light dark:bg-surface-dark shadow-sm hover:shadow-lg transition-all duration-300 border border-[#f0f2f5] dark:border-[#2a3b4d] overflow-hidden">
                            <div class="h-48 overflow-hidden relative">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105" style="background-image: url('{{ $post['img'] }}');"></div>
                                <div class="absolute top-3 right-3 bg-white/90 dark:bg-[#1c2a36]/90 backdrop-blur text-primary text-xs font-bold px-2 py-1 rounded-xl">{{ $post['category'] }}</div>
                            </div>
                            <div class="p-5 flex flex-col gap-3 flex-1">
                                <h4 class="text-lg font-bold text-text-main dark:text-white leading-tight group-hover:text-primary transition-colors">{{ $post['title'] }}</h4>
                                <p class="text-text-secondary dark:text-gray-400 text-sm leading-normal line-clamp-2">{{ $post['excerpt'] }}</p>
                                <div class="mt-auto pt-3 flex items-center justify-between text-xs text-text-secondary dark:text-gray-500">
                                    <span>{{ $post['author'] }}</span>
                                    <span>{{ $post['time'] }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <nav class="flex justify-center mt-8" aria-label="ترقيم الصفحات">
                        <div class="flex items-center gap-2">
                            <button class="flex items-center justify-center size-10 rounded-xl border border-[#e5e7eb] dark:border-[#2a3b4d] text-text-secondary dark:text-gray-400 hover:bg-[#f0f2f5] dark:hover:bg-[#2d3748] transition-colors" type="button" aria-label="السابق">
                                <i class="bi bi-chevron-left rtl:rotate-180 text-xl"></i>
                            </button>
                            <button class="flex items-center justify-center size-10 rounded-xl bg-primary text-white font-bold" type="button">1</button>
                            <button class="flex items-center justify-center size-10 rounded-xl border border-[#e5e7eb] dark:border-[#2a3b4d] text-text-main dark:text-white hover:bg-[#f0f2f5] dark:hover:bg-[#2d3748] transition-colors" type="button">2</button>
                            <button class="flex items-center justify-center size-10 rounded-xl border border-[#e5e7eb] dark:border-[#2a3b4d] text-text-main dark:text-white hover:bg-[#f0f2f5] dark:hover:bg-[#2d3748] transition-colors" type="button">3</button>
                            <span class="text-text-secondary dark:text-gray-500 px-2">...</span>
                            <button class="flex items-center justify-center size-10 rounded-xl border border-[#e5e7eb] dark:border-[#2a3b4d] text-text-secondary dark:text-gray-400 hover:bg-[#f0f2f5] dark:hover:bg-[#2d3748] transition-colors" type="button" aria-label="التالي">
                                <i class="bi bi-chevron-right rtl:rotate-180 text-xl"></i>
                            </button>
                        </div>
                    </nav>
                </div>

                <!-- Sidebar -->
                <aside class="section-reveal lg:col-span-4 flex flex-col gap-8">
                    <!-- Newsletter Widget -->
                    <div class="bg-primary rounded-2xl p-8 text-white text-center relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full bg-white/10 blur-xl" aria-hidden="true"></div>
                        <div class="absolute -bottom-10 -left-10 w-32 h-32 rounded-full bg-white/10 blur-xl" aria-hidden="true"></div>
                        <div class="relative z-10 flex flex-col gap-4">
                            <div class="mx-auto bg-white/20 p-3 rounded-2xl w-fit">
                                <i class="bi bi-envelope text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-bold">اشترك في النشرة الصحية</h3>
                            <p class="text-sm text-white/90">احصل على أحدث المقالات والنصائح الطبية مباشرة إلى بريدك الإلكتروني أسبوعياً.</p>
                            <form class="flex flex-col gap-3 mt-2" action="#" method="post">
                                @csrf
                                <input class="w-full rounded-xl h-11 px-4 text-[#111418] border-none focus:ring-2 focus:ring-white/50" type="email" name="email" placeholder="البريد الإلكتروني" required/>
                                <button class="w-full rounded-xl h-11 bg-[#101922] text-white font-bold hover:bg-[#1a2633] transition-colors" type="submit">اشتراك الآن</button>
                            </form>
                            <p class="text-xs text-white/60 mt-2">نحترم خصوصيتك ولا نرسل رسائل مزعجة.</p>
                        </div>
                    </div>

                    <!-- Popular Articles -->
                    <div class="bg-surface-light dark:bg-surface-dark rounded-2xl shadow-sm border border-[#f0f2f5] dark:border-[#2a3b4d] p-6">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4 border-b border-[#f0f2f5] dark:border-[#2d3748] pb-3">الأكثر قراءة هذا الأسبوع</h3>
                        <div class="flex flex-col gap-4">
                            @foreach([
                                ['num' => '01', 'title' => '5 عادات يومية تضر بصحة الكلى دون أن تشعر', 'cat' => 'طب الباطنة'],
                                ['num' => '02', 'title' => 'دليل الحامل في الأشهر الثلاثة الأولى', 'cat' => 'النساء والولادة'],
                                ['num' => '03', 'title' => 'أعراض نقص فيتامين د وطرق العلاج', 'cat' => 'التغذية'],
                                ['num' => '04', 'title' => 'متى يجب عليك زيارة طبيب العيون؟', 'cat' => 'العيون'],
                            ] as $item)
                            <a href="#" class="flex gap-3 group">
                                <span class="text-primary font-black text-xl opacity-50 w-6 shrink-0">{{ $item['num'] }}</span>
                                <div>
                                    <h4 class="text-sm font-bold text-text-main dark:text-white group-hover:text-primary transition-colors leading-snug">{{ $item['title'] }}</h4>
                                    <span class="text-xs text-text-secondary dark:text-gray-500 mt-1 block">{{ $item['cat'] }}</span>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Topics Cloud -->
                    <div class="bg-surface-light dark:bg-surface-dark rounded-2xl shadow-sm border border-[#f0f2f5] dark:border-[#2a3b4d] p-6">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4 border-b border-[#f0f2f5] dark:border-[#2d3748] pb-3">مواضيع تهمك</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['السكري', 'ضغط الدم', 'الرجيم', 'صحة الطفل', 'الصحة النفسية', 'كوفيد-19', 'تجميل'] as $tag)
                            <a href="#" class="px-3 py-1.5 rounded-xl bg-[#f0f2f5] dark:bg-[#2d3748] text-xs font-medium text-text-main dark:text-gray-300 hover:bg-[#e2e8f0] dark:hover:bg-[#4a5568] transition-colors">{{ $tag }}</a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</main>
@endsection
