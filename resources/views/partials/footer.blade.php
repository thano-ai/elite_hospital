<footer class="bg-gray-50 dark:bg-[#15202b] border-t border-gray-200 dark:border-[#2a3b4d] pt-16 pb-8 transition-colors duration-300">
    <div class="layout-container flex justify-center w-full px-4 md:px-10">
        <div class="flex flex-col max-w-[1280px] w-full gap-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="flex flex-col gap-6">
                    <div class="flex items-center gap-3">
                        <div class="size-8 rounded-xl bg-primary flex items-center justify-center shrink-0" style="border-radius: 0.75rem;">
                            <i class="bi bi-hospital text-white text-2xl"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">مستشفى النخبة</h2>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                        نقدم رعاية صحية متميزة تركز على المريض، مع الالتزام بأعلى معايير الجودة والسلامة العالمية.
                    </p>
                    <div class="flex gap-3">
                        <a class="size-8 rounded-full bg-gray-200 dark:bg-[#2d3748] text-gray-700 dark:text-gray-300 flex items-center justify-center hover:bg-primary hover:text-white transition-colors" href="#" aria-label="فيسبوك"><span class="text-xs font-bold">fb</span></a>
                        <a class="size-8 rounded-full bg-gray-200 dark:bg-[#2d3748] text-gray-700 dark:text-gray-300 flex items-center justify-center hover:bg-primary hover:text-white transition-colors" href="#" aria-label="تويتر"><span class="text-xs font-bold">x</span></a>
                        <a class="size-8 rounded-full bg-gray-200 dark:bg-[#2d3748] text-gray-700 dark:text-gray-300 flex items-center justify-center hover:bg-primary hover:text-white transition-colors" href="#" aria-label="لينكد إن"><span class="text-xs font-bold">in</span></a>
                    </div>
                </div>
                <div class="flex flex-col gap-4">
                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">روابط سريعة</h3>
                    <div class="flex flex-col gap-2">
                        <a class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors text-sm" href="{{ route('home') }}">الرئيسية</a>
                        <a class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors text-sm" href="{{ route('about') }}">من نحن</a>
                        <a class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors text-sm" href="{{ route('doctors') }}">الأطباء</a>
                        <a class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors text-sm" href="{{ route('services') }}">الأقسام الطبية</a>
                        <a class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors text-sm" href="{{ route('blog') }}">أخبار ومدونة</a>
                        <a class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors text-sm" href="{{ route('contact') }}">اتصل بنا</a>
                    </div>
                </div>
                <div class="flex flex-col gap-4">
                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">تواصل معنا</h3>
                    <div class="flex flex-col gap-3">
                        <div class="flex items-start gap-3">
                            <i class="bi bi-geo-alt text-primary mt-1 text-xl"></i>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">{{ \App\Models\SiteSetting::get('contact_address', 'شارع الملك فهد، حي النخيل، الرياض') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bi bi-telephone text-primary text-xl"></i>
                            <p class="text-gray-600 dark:text-gray-400 text-sm ltr" dir="ltr">{{ \App\Models\SiteSetting::get('contact_phone', '+966 11 123 4567') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bi bi-envelope text-primary text-xl"></i>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">{{ \App\Models\SiteSetting::get('contact_email', 'info@elitehospital.sa') }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-4">
                    <h3 class="font-bold text-lg text-gray-900 dark:text-white">موقعنا</h3>
                    <div class="w-full aspect-video rounded-2xl bg-gray-200 dark:bg-[#2d3748] relative overflow-hidden flex items-center justify-center group cursor-pointer border border-gray-300 dark:border-[#4a5568]">
                        <div class="absolute inset-0 bg-cover bg-center opacity-60" data-alt="Map location thumbnail of Riyadh city" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAgQI4GnO4PK-xPHp3dyHg7X5QhXmisw-4gWYCVzsnspTHIxim8cCpl2bE3Gq6I5Bc4JYz8tpqshBb59mXIhcBwfRL4THifgwomYDujnVoIluucC7t0ggIbjUMvYt5458VioNn9aQyVw_WZIF-WLuLOTpZP2iyUimMaSBjCkGZ2_TPBGjnP9pADLgY7O7m7qlbKiiHr9fdzMXZiSN27YiSc_xGZQJBKHUU657wBs4_UpORrJ2R1lZM2kw_t-n-u6h2TX8qhjHTiEME');"></div>
                        <div class="z-10 bg-primary px-3 py-1.5 rounded-xl text-xs font-bold text-white flex items-center gap-1">
                            <i class="bi bi-map text-sm"></i>
                            فتح الخريطة
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-200 dark:border-[#2a3b4d] pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 dark:text-gray-400 text-sm text-center md:text-right">© {{ date('Y') }} مستشفى النخبة. جميع الحقوق محفوظة.</p>
                <div class="flex gap-6">
                    <a class="text-gray-500 dark:text-gray-400 hover:text-primary text-sm transition-colors" href="{{ url('/admin') }}">لوحة الإدارة</a>
                    <a class="text-gray-500 dark:text-gray-400 hover:text-primary text-sm transition-colors" href="#">سياسة الخصوصية</a>
                    <a class="text-gray-500 dark:text-gray-400 hover:text-primary text-sm transition-colors" href="#">الشروط والأحكام</a>
                </div>
            </div>
        </div>
    </div>
</footer>
