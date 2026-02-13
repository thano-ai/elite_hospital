@php
    $defaultMode = filament()->getDefaultThemeMode()->value;
@endphp
<div
    x-data="{
        theme: (() => {
            const s = localStorage.getItem('theme') || @js($defaultMode);
            return s === 'system' ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') : s;
        })()
    }"
    x-init="$watch('theme', (val) => { if (val) $dispatch('theme-changed', val); })"
    class="fi-topbar-theme-switcher flex items-center gap-x-0.5"
>
    <button
        type="button"
        aria-label="{{ __('filament-panels::layout.actions.theme_switcher.light.label') }}"
        x-on:click="theme = 'light'"
        x-bind:class="theme === 'light' ? 'bg-gray-100 dark:bg-white/10 text-primary-500 dark:text-primary-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg outline-none transition"
    >
        <x-filament::icon icon="heroicon-m-sun" class="h-5 w-5" />
    </button>
    <button
        type="button"
        aria-label="{{ __('filament-panels::layout.actions.theme_switcher.dark.label') }}"
        x-on:click="theme = 'dark'"
        x-bind:class="theme === 'dark' ? 'bg-gray-100 dark:bg-white/10 text-primary-500 dark:text-primary-400' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg outline-none transition"
    >
        <x-filament::icon icon="heroicon-m-moon" class="h-5 w-5" />
    </button>
</div>
