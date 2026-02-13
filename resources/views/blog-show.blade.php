@extends('layouts.app')

@section('title', $post->title_ar)

@section('content')
<main class="flex-1">
    <article class="section-reveal max-w-4xl mx-auto px-4 md:px-10 py-12">
        <nav aria-label="مسار" class="mb-6">
            <a href="{{ route('blog') }}" class="text-primary hover:underline text-sm font-medium">المدونة</a>
            <span class="text-text-secondary dark:text-gray-400 mx-2">/</span>
            <span class="text-text-secondary dark:text-gray-400 text-sm">{{ $post->title_ar }}</span>
        </nav>
        @if($post->category_ar)
        <span class="inline-block rounded-xl bg-primary/10 text-primary text-xs font-bold px-3 py-1 mb-4">{{ $post->category_ar }}</span>
        @endif
        <h1 class="text-3xl md:text-4xl font-black text-text-main dark:text-white leading-tight mb-4">{{ $post->title_ar }}</h1>
        <div class="flex items-center gap-3 text-sm text-text-secondary dark:text-gray-400 mb-8">
            @if($post->author_name)<span>{{ $post->author_name }}</span>@endif
            @if($post->published_at)<time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->translatedFormat('l، d F Y') }}</time>@endif
        </div>
        @if($post->image)
        <div class="rounded-2xl overflow-hidden mb-8">
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title_ar }}" class="w-full h-auto object-cover"/>
        </div>
        @endif
        <div class="prose prose-lg max-w-none text-text-main dark:text-gray-300 prose-headings:text-text-main dark:prose-headings:text-white prose-a:text-primary">
            {!! $post->body_ar !!}
        </div>
        <div class="mt-12 pt-8 border-t border-[#e5e7eb] dark:border-[#2a3b4d]">
            <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-primary font-bold hover:underline">
                <i class="bi bi-arrow-right rtl:rotate-180"></i>
                العودة للمدونة
            </a>
        </div>
    </article>
</main>
@endsection
