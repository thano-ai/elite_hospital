<header class="sticky top-0 z-50 flex items-center justify-between whitespace-nowrap border-b border-solid border-[#e5e7eb] dark:border-[#2a3441] bg-white dark:bg-[#1a202c] px-4 md:px-10 py-3">
    <div class="flex items-center gap-8 w-full justify-between lg:justify-start">
        <div class="flex items-center gap-4 text-[#111418] dark:text-white">
            <a href="{{ route('home') }}" class="size-8 text-primary flex items-center justify-center">
                <i class="bi bi-hospital text-3xl"></i>
            </a>
            <h2 class="text-[#111418] dark:text-white text-lg font-bold leading-tight tracking-[-0.015em] hidden sm:block">
                <a href="{{ route('home') }}" class="text-inherit hover:text-primary">مستشفى النخبة</a>
            </h2>
        </div>
        <div class="hidden lg:flex flex-1 justify-center gap-9">
            <a class="{{ request()->routeIs('home') ? 'text-primary font-bold' : 'text-[#111418] dark:text-[#a0aec0] hover:text-primary' }} text-sm font-medium leading-normal transition-colors" href="{{ route('home') }}">الرئيسية</a>
            <a class="{{ request()->routeIs('about') ? 'text-primary font-bold' : 'text-[#111418] dark:text-[#a0aec0] hover:text-primary' }} text-sm font-medium leading-normal transition-colors" href="{{ route('about') }}">من نحن</a>
            <a class="{{ request()->routeIs('services') ? 'text-primary font-bold' : 'text-[#111418] dark:text-[#a0aec0] hover:text-primary' }} text-sm font-medium leading-normal transition-colors" href="{{ route('services') }}">الأقسام</a>
            <a class="{{ request()->routeIs('doctors') ? 'text-primary font-bold' : 'text-[#111418] dark:text-[#a0aec0] hover:text-primary' }} text-sm font-medium leading-normal transition-colors" href="{{ route('doctors') }}">الأطباء</a>
            <a class="{{ request()->routeIs('blog') ? 'text-primary font-bold' : 'text-[#111418] dark:text-[#a0aec0] hover:text-primary' }} text-sm font-medium leading-normal transition-colors" href="{{ route('blog') }}">أخبار ومدونة</a>
            <a class="{{ request()->routeIs('contact') ? 'text-primary font-bold' : 'text-[#111418] dark:text-[#a0aec0] hover:text-primary' }} text-sm font-medium leading-normal transition-colors" href="{{ route('contact') }}">اتصل بنا</a>
        </div>
        <div class="hidden xl:flex items-center ml-4">
            <label class="nav-search-bar flex items-center h-10 rounded-xl bg-[#f0f2f5] dark:bg-[#2d3748] overflow-hidden transition-[width] duration-300 ease-out w-10 cursor-text">
                <span class="flex items-center justify-center size-10 shrink-0 text-[#60758a] dark:text-gray-400 pointer-events-none">
                    <i class="bi bi-search text-[20px]"></i>
                </span>
                <input class="flex-1 min-w-0 h-full border-0 bg-transparent text-[#111418] dark:text-white placeholder:text-[#60758a] dark:placeholder:text-gray-400 text-base text-right pr-2 pl-3 focus:outline-none focus:ring-0" placeholder="بحث..." type="search"/>
            </label>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <button type="button" id="theme-toggle" aria-label="تبديل الوضع الليلي" class="size-10 rounded-xl flex items-center justify-center text-[#111418] dark:text-white hover:bg-[#f0f2f5] dark:hover:bg-[#2d3748] transition-colors">
            <i class="bi bi-moon-stars-fill dark:hidden text-lg"></i>
            <i class="bi bi-sun-fill hidden dark:inline text-lg"></i>
        </button>
        <a href="{{ route('booking') }}" class="hidden lg:flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-xl h-10 px-4 bg-primary hover:bg-primary/90 transition-colors text-white text-sm font-bold leading-normal tracking-[0.015em] text-center">
            <span class="truncate">حجز موعد</span>
        </a>
        <button class="lg:hidden text-[#111418] dark:text-white" type="button" aria-label="فتح القائمة">
            <i class="bi bi-list text-2xl"></i>
        </button>
    </div>
</header>
<script>
(function() {
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;
    btn.addEventListener('click', function() {
        var html = document.documentElement;
        var isDark = html.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
})();
</script>
