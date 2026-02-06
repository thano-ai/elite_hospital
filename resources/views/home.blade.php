@extends('layouts.app')

@section('title', 'الصفحة الرئيسية')

@section('content')
<!-- Hero Section -->
<section class="section-reveal relative w-full overflow-hidden">
    <div class="layout-container flex flex-col items-center">
        <div class="w-full">
            <div class="relative flex min-h-[600px] flex-col items-center justify-center p-8 md:p-16 gap-8 bg-cover bg-center bg-no-repeat" data-alt="Modern clean hospital lobby" style='background-image: linear-gradient(rgba(16, 25, 34, 0.4) 0%, rgba(16, 25, 34, 0.7) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuAvKBMx3eRlNC3Cnl4A_91P-b_-kNpjoySS1SZ19oJtowb_LUnp3ogfI6FhjICka6Ba0-n_rUpoCiP4A9ZIcKz6zWOwKUpDwQQmc9grPeSB9uhkE1dodyzi1danWTUa18fMNX_xKOScNZpFgddcR9Z5nw5svzHLWdOFTiIpeVfyK_E6f7JmDRu3B9EzNWrEhgp0SrAUR1wQCinPTFpThXe5bIZ1aM-ke-DjWMZ0XYEKbTVGcu7s77w8xq0q1cMn2S2GF4ekmgsLBCU");'>
                <div class="flex flex-col gap-4 text-center max-w-[800px] z-10">
                    <div class="inline-flex items-center justify-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/10 w-fit mx-auto">
                        <i class="bi bi-patch-check text-white text-lg"></i>
                        <span class="text-white text-xs font-medium">رعاية معتمدة عالمياً</span>
                    </div>
                    <h1 class="text-white text-4xl md:text-6xl font-black leading-tight tracking-[-0.033em] drop-shadow-sm">
                        رعاية طبية <span class="text-[#6eb8ff]">تفوق التوقعات</span>
                    </h1>
                    <h2 class="text-gray-100 text-lg md:text-xl font-normal leading-relaxed max-w-[600px] mx-auto">
                        نجمع بين الخبرة الطبية المتقدمة والتقنيات الحديثة لضمان راحتكم وسلامتكم في بيئة فاخرة.
                    </h2>
                </div>
                <div class="flex flex-wrap gap-4 justify-center z-10 w-full max-w-[500px]">
                    <div class="flex w-full bg-surface-light dark:bg-surface-dark p-2 rounded-2xl shadow-xl flex-col sm:flex-row gap-2">
                        <div class="flex-1 flex items-center px-3 bg-background-light dark:bg-[#101922] rounded-xl h-12">
                            <i class="bi bi-search text-text-secondary"></i>
                            <input class="w-full bg-transparent border-none focus:ring-0 text-text-main dark:text-white text-sm px-2" placeholder="ابحث عن طبيب أو تخصص..." type="text"/>
                        </div>
                        <button class="h-12 px-6 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-sm transition-colors whitespace-nowrap">بحث</button>
                    </div>
                </div>
                <div class="flex flex-wrap gap-4 justify-center z-10 mt-4">
                    <a href="{{ route('booking') }}" class="flex items-center gap-2 h-10 px-4 text-white hover:text-primary-light transition-colors text-sm font-medium backdrop-blur-sm bg-white/10 rounded-full hover:bg-white/20">
                        <i class="bi bi-calendar3 text-xl"></i>
                        <span>حجز موعد</span>
                    </a>
                    <a href="{{ route('services') }}" class="flex items-center gap-2 h-10 px-4 text-white hover:text-primary-light transition-colors text-sm font-medium backdrop-blur-sm bg-white/10 rounded-full hover:bg-white/20">
                        <i class="bi bi-heart-pulse text-xl"></i>
                        <span>تخصصاتنا</span>
                    </a>
                    <a href="{{ route('contact') }}" class="flex items-center gap-2 h-10 px-4 text-white hover:text-primary-light transition-colors text-sm font-medium backdrop-blur-sm bg-white/10 rounded-full hover:bg-white/20">
                        <i class="bi bi-geo-alt text-xl"></i>
                        <span>موقعنا</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Stats Section -->
<section class="section-reveal w-full bg-surface-light dark:bg-surface-dark border-b border-[#f0f2f5] dark:border-[#2a3b4d]">
    <div class="layout-container flex justify-center w-full px-4 md:px-40 py-8 -mt-8 relative z-20">
        <div class="flex flex-wrap w-full max-w-[1000px] gap-4 justify-center bg-white dark:bg-[#1c2a36] shadow-xl rounded-3xl p-6 md:p-8 border border-[#f0f2f5] dark:border-[#2a3b4d]">
            <div class="flex flex-1 min-w-[140px] flex-col items-center gap-2 border-l border-[#f0f2f5] dark:border-[#35485c] last:border-0">
                <i class="bi bi-people text-primary text-3xl"></i>
                <p class="text-text-main dark:text-white tracking-tight text-3xl font-black">25+</p>
                <p class="text-text-secondary dark:text-gray-400 text-sm font-medium">سنة خبرة</p>
            </div>
            <div class="flex flex-1 min-w-[140px] flex-col items-center gap-2 border-l border-[#f0f2f5] dark:border-[#35485c] last:border-0 max-sm:border-0">
                <i class="bi bi-heart-pulse text-primary text-3xl"></i>
                <p class="text-text-main dark:text-white tracking-tight text-3xl font-black">150+</p>
                <p class="text-text-secondary dark:text-gray-400 text-sm font-medium">طبيب متخصص</p>
            </div>
            <div class="flex flex-1 min-w-[140px] flex-col items-center gap-2 border-l border-[#f0f2f5] dark:border-[#35485c] last:border-0">
                <i class="bi bi-emoji-smile text-primary text-3xl"></i>
                <p class="text-text-main dark:text-white tracking-tight text-3xl font-black">10k+</p>
                <p class="text-text-secondary dark:text-gray-400 text-sm font-medium">مريض متعافي</p>
            </div>
            <div class="flex flex-1 min-w-[140px] flex-col items-center gap-2 max-sm:border-0">
                <i class="bi bi-door-open text-primary text-3xl"></i>
                <p class="text-text-main dark:text-white tracking-tight text-3xl font-black">500</p>
                <p class="text-text-secondary dark:text-gray-400 text-sm font-medium">غرفة مجهزة</p>
            </div>
        </div>
    </div>
</section>
<!-- Services Section -->
<section class="section-reveal flex justify-center py-20 px-4 md:px-10 bg-background-light dark:bg-background-dark">
    <div class="flex flex-col max-w-[1280px] w-full gap-12 mx-auto">
        <div class="flex flex-col gap-4 text-center items-center">
            <h2 class="text-primary font-bold text-sm tracking-widest uppercase">خدماتنا</h2>
            <h1 class="text-text-main dark:text-white text-3xl md:text-4xl font-black leading-tight max-w-[720px]">رعاية شاملة لمختلف التخصصات الطبية</h1>
            <p class="text-text-secondary dark:text-gray-400 text-base max-w-[720px]">نقدم مجموعة شاملة من التخصصات الطبية بأحدث التقنيات لضمان أفضل النتائج لمرضانا.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['icon' => 'heart-pulse', 'title' => 'القلب والأوعية الدموية', 'desc' => 'رعاية متكاملة لصحة القلب باستخدام أحدث أجهزة القسطرة والتشخيص.'],
                ['icon' => 'person-walking', 'title' => 'جراحة العظام', 'desc' => 'علاج الكسور والمفاصل والعمود الفقري بأيدي أمهر الجراحين.'],
                ['icon' => 'heart', 'title' => 'طب الأطفال', 'desc' => 'بيئة آمنة وودودة لأطفالكم مع رعاية متخصصة لحديثي الولادة.'],
                ['icon' => 'activity', 'title' => 'طب الأعصاب', 'desc' => 'تشخيص وعلاج دقيق لاضطرابات الجهاز العصبي بأحدث الأجهزة.'],
            ] as $service)
            <div class="group flex flex-col gap-4 rounded-3xl bg-surface-light dark:bg-surface-dark p-6 border border-[#f0f2f5] dark:border-[#2a3b4d] hover:shadow-xl hover:border-primary/30 transition-all duration-300">
                <div class="size-14 rounded-2xl bg-primary/10 group-hover:bg-primary transition-colors flex items-center justify-center text-primary group-hover:text-white">
                    <i class="bi bi-{{ $service['icon'] }} text-3xl"></i>
                </div>
                <div class="flex flex-col gap-2">
                    <h2 class="text-text-main dark:text-white text-lg font-bold">{{ $service['title'] }}</h2>
                    <p class="text-text-secondary dark:text-gray-400 text-sm leading-relaxed">{{ $service['desc'] }}</p>
                </div>
                <a class="mt-auto pt-4 text-primary font-bold text-sm flex items-center gap-1 hover:gap-2 transition-all" href="{{ route('services') }}">
                    المزيد <i class="bi bi-arrow-left text-base rtl:rotate-180"></i>
                </a>
            </div>
            @endforeach
        </div>
        <div class="flex justify-center mt-4">
            <a href="{{ route('services') }}" class="flex items-center justify-center rounded-xl h-12 px-8 bg-transparent border-2 border-primary text-primary hover:bg-primary hover:text-white text-base font-bold transition-all">عرض جميع التخصصات</a>
        </div>
    </div>
</section>
<!-- Doctors Section -->
<section class="section-reveal flex justify-center py-20 px-4 md:px-10 bg-white dark:bg-[#15202b] border-y border-[#f0f2f5] dark:border-[#2a3b4d]">
    <div class="flex flex-col max-w-[1280px] w-full gap-10 mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end gap-6">
            <div class="flex flex-col gap-4">
                <h2 class="text-primary font-bold text-sm tracking-widest uppercase">كادرنا الطبي</h2>
                <h1 class="text-text-main dark:text-white text-3xl md:text-4xl font-black leading-tight">نخبة من الاستشاريين والخبراء</h1>
            </div>
            <div class="flex gap-2">
                <button class="size-10 rounded-full border border-[#dbe0e6] dark:border-[#35485c] flex items-center justify-center hover:bg-gray-100 dark:hover:bg-[#2a3b4d] text-text-main dark:text-white transition-colors" type="button"><i class="bi bi-chevron-left rtl:rotate-180 text-xl"></i></button>
                <button class="size-10 rounded-full bg-primary text-white flex items-center justify-center hover:bg-primary-dark shadow-lg shadow-primary/20 transition-colors" type="button"><i class="bi bi-chevron-right rtl:rotate-180 text-xl"></i></button>
            </div>
        </div>
        <div class="w-full overflow-x-auto no-scrollbar pb-4">
            <div class="flex gap-6 min-w-full w-max">
                @foreach([
                    ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBZkA8bgLgIZImaz2468Ck8wN9UmEhAhm-de64cXVk-gxhz1_98TbodbOIg2UV0x95mUJfMAM4xvE1ty4Enteb_zCW8lZWjZ_2OWTWbKYTHJLr2AyEReHjplM_chfWoMQVtBVH2B23YHQaruiLe3MzhnIRVtRxeRQ6W3mvCutAbuin6DapW8uUZ--fSmOH0ELlXIJgglW_W5QpB_JeznIB7SSbwIutucN0Coorfjb0446ybsUgjyITXYAmGt2uOxFidqIRfa0hPVZ4', 'name' => 'د. أحمد المنصور', 'spec' => 'استشاري قلب'],
                    ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDZO0JS4qA43e60YxC-zU7hYQDID15d5RCzjK4Y_pzB_iaDEOSOrmoa21HeSXOrL8cQ0tUG6Hvwj3Wr9IaQqAHMQnF2lgGvLbwb1JoB-fSE4J6pR7SJ8tHxkRFKggEVL4ZI-4Q2kvKhlJrsOliUVx8Dwk3ya6I3sP2takJ8atz8dR8lmyzIOzSmV2YG4MP-GfoSyNk34ziXxSVQcpWXm19V7Z4mPBIvaJXP9W8Z6BmA1GyUO4dxTMyjEmlKvnlrRvSFQfpUGD5gm6Y', 'name' => 'د. ليلى العلي', 'spec' => 'أخصائية أطفال'],
                    ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA8ZLpCEs5jRfhcCd2fXvnHEfY334Th_CAuuEnvwbYs9OcF4WBQK4YqR6bVXh8nYWPVNT2uLITGNprHOJJ2933YOt8nwOEJQL6a4PKM5AsUwkdV3AD5aPivwOP8_-z1w_1f14PLvbo5I2uVEEaAySoqSa6M24RTe1XtjYTBTNM1xkt2-1vIEwugg35lbnkbV-tpQRXYclI8zDS6ZitdaGhyC0MM-gXBmye-ul4m0SLqXDRNJvJaDSr5MYxEr5u5b3RfBzLZkiqo1fw', 'name' => 'د. خالد السعيد', 'spec' => 'جراحة عامة'],
                    ['img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDQCagn9xFi5Qw1FXcH0-lw9jVLA1HJeA4arTgt1AflU14oLblFCW_7eNJryjJx2Xc7ree77joBFuWKyTHQ16ktlD2wSPnHP5pDOhIvVm7TjFExelaWIDfu21Cd_ugnVfv7lsmwSdT2IEFloAtRIhKDUqJor_j6LL6NRKi_cKQ4ER5-LSwtp2vxwiUhFGu2zGORzui6LtqWu9Rsqv2orxHAWtb32mo0UaF3nKZG0tSXjho-m0fgHaKvFJd4ZbBK3VcrBtMi8TX10l8', 'name' => 'د. نورة فهد', 'spec' => 'طب الأسرة'],
                ] as $doctor)
                <div class="flex flex-col gap-3 min-w-[280px] group cursor-pointer">
                    <div class="w-full aspect-[3/4] rounded-3xl overflow-hidden relative">
                        <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" style="background-image: url('{{ $doctor['img'] }}');"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                            <a href="{{ route('booking') }}" class="w-full py-2 bg-white/90 backdrop-blur text-primary text-sm font-bold rounded-xl hover:bg-white transition-colors text-center">حجز موعد</a>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-text-main dark:text-white text-lg font-bold">{{ $doctor['name'] }}</h3>
                        <p class="text-primary text-sm font-medium">{{ $doctor['spec'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- Testimonials -->
<section class="section-reveal flex justify-center py-20 px-4 md:px-10 bg-background-light dark:bg-background-dark">
    <div class="flex flex-col max-w-[1000px] w-full gap-10 text-center mx-auto">
        <h2 class="text-2xl font-bold text-text-main dark:text-white">ماذا يقول مرضانا</h2>
        <div class="grid md:grid-cols-2 gap-6 text-right">
            <div class="p-8 rounded-3xl bg-surface-light dark:bg-surface-dark border border-[#f0f2f5] dark:border-[#2a3b4d] relative">
                <i class="bi bi-quote text-primary/20 text-6xl absolute top-4 left-4"></i>
                <p class="text-text-secondary dark:text-gray-400 text-lg leading-relaxed mb-6">"تجربة رائعة من اللحظة التي دخلت فيها المستشفى. طاقم التمريض ودود للغاية والدكتور أحمد كان محترفاً جداً."</p>
                <div class="flex items-center gap-3">
                    <div class="size-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500"><i class="bi bi-person text-xl"></i></div>
                    <div>
                        <p class="font-bold text-text-main dark:text-white text-sm">محمد العبدالله</p>
                        <p class="text-xs text-text-secondary dark:text-gray-500">مريض سابق</p>
                    </div>
                </div>
            </div>
            <div class="p-8 rounded-3xl bg-surface-light dark:bg-surface-dark border border-[#f0f2f5] dark:border-[#2a3b4d] relative">
                <i class="bi bi-quote text-primary/20 text-6xl absolute top-4 left-4"></i>
                <p class="text-text-secondary dark:text-gray-400 text-lg leading-relaxed mb-6">"مستشفى نظيف جداً ومجهز بأحدث التقنيات. شعرت بالأمان والراحة طوال فترة إقامتي."</p>
                <div class="flex items-center gap-3">
                    <div class="size-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500"><i class="bi bi-person text-xl"></i></div>
                    <div>
                        <p class="font-bold text-text-main dark:text-white text-sm">سارة خالد</p>
                        <p class="text-xs text-text-secondary dark:text-gray-500">مراجعة</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
