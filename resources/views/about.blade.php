@extends('layouts.app')

@section('title', 'من نحن')

@section('content')
<main class="flex flex-col flex-1 mx-auto w-full max-w-7xl px-4 md:px-10 py-5 gap-12">
    <section class="section-reveal rounded-3xl overflow-hidden relative min-h-[480px] flex items-center justify-center" style='background-image: linear-gradient(rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.6) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuCW_qsm0lxaijEJosaUuNJy3qmDLvc8DHiBN3pM94Bo0G0cmsKwx_rWyb4tUahfMHwBiB8tnI-hTSMyA-BCgn97EWjkytghCOUWx4x8ywa1DgrikoMNLz5ZiBFy471IlNfUmnPbgwU-qwBOV1NbhsWE209_8iYrw8fIG-njuz5VveIuCSdg9xbhUAHPeJ4R_E5dYXuaOBaUsKagvPdx4dVzXj8PwZQN0pzyRGPXW3e7usEln2QB-jE-q6mttMp1WEuvL4zo8dmmW1M"); background-size: cover; background-position: center;'>
        <div class="flex flex-col gap-6 text-center max-w-[800px] px-4 z-10">
            <h1 class="text-white text-4xl md:text-6xl font-black leading-tight tracking-tight drop-shadow-sm">تاريخ عريق.. ومستقبل مشرق</h1>
            <h2 class="text-white/90 text-lg md:text-xl font-medium leading-relaxed max-w-2xl mx-auto">منذ عام 1998، ونحن نضع صحة المريض في قلب اهتماماتنا، مقدمين رعاية صحية تضاهي المعايير العالمية في بيئة مريحة وفاخرة.</h2>
            <div class="flex flex-wrap justify-center gap-4 mt-4">
                <a href="{{ route('doctors') }}" class="flex items-center justify-center rounded-xl h-12 px-8 bg-primary hover:bg-blue-600 text-white text-base font-bold shadow-lg transition-transform hover:scale-105 text-center">تعرف على أطبائنا</a>
                <button class="flex items-center justify-center rounded-xl h-12 px-8 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white border border-white/40 text-base font-bold transition-colors">جولة افتراضية</button>
            </div>
        </div>
    </section>
    <section class="section-reveal grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
        @foreach([['icon' => 'calendar3', 'label' => 'سنة من الخبرة', 'value' => '+25'], ['icon' => 'heart-pulse', 'label' => 'طبيب استشاري', 'value' => '+150'], ['icon' => 'check2-circle', 'label' => 'عملية ناجحة', 'value' => '+10k'], ['icon' => 'emoji-smile', 'label' => 'مريض سعيد', 'value' => '+50k']] as $stat)
        <div class="flex flex-col gap-2 rounded-xl p-6 border border-[#dbe0e6] dark:border-gray-700 bg-white dark:bg-[#1a202c] shadow-sm hover:shadow-md transition-shadow">
            <div class="size-10 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-2"><i class="bi bi-{{ $stat['icon'] }} text-xl"></i></div>
            <p class="text-[#60758a] dark:text-gray-400 text-sm font-medium">{{ $stat['label'] }}</p>
            <p class="text-[#111418] dark:text-white text-3xl font-bold">{{ $stat['value'] }}</p>
        </div>
        @endforeach
    </section>
    <section class="section-reveal grid grid-cols-1 md:grid-cols-2 gap-8 items-center py-10">
        <div class="flex flex-col gap-6">
            <span class="text-primary font-bold tracking-wider text-sm">من نحن</span>
            <h2 class="text-[#111418] dark:text-white text-3xl md:text-4xl font-black leading-tight">رؤيتنا ورسالتنا السامية</h2>
            <p class="text-[#60758a] dark:text-gray-300 text-lg leading-relaxed">نسعى لأن نكون الخيار الأول في الرعاية الصحية في المنطقة، من خلال الجمع بين أحدث التقنيات الطبية واللمسة الإنسانية الدافئة.</p>
            <div class="flex flex-col gap-4">
                <div class="flex gap-4 p-4 rounded-xl border border-[#e5e7eb] dark:border-gray-700 bg-white dark:bg-[#1a202c] shadow-sm">
                    <div class="min-w-[48px] size-12 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-primary"><i class="bi bi-eye text-2xl"></i></div>
                    <div>
                        <h3 class="font-bold text-lg mb-1 text-[#111418] dark:text-white">الرؤية</h3>
                        <p class="text-[#60758a] dark:text-gray-400 text-sm leading-relaxed">أن نكون المستشفى الرائد في الشرق الأوسط بتقديم رعاية صحية متكاملة ومستدامة تفوق توقعات المرضى وعائلاتهم.</p>
                    </div>
                </div>
                <div class="flex gap-4 p-4 rounded-xl border border-[#e5e7eb] dark:border-gray-700 bg-white dark:bg-[#1a202c] shadow-sm">
                    <div class="min-w-[48px] size-12 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-primary"><i class="bi bi-heart text-2xl"></i></div>
                    <div>
                        <h3 class="font-bold text-lg mb-1 text-[#111418] dark:text-white">الرسالة</h3>
                        <p class="text-[#60758a] dark:text-gray-400 text-sm leading-relaxed">تقديم رعاية طبية آمنة وعالية الجودة تركز على المريض أولاً، باستخدام أحدث التقنيات وبأيدي أمهر الكوادر الطبية العالمية.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative h-full min-h-[400px] rounded-3xl overflow-hidden shadow-2xl">
            <img alt="Doctors in hospital" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7PU0N-7-7H63YH4LShgXa_UbRJWLAksyExS6q0fI3clHw3vgCQiSaJ8niGZblGcknHsZyQtgQQKdQICBTjE_3NyPOCrPb-DGNisf88hFWs2F2pZ4oqibNv2Y5Qr5Udcas4LyKQiFbsYaL7pfv6a8tfKuqpTaiIlbEStUabI-tBTqQJYny7qgmgoP__f8hRZ58Z0JlsBnBUPgxwjrmnGLVPRHAWIEWochVo4JhWkeb_n1GNo4MVJGywWJr2DSsdL0Hx3aN65pltMU"/>
        </div>
    </section>
</main>
@endsection
