@extends('layouts.app')

@section('title', 'الأطباء والمتخصصون')

@section('content')
<main class="flex-1">
    <section class="section-reveal relative">
        <div class="absolute inset-0 z-0">
            <div class="h-full w-full bg-cover bg-center" style='background-image: linear-gradient(rgba(13, 127, 242, 0.85), rgba(16, 25, 34, 0.8)), url("https://lh3.googleusercontent.com/aida-public/AB6AXuBryBmDrEH8LneTwyTUe-DjOu5pKkXrqXK89IqU7QWxFgUcx2tyeb7pDAuIhcfa6MNxbOqlQTDgJ7wtyjPpd5FfV05WABMnY8AGk2_j-cOUxI-Lvvpp-Vm0bBIaWUPlATgWNcWs2ZV6yXH8UkOXNgMVYHcQvn8JeKnjKiDlDUDZXBQWlnu3DIbus0tgjRQjzJDJyxgm4AyQPRahCHyW6ZKOVpdfL5tuQ8u6awMAwcGcz5ontMrW_r02JkDlqS_11HR7LY-VGnItdWs");'></div>
        </div>
        <div class="relative z-10 px-4 py-16 lg:px-40 lg:py-24">
            <div class="mx-auto max-w-4xl flex flex-col items-center gap-6 text-center">
                <h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em] lg:text-5xl">نخبة من أفضل الأطباء والمتخصصين</h1>
                <p class="text-white/90 text-base font-normal leading-relaxed max-w-2xl lg:text-lg">نقدم لكم رعاية طبية فائقة الجودة على أيدي أمهر الاستشاريين في مختلف التخصصات الطبية لضمان سلامتكم وراحتكم بأحدث التقنيات العالمية.</p>
                <div class="w-full max-w-2xl mt-4">
                    <label class="flex flex-col h-14 w-full lg:h-16 shadow-lg rounded-2xl overflow-hidden">
                        <div class="flex w-full flex-1 items-center bg-white dark:bg-gray-800 rounded-2xl p-1 gap-2">
                            <i class="bi bi-search text-[#60758a] pr-4 text-lg"></i>
                            <input class="flex-1 bg-transparent border-none text-[#111418] dark:text-white placeholder:text-[#60758a] focus:ring-0 text-base" placeholder="ابحث باسم الطبيب أو التخصص..."/>
                            <button class="flex shrink-0 cursor-pointer items-center justify-center rounded-xl h-full px-6 bg-primary text-white text-base font-bold hover:bg-blue-600 transition-colors">بحث</button>
                        </div>
                    </label>
                </div>
            </div>
        </div>
    </section>
    <section class="section-reveal px-4 py-8 lg:px-20 lg:py-12">
        <div class="mx-auto max-w-[1200px]">
            <h2 class="text-2xl font-bold text-[#111418] dark:text-white mb-2">قائمة الأطباء</h2>
            <p class="text-gray-500 text-sm mb-6">{{ $doctors->count() }} طبيب متاح</p>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @forelse($doctors as $doc)
                <div class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg dark:bg-gray-800 border border-transparent hover:border-primary/20">
                    <div class="relative aspect-[4/5] w-full overflow-hidden bg-gray-100">
                        <div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" style="background-image: url('{{ $doc->image ? asset('storage/' . $doc->image) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuA8ZLpCEs5jRfhcCd2fXvnHEfY334Th_CAuuEnvwbYs9OcF4WBQK4YqR6bVXh8nYWPVNT2uLITGNprHOJJ2933YOt8nwOEJQL6a4PKM5AsUwkdV3AD5aPivwOP8_-z1w_1f14PLvbo5I2uVEEaAySoqSa6M24RTe1XtjYTBTNM1xkt2-1vIEwugg35lbnkbV-tpQRXYclI8zDS6ZitdaGhyC0MM-gXBmye-ul4m0SLqXDRNJvJaDSr5MYxEr5u5b3RfBzLZkiqo1fw' }}');"></div>
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                            <div class="flex items-center gap-1 text-white">
                                <i class="bi bi-star-fill text-lg text-yellow-400"></i>
                                <span class="text-sm font-bold">4.9</span>
                                <span class="text-xs text-white/80">(120 تقييم)</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <span class="rounded bg-blue-50 px-2 py-1 text-xs font-semibold text-primary dark:bg-blue-900/30 dark:text-blue-300 mb-2">{{ $doc->specialty_ar }}</span>
                        <h3 class="text-lg font-bold text-[#111418] dark:text-white">{{ $doc->name_ar }}</h3>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $doc->specialty_ar }}</p>
                        <a href="{{ route('booking') }}" class="mt-4 flex-1 rounded-xl bg-primary py-2.5 text-sm font-bold text-white transition-colors hover:bg-blue-600 text-center">حجز موعد</a>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 col-span-full text-center py-12">لا يوجد أطباء معروضون حالياً.</p>
                @endforelse
            </div>
        </div>
    </section>
</main>
@endsection
