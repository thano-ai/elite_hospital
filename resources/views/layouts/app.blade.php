<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <script>
        (function() {
            var stored = localStorage.getItem('theme');
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var isDark = stored === 'dark' || (!stored && prefersDark);
            document.documentElement.classList.toggle('dark', isDark);
        })();
    </script>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'مستشفى النخبة') - مستشفى النخبة</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;family=Noto+Sans+Arabic:wght@400;500;700;900&amp;display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0d7ff2",
                        "primary-dark": "#0b6bcb",
                        "background-light": "#f5f7f8",
                        "background-dark": "#101922",
                        "surface-light": "#ffffff",
                        "surface-dark": "#1c2a36",
                        "text-main": "#111418",
                        "text-main-dark": "#f0f2f5",
                        "text-secondary": "#60758a",
                        "text-secondary-dark": "#9ba8b8",
                    },
                    fontFamily: {
                        "sans": ["Noto Sans Arabic", "Inter", "Noto Sans", "sans-serif"],
                        "display": ["Noto Sans Arabic", "Inter", "Noto Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    @stack('styles')
</head>
<body class="bg-background-light dark:bg-background-dark text-text-main dark:text-text-main-dark font-sans antialiased transition-colors duration-300">
<div class="relative flex min-h-screen w-full flex-col group/design-root overflow-x-hidden">
    @include('partials.header')
    @yield('content')
    @include('partials.footer')
</div>
<script>
(function() {
    function initSectionReveal() {
        var sections = document.querySelectorAll('.section-reveal');
        if (!sections.length) return;
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                }
            });
        }, { rootMargin: '0px 0px -40px 0px', threshold: 0.05 });
        sections.forEach(function(el) { observer.observe(el); });
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSectionReveal);
    } else {
        initSectionReveal();
    }
})();
</script>
@stack('scripts')
</body>
</html>
