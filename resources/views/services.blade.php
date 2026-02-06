@extends('layouts.app')

@section('title', 'الخدمات الطبية')

@section('content')
<main class="flex-grow">
    <div class="section-reveal relative bg-white dark:bg-[#1a2632]">
        <div class="relative h-[400px] sm:h-[480px] w-full overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style='background-image: linear-gradient(to left, rgba(16, 25, 34, 0.8) 0%, rgba(13, 127, 242, 0.2) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuAGM5ytF0hmXhubn-qEbtbNFB8AEyil555LTZach3Zrkk--oT_c7IIdEnzm1_IBosuHf29mOuxY6dtFiCdg0INT0Z_n8dOThvxyqjAoqCyLFQtr6zmeRyXKxeLTUbMmgdeiuLUUFXWaV_Vd35wZxO2Thdn8dTIC8AYvcsBr4L2k6gdUfc3C-xTpCTvkyDD7jg-xpQQ5VTY5ZU7whbsE-G9k13rlvvGfNW2LnmbUn0K92pTsRQWFRIwM9hEDa6yXbkMWXvZ0bjrgBjU");'></div>
            <div class="relative h-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center">
                <div class="max-w-2xl space-y-6">
                    <div class="flex items-center gap-2 text-primary/90 bg-white/10 backdrop-blur-sm w-fit px-3 py-1 rounded-full border border-white/20">
                        <i class="bi bi-patch-check text-lg"></i>
                        <span class="text-sm font-medium text-white">رعاية صحية عالمية المستوى</span>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-black text-white leading-tight tracking-tight">الخدمات الطبية والتميز في الرعاية</h1>
                    <p class="text-lg md:text-xl text-gray-200 leading-relaxed font-normal max-w-xl">نقدم في مستشفى النخبة مجموعة شاملة من التخصصات الطبية الدقيقة، مدعومة بأحدث التقنيات وكادر طبي ذو خبرة عالمية لضمان راحتكم وسلامتكم.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="section-reveal max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <nav aria-label="Breadcrumb" class="flex mb-6">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 space-x-reverse">
                <li class="inline-flex items-center">
                    <a class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-primary dark:text-gray-400" href="{{ route('home') }}">
                        <i class="bi bi-house-door text-lg ml-2"></i> الرئيسية
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="bi bi-chevron-left text-gray-400 text-lg mx-1"></i>
                        <span class="text-sm font-medium text-[#111418] dark:text-white">الخدمات الطبية</span>
                    </div>
                </li>
            </ol>
        </nav>
        <h2 class="text-2xl font-bold text-[#111418] dark:text-white mb-6">تصفح حسب القسم</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-20">
            @foreach([
                ['icon' => 'heart-pulse', 'title' => 'مركز القلب والأوعية الدموية', 'desc' => 'رعاية متكاملة للقلب تشمل التشخيص الدقيق، القسطرة القلبية، وجراحات القلب المفتوح بأحدث التقنيات العالمية.'],
                ['icon' => 'person-walking', 'title' => 'جراحة العظام والمفاصل', 'desc' => 'علاج الكسور والمفاصل والعمود الفقري بأيدي أمهر الجراحين وأحدث الأجهزة.'],
                ['icon' => 'heart', 'title' => 'طب الأطفال', 'desc' => 'بيئة آمنة وودودة لأطفالكم مع رعاية متخصصة لحديثي الولادة.'],
                ['icon' => 'activity', 'title' => 'طب الأعصاب', 'desc' => 'تشخيص وعلاج دقيق لاضطرابات الجهاز العصبي بأحدث الأجهزة.'],
            ] as $svc)
            <div class="group relative bg-white dark:bg-[#23303d] rounded-3xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 border border-[#f0f2f5] dark:border-[#2a3844] hover:-translate-y-1">
                <div class="size-14 rounded-2xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-primary mb-6">
                    <i class="bi bi-{{ $svc['icon'] }} text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-[#111418] dark:text-white mb-3">{{ $svc['title'] }}</h3>
                <p class="text-[#60758a] dark:text-gray-400 text-sm leading-relaxed">{{ $svc['desc'] }}</p>
                <a class="inline-flex items-center text-primary font-bold text-sm hover:gap-2 transition-all mt-4" href="{{ route('booking') }}">عرض التفاصيل <i class="bi bi-arrow-left text-lg mr-1"></i></a>
            </div>
            @endforeach
        </div>
    </div>
</main>
@endsection
