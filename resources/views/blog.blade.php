@extends('layouts.app')

@section('title', 'أخبار ومدونة')

@section('content')
<main class="flex-1">
    <!-- Hero Section -->
    <section class="section-reveal relative">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style='background-image: linear-gradient(rgba(13, 127, 242, 0.7) 0%, rgba(16, 25, 34, 0.8) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuDZUvBPr1SHCJuuT-F-YD00jhvvh22RPozhEl5AAJapz1xCkdVjLLR7riHoufdnGezznJVVznlBw5KrtXHii-VnpqdEjFzFq0wIUDeH7sHCA6eKnTSW48sDC4tfquQcYTr21kQ_kbiPYSFkuprSjsyhHUtIUoqf6gHKL2fXGGI-y24ebW7zrmzeJbbUfaoxj2bOLVAljP1hYYjsva-2KZA1l6aoKctCi8iUl1Ec11h0Joay2GtfZESDLHAg3mwsUBY5jwlPygWLFXA");'></div>
        <div class="relative layout-container px-4 md:px-10 py-20 flex justify-center">
            <div class="max-w-[960px] flex flex-col items-center text-center gap-6">
                <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-medium text-white ring-1 ring-inset ring-white/30 backdrop-blur-sm">{{ \App\Models\SiteSetting::get('blog_hero_badge', 'مدونة الصحة والحياة') }}</span>
                <h1 class="text-white text-4xl md:text-6xl font-black leading-tight tracking-[-0.033em]">{{ \App\Models\SiteSetting::get('blog_hero_title', 'بوابة المعرفة الطبية الموثوقة') }}</h1>
                <p class="text-white/90 text-lg md:text-xl font-normal max-w-2xl leading-relaxed">{{ \App\Models\SiteSetting::get('blog_hero_subtitle', 'اكتشف أحدث المقالات الطبية وأخبار المستشفى.') }}</p>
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
                    @php
                        $queryCategory = request('category');
                        $querySort = request('sort', 'recent');
                    @endphp
                    <a href="{{ route('blog', array_filter(['sort' => $querySort === 'recent' ? null : $querySort])) }}" class="flex h-9 shrink-0 items-center justify-center rounded-xl px-5 text-sm font-medium transition-all {{ !$queryCategory ? 'bg-primary text-white shadow-md' : 'bg-[#f0f2f5] dark:bg-[#2d3748] hover:bg-[#e2e8f0] dark:hover:bg-[#4a5568] text-text-main dark:text-[#e2e8f0]' }}">الكل</a>
                    @foreach($categories ?? [] as $cat)
                    <a href="{{ route('blog', array_filter(['category' => $cat, 'sort' => $querySort === 'recent' ? null : $querySort])) }}" class="flex h-9 shrink-0 items-center justify-center rounded-xl px-5 text-sm font-medium transition-all {{ $queryCategory === $cat ? 'bg-primary text-white shadow-md' : 'bg-[#f0f2f5] dark:bg-[#2d3748] hover:bg-[#e2e8f0] dark:hover:bg-[#4a5568] text-text-main dark:text-[#e2e8f0]' }}">{{ $cat }}</a>
                    @endforeach
                </div>
                <div class="flex items-center gap-2 text-sm text-text-secondary dark:text-gray-400 whitespace-nowrap">
                    <i class="bi bi-sort-down-alt text-lg"></i>
                    <span>فرز حسب:</span>
                    <form method="get" action="{{ route('blog') }}" class="inline" id="blog-sort-form">
                        @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}"/>
                        @endif
                        <select name="sort" class="bg-transparent border-none p-0 pr-1 text-text-main dark:text-white font-medium focus:ring-0 cursor-pointer text-sm" onchange="this.form.submit()">
                            <option value="recent" {{ ($sort ?? 'recent') === 'recent' ? 'selected' : '' }}>الأحدث</option>
                            <option value="most_read" {{ ($sort ?? '') === 'most_read' ? 'selected' : '' }}>الأكثر قراءة</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Grid: Main + Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Main Content (Articles) -->
                <div class="section-reveal lg:col-span-8 flex flex-col gap-8">
                    @if($featured)
                    <!-- Featured Article (Horizontal Card) -->
                    <a href="{{ route('blog.show', $featured) }}" class="group flex flex-col md:flex-row items-stretch overflow-hidden rounded-2xl bg-surface-light dark:bg-surface-dark shadow-sm hover:shadow-xl transition-all duration-300 border border-[#f0f2f5] dark:border-[#2a3b4d]">
                        <div class="w-full md:w-2/5 relative h-60 md:h-auto overflow-hidden min-h-[240px]">
                            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105" style="background-image: url('{{ $featured->image ? asset('storage/' . $featured->image) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuDlyPo2Fpex2b_kHcWmyMjTTWs0aAMtpTOcp2sFQZAkQdKzFKeQtbSQgZ3vkWLexgV3b7m1_RlIs3liJpaIIH_0KiUdU3N0qPYsrogtXIYdHGmGe8roe79minVSQL8XTP0VfbEhKytPwwAstYZXhODIiqZjwI49m9et5TmWH2mQa-ZI-UnobG5uIQOLMggLesv7XNvQ89C7z2z5rWELReZzksx9-2qPPyPm1B6miSZAyN188khkO4NIQqbrFRMP42fGP496ULMPjOk' }}');"></div>
                        </div>
                        <div class="flex flex-col justify-center p-6 md:p-8 gap-4 w-full md:w-3/5">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-primary">
                                <span class="size-2 rounded-full bg-primary"></span>
                                <span>{{ $featured->category_ar ?? 'مميز' }}</span>
                            </div>
                            <h3 class="text-2xl font-bold text-text-main dark:text-white leading-tight group-hover:text-primary transition-colors">{{ $featured->title_ar }}</h3>
                            <p class="text-text-secondary dark:text-gray-400 text-sm leading-relaxed line-clamp-3">{{ $featured->excerpt_ar ?? \Str::limit(strip_tags($featured->body_ar), 160) }}</p>
                            <div class="flex items-center justify-between mt-2 pt-4 border-t border-[#f0f2f5] dark:border-[#2a3b4d]">
                                <span class="text-xs text-text-secondary dark:text-gray-500">{{ $featured->author_name ?? '' }} • {{ $featured->published_at?->diffForHumans() }}</span>
                                <span class="text-primary text-sm font-bold flex items-center gap-1 group-hover:gap-2 transition-all">اقرأ المزيد <i class="bi bi-arrow-left text-base rtl:rotate-180"></i></span>
                            </div>
                        </div>
                    </a>
                    @endif

                    <!-- Grid of Article Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($posts as $post)
                        <a href="{{ route('blog.show', $post) }}" class="group flex flex-col rounded-2xl bg-surface-light dark:bg-surface-dark shadow-sm hover:shadow-lg transition-all duration-300 border border-[#f0f2f5] dark:border-[#2a3b4d] overflow-hidden">
                            <div class="h-48 overflow-hidden relative">
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105" style="background-image: url('{{ $post->image ? asset('storage/' . $post->image) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuBw35f80OHNUVS4MymB2Iu0ZFKR3DF3AqjSTxoEplO_3XnMhvJYV05jLRERlfudw4QmpJMDirpMTfsQHpSCOwX8L0XpLW5U0bbLeZRiNd4407e54kCjL0bGgin4-NLViS9Lt7MkB72iYs6bDhc76of7wlR3eMhnjYfrsx2AhWm9Ard6iTt4MpIL2bMKRmSXHS24QYYrsyTIShnLbI8vb6O5VdP6vyUAnfRo5HU9-1LRmtcsJLJ0OL4NWw99SjZ9Qjq7JjrMuDvLB1w' }}');"></div>
                                @if($post->category_ar)
                                <div class="absolute top-3 right-3 bg-white/90 dark:bg-[#1c2a36]/90 backdrop-blur text-primary text-xs font-bold px-2 py-1 rounded-xl">{{ $post->category_ar }}</div>
                                @endif
                            </div>
                            <div class="p-5 flex flex-col gap-3 flex-1">
                                <h4 class="text-lg font-bold text-text-main dark:text-white leading-tight group-hover:text-primary transition-colors">{{ $post->title_ar }}</h4>
                                <p class="text-text-secondary dark:text-gray-400 text-sm leading-normal line-clamp-2">{{ $post->excerpt_ar ?? \Str::limit(strip_tags($post->body_ar), 120) }}</p>
                                <div class="mt-auto pt-3 flex items-center justify-between text-xs text-text-secondary dark:text-gray-500">
                                    <span>{{ $post->author_name ?? '' }}</span>
                                    <span>{{ $post->published_at?->diffForHumans() }}</span>
                                </div>
                            </div>
                        </a>
                        @empty
                        @if(!($featured ?? null))
                        <p class="text-text-secondary col-span-full text-center py-12">لا توجد مقالات منشورة حالياً.</p>
                        @endif
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($posts->hasPages())
                    <nav class="flex justify-center mt-8" aria-label="ترقيم الصفحات">
                        {{ $posts->links() }}
                    </nav>
                    @endif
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
                            @if(session('success'))
                            <p class="text-white/90 text-sm">{{ session('success') }}</p>
                            @endif
                            <form class="flex flex-col gap-3 mt-2" action="{{ route('newsletter.store') }}" method="post">
                                @csrf
                                <input type="hidden" name="redirect" value="{{ url()->current() }}"/>
                                <input class="w-full rounded-xl h-11 px-4 text-[#111418] border-none focus:ring-2 focus:ring-white/50" type="email" name="email" placeholder="البريد الإلكتروني" value="{{ old('email') }}" required/>
                                <button class="w-full rounded-xl h-11 bg-[#101922] text-white font-bold hover:bg-[#1a2633] transition-colors" type="submit">اشتراك الآن</button>
                            </form>
                            @if($errors->any())
                            <p class="text-white/90 text-sm">{{ $errors->first() }}</p>
                            @endif
                            <p class="text-xs text-white/60 mt-2">نحترم خصوصيتك ولا نرسل رسائل مزعجة.</p>
                        </div>
                    </div>

                    <!-- Most Read This Week (real posts from database) -->
                    <div class="bg-surface-light dark:bg-surface-dark rounded-2xl shadow-sm border border-[#f0f2f5] dark:border-[#2a3b4d] p-6">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4 border-b border-[#f0f2f5] dark:border-[#2d3748] pb-3">{{ \App\Models\SiteSetting::get('blog_sidebar_title', 'الأكثر قراءة هذا الأسبوع') }}</h3>
                        <div class="flex flex-col gap-4">
                            @forelse($mostReadPosts ?? [] as $idx => $post)
                            <a href="{{ route('blog.show', $post) }}" class="flex gap-3 group">
                                <span class="text-primary font-black text-xl opacity-50 w-6 shrink-0">{{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <h4 class="text-sm font-bold text-text-main dark:text-white group-hover:text-primary transition-colors leading-snug">{{ $post->title_ar }}</h4>
                                    @if($post->category_ar)<span class="text-xs text-text-secondary dark:text-gray-500 mt-1 block">{{ $post->category_ar }}</span>@endif
                                </div>
                            </a>
                            @empty
                            <p class="text-text-secondary text-sm">لا توجد مقالات بعد.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Topics Cloud -->
                    <div class="bg-surface-light dark:bg-surface-dark rounded-2xl shadow-sm border border-[#f0f2f5] dark:border-[#2a3b4d] p-6">
                        <h3 class="text-lg font-bold text-text-main dark:text-white mb-4 border-b border-[#f0f2f5] dark:border-[#2d3748] pb-3">{{ \App\Models\SiteSetting::get('blog_topics_title', 'مواضيع تهمك') }}</h3>
                        <div class="flex flex-wrap gap-2">
                            @forelse($tags ?? [] as $tag)
                            <a href="{{ route('blog', array_filter(['category' => $tag->name_ar, 'sort' => request('sort')])) }}" class="px-3 py-1.5 rounded-xl bg-[#f0f2f5] dark:bg-[#2d3748] text-xs font-medium text-text-main dark:text-gray-300 hover:bg-[#e2e8f0] dark:hover:bg-[#4a5568] transition-colors">{{ $tag->name_ar }}</a>
                            @empty
                            <p class="text-text-secondary text-sm">لا وسوم.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</main>
@endsection
