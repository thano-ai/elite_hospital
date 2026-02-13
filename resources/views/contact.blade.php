@extends('layouts.app')

@section('title', 'اتصل بنا')

@section('content')
<main class="flex-1">
    <section class="section-reveal relative">
        <div class="absolute inset-0 bg-slate-900/40 z-10"></div>
        <div class="h-[300px] lg:h-[400px] bg-cover bg-center bg-no-repeat flex items-center justify-center relative z-0" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCtk6n_QCC95uovboY9_KrdMK4a02_n5p71GCO608OAekQ0ld5DffrakqGt56fvUCkmrJ_bB2Me5dJA5Tzl-G3njHxwNANqsGEZ0gwhz6v6mfgcTvhMXNV3nW1sV9-5GZbeW7sZRTv6OSkN-cac96pjwQOi4Q0cSpHSFuW2OH5xvYas9XnLuf5a2RHsGDVjkVinnnJq2Sln6HHKZuer7TpScQQ3oqmjmaELudKk-0SMM6EZvw2Zwh8Nl-Zecm9_QCGbykCwL6m9qC4");'></div>
        <div class="z-20 text-center px-4 absolute inset-0 flex flex-col items-center justify-center">
            <h1 class="text-white text-4xl lg:text-5xl font-black mb-4 tracking-tight drop-shadow-md">اتصل بنا</h1>
            <p class="text-white/90 text-lg lg:text-xl font-medium max-w-2xl mx-auto drop-shadow-sm">نحن هنا لمساعدتك. تواصل معنا لأي استفسارات أو لتحديد موعد زيارة.</p>
        </div>
    </section>
    <div class="section-reveal max-w-7xl mx-auto px-4 lg:px-8 pt-12 pb-16 lg:pt-16 lg:pb-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="bg-white dark:bg-[#1a202c] rounded-3xl shadow-xl border border-[#f0f2f5] dark:border-gray-700 p-8">
                <h2 class="text-2xl font-bold text-[#111418] dark:text-white mb-6">أرسل لنا رسالة</h2>
                @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 text-sm">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                    </ul>
                </div>
                @endif
                <form action="{{ route('contact.store') }}" method="post" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-[#111418] dark:text-white mb-2">الاسم</label>
                        <input type="text" name="name" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] px-4 py-3 text-[#111418] dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#111418] dark:text-white mb-2">البريد الإلكتروني</label>
                        <input type="email" name="email" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] px-4 py-3 text-[#111418] dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#111418] dark:text-white mb-2">الرسالة</label>
                        <textarea name="message" rows="5" class="w-full rounded-xl border border-[#e5e7eb] dark:border-gray-600 bg-white dark:bg-[#101922] px-4 py-3 text-[#111418] dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent" required></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-primary hover:bg-blue-600 text-white font-bold py-3 transition-colors">إرسال</button>
                </form>
            </div>
            <div class="space-y-6">
                <div class="flex gap-4 p-6 rounded-2xl bg-white dark:bg-[#1a202c] border border-[#f0f2f5] dark:border-gray-700">
                    <i class="bi bi-geo-alt text-primary text-3xl"></i>
                    <div>
                        <h3 class="font-bold text-lg text-[#111418] dark:text-white mb-1">العنوان</h3>
                        <p class="text-[#60758a] dark:text-gray-400">{{ \App\Models\SiteSetting::get('contact_address', 'شارع الملك فهد، حي النخيل، الرياض') }}</p>
                    </div>
                </div>
                <div class="flex gap-4 p-6 rounded-2xl bg-white dark:bg-[#1a202c] border border-[#f0f2f5] dark:border-gray-700">
                    <i class="bi bi-telephone text-primary text-3xl"></i>
                    <div>
                        <h3 class="font-bold text-lg text-[#111418] dark:text-white mb-1">الهاتف</h3>
                        <p class="text-[#60758a] dark:text-gray-400 ltr" dir="ltr">{{ \App\Models\SiteSetting::get('contact_phone', '+966 11 123 4567') }}</p>
                    </div>
                </div>
                <div class="flex gap-4 p-6 rounded-2xl bg-white dark:bg-[#1a202c] border border-[#f0f2f5] dark:border-gray-700">
                    <i class="bi bi-envelope text-primary text-3xl"></i>
                    <div>
                        <h3 class="font-bold text-lg text-[#111418] dark:text-white mb-1">البريد الإلكتروني</h3>
                        <p class="text-[#60758a] dark:text-gray-400">{{ \App\Models\SiteSetting::get('contact_email', 'info@elitehospital.sa') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
