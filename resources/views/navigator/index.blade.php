@extends('layouts.app')

@section('title', __('ui.meta_title'))

@section('content')
@php
    $startInResults = $initialRecord !== null;
    $activeLang = $currentLocale ?? app()->getLocale();
    $langOptions = [
        'en' => 'English',
        'ru' => 'Русский',
        'tg' => 'Тоҷикӣ',
    ];
@endphp

<div id="app-shell" data-mode="{{ $startInResults ? 'results' : 'home' }}" data-locale="{{ $activeLang }}" class="min-h-screen flex flex-col">

    {{-- Top Navigation Bar (Google Search Style + Language Switcher) --}}
    <header id="top-header" class="no-print sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-transparent transition-all duration-200 {{ $startInResults ? 'border-gray-200' : '' }}">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex items-center justify-between h-14 sm:h-16 gap-2 sm:gap-3">
                {{-- Left: Compact Brand --}}
                <button
                    type="button"
                    id="brand-home-btn"
                    class="flex items-center gap-2.5 text-left group focus:outline-none shrink-0"
                    title="{{ __('ui.brand_home_title') }}"
                >
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-50 border border-gray-200 group-hover:border-blue-200 transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <circle cx="8" cy="8" r="3" fill="#4285F4"/>
                            <circle cx="16" cy="8" r="3" fill="#EA4335"/>
                            <circle cx="8" cy="16" r="3" fill="#FBBC04"/>
                            <circle cx="16" cy="16" r="3" fill="#34A853"/>
                        </svg>
                    </span>
                    <div class="leading-tight">
                        <span id="header-brand-title" class="font-display text-sm sm:text-base font-bold text-gink group-hover:text-gblue transition {{ $startInResults ? '' : 'hidden sm:inline' }}">
                            {{ __('ui.brand_short') }}
                        </span>
                        <span class="hidden xl:inline-block ml-1.5 rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-gblue">
                            {{ __('ui.smart_city_badge') }}
                        </span>
                    </div>
                </button>

                {{-- Right: Google-style Navigation Tabs + Language Switcher --}}
                <div class="flex items-center gap-1.5 sm:gap-2.5 overflow-x-auto">
                    <nav class="flex items-center gap-1" aria-label="Main navigation">
                        <button
                            type="button"
                            id="nav-search-btn"
                            class="nav-tab inline-flex items-center gap-1.5 rounded-full px-2.5 sm:px-3 py-1.5 text-xs sm:text-sm font-medium text-gblue bg-blue-50/80 transition shrink-0"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <span>{{ __('ui.nav_search') }}</span>
                        </button>

                        <button
                            type="button"
                            id="nav-catalog-btn"
                            class="nav-tab inline-flex items-center gap-1.5 rounded-full px-2.5 sm:px-3 py-1.5 text-xs sm:text-sm font-medium text-gmuted hover:text-gink hover:bg-gray-100 transition shrink-0"
                        >
                            <svg class="h-4 w-4 hidden md:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            <span>{{ __('ui.nav_catalog') }}<span class="hidden lg:inline">{{ __('ui.nav_catalog_suffix') }}</span></span>
                            <span class="inline-flex min-w-[20px] items-center justify-center rounded-full bg-emerald-50 px-1.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                {{ $places->count() }}
                            </span>
                        </button>

                        <button
                            type="button"
                            id="nav-about-btn"
                            class="nav-tab inline-flex items-center gap-1.5 rounded-full px-2.5 sm:px-3 py-1.5 text-xs sm:text-sm font-medium text-gmuted hover:text-gink hover:bg-gray-100 transition shrink-0"
                        >
                            <span>{{ __('ui.nav_about') }}</span>
                        </button>

                        <button
                            type="button"
                            id="nav-history-btn"
                            class="nav-tab inline-flex items-center gap-1.5 rounded-full px-2.5 sm:px-3 py-1.5 text-xs sm:text-sm font-medium text-gmuted hover:text-gink hover:bg-gray-100 transition shrink-0"
                        >
                            <span>{{ __('ui.nav_history') }}<span class="hidden xl:inline">{{ __('ui.nav_history_suffix') }}</span></span>
                            <span id="history-count-badge" class="inline-flex min-w-[20px] items-center justify-center rounded-full bg-gray-100 px-1.5 py-0.5 text-[11px] font-semibold text-gink">
                                {{ $historyItems->count() }}
                            </span>
                        </button>
                    </nav>

                    {{-- Google-style 3-Language Switcher (English default / Русский / Тоҷикӣ) --}}
                    <div class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50/90 p-0.5 shrink-0" role="group" aria-label="Language switcher">
                        @foreach($langOptions as $code => $label)
                            <button
                                type="button"
                                data-switch-lang="{{ $code }}"
                                class="lang-switch-btn rounded-full px-2.5 py-1 text-[11px] sm:text-xs font-semibold transition {{ $activeLang === $code ? 'bg-white text-gblue shadow-xs border border-blue-100' : 'text-gmuted hover:text-gink' }}"
                                aria-pressed="{{ $activeLang === $code ? 'true' : 'false' }}"
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Compact Results-Mode Search Bar --}}
            <div id="results-search-dock" class="{{ $startInResults ? '' : 'hidden' }} pb-3.5 pt-1">
                <form id="results-search-form" class="max-w-3xl">
                    <div class="google-search-box flex items-center gap-2 rounded-3xl bg-white px-4 py-2">
                        <svg class="h-5 w-5 text-gmuted shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <textarea
                            id="results-query-input"
                            rows="1"
                            placeholder="{{ __('ui.search_placeholder_results') }}"
                            class="w-full resize-none bg-transparent py-1 text-sm sm:text-base text-gink placeholder:text-gray-400 focus:outline-none leading-snug max-h-32"
                        >{{ $initialRecord['user_query'] ?? '' }}</textarea>
                        <button
                            type="button"
                            id="results-clear-btn"
                            class="hidden rounded-full p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition shrink-0"
                            title="{{ __('ui.clear_input') }}"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            data-start-voice
                            class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50/70 px-3 py-2 text-xs font-semibold text-gblue hover:bg-blue-100/80 active:scale-[0.98] transition shrink-0"
                            title="{{ __('ui.btn_voice_title') }}"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                            </svg>
                            <span class="hidden md:inline">{{ __('ui.btn_voice_short') }}</span>
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded-full bg-gblue px-4 py-2 text-xs sm:text-sm font-medium text-white hover:bg-blue-700 active:scale-[0.99] transition shrink-0 shadow-sm"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                            </svg>
                            <span class="hidden sm:inline">{{ __('ui.btn_search') }}</span>
                            <span class="sm:hidden">{{ __('ui.btn_search_short') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </header>

    {{-- Warning banner if GEMINI_API_KEY is missing in .env --}}
    @if(!$geminiConfigured)
        <div class="no-print mx-auto w-full max-w-3xl px-4 pt-3">
            <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs sm:text-sm text-amber-900">
                <svg class="h-5 w-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                <div>
                    <strong>{{ __('ui.api_key_missing_title') }}</strong> {{ __('ui.api_key_missing_body') }}
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- MODE A: CENTERED GOOGLE SEARCH HOME VIEW + KHUJAND CATALOG SHOWCASE   --}}
    {{-- ===================================================================== --}}
    <div id="home-view" class="no-print flex-1 flex flex-col {{ $startInResults ? 'hidden' : '' }}">
        <main class="flex-1 flex flex-col justify-center px-4 sm:px-6 pt-10 pb-14 sm:pt-16 sm:pb-20">
            <div class="mx-auto w-full max-w-3xl text-center">
                <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50/80 px-3.5 py-1 text-xs font-medium text-gmuted mb-5">
                    <span class="flex items-center gap-1">
                        <span class="h-2 w-2 rounded-full bg-[#4285F4]"></span>
                        <span class="h-2 w-2 rounded-full bg-[#EA4335]"></span>
                        <span class="h-2 w-2 rounded-full bg-[#FBBC04]"></span>
                        <span class="h-2 w-2 rounded-full bg-[#34A853]"></span>
                    </span>
                    <span>{{ __('ui.hackday_badge') }}</span>
                </div>

                <h1 class="font-display text-3xl sm:text-5xl font-extrabold tracking-tight text-gink leading-[1.15]">
                    {{ __('ui.hero_title_line1') }}
                    <span class="bg-gradient-to-r from-[#4285F4] via-[#1A73E8] to-[#34A853] bg-clip-text text-transparent">
                        {{ __('ui.hero_title_highlight') }}
                    </span>
                </h1>

                <p class="mt-4 mx-auto max-w-2xl text-sm sm:text-base text-gmuted leading-relaxed">
                    {{ __('ui.hero_subtitle') }} <strong class="font-semibold text-gink">Gemini API</strong>
                </p>

                {{-- Main Google Search Box --}}
                <form id="home-search-form" class="mt-8 sm:mt-9">
                    <div class="google-search-box rounded-[28px] bg-white px-4 sm:px-5 py-3 text-left">
                        <div class="flex items-start gap-3">
                            <svg class="h-5 w-5 text-gmuted mt-2.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>

                            <textarea
                                id="home-query-input"
                                rows="2"
                                placeholder="{{ __('ui.search_placeholder_home') }}"
                                class="w-full resize-none bg-transparent py-1.5 text-base sm:text-lg text-gink placeholder:text-gray-400 focus:outline-none leading-relaxed max-h-44"
                            ></textarea>

                            <button
                                type="button"
                                id="home-clear-btn"
                                class="hidden mt-1.5 rounded-full p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition shrink-0"
                                title="{{ __('ui.clear_input') }}"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-2.5">
                            <span class="text-xs text-gmuted hidden md:inline">
                                {{ __('ui.search_lang_hint') }}
                            </span>
                            <span class="text-xs text-gmuted md:hidden">
                                {{ __('ui.search_lang_hint_short') }}
                            </span>

                            <div class="ml-auto flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    data-start-voice
                                    class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50/75 px-4 py-2.5 text-xs sm:text-sm font-semibold text-gblue hover:bg-blue-100/80 active:scale-[0.99] transition"
                                    title="{{ __('ui.btn_voice_title') }}"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                                    </svg>
                                    <span>{{ __('ui.btn_voice') }}</span>
                                </button>

                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-2 rounded-full bg-gblue px-5 sm:px-6 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-blue-700 hover:shadow active:scale-[0.99] transition"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                                    </svg>
                                    <span>{{ __('ui.btn_search') }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                {{-- Home inline validation / error message --}}
                <div id="home-error-box" class="hidden mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-left text-sm text-red-800"></div>

                {{-- 4 Localized Clickable Example Chips --}}
                <div class="mt-7 text-left">
                    <p class="text-xs font-medium uppercase tracking-wider text-gmuted text-center mb-3">
                        {{ __('ui.examples_heading') }}
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($exampleChips as $chip)
                            <button
                                type="button"
                                data-example-query="{{ $chip['query'] }}"
                                class="example-chip google-chip group flex items-start gap-2.5 rounded-2xl border border-gray-200 bg-white px-4 py-3 text-left"
                            >
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-gblue group-hover:bg-gblue group-hover:text-white transition">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                    </svg>
                                </span>
                                <span class="text-xs sm:text-sm text-gink leading-snug">
                                    {{ $chip['query'] }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Quick Recent History Preview on Home --}}
                <div id="home-recent-section" class="mt-7 {{ $historyItems->isEmpty() ? 'hidden' : '' }}">
                    <div class="inline-flex flex-wrap items-center justify-center gap-2 text-xs text-gmuted">
                        <span>{{ __('ui.recent_mysql') }}</span>
                        <div id="home-recent-pills" class="inline-flex flex-wrap items-center justify-center gap-1.5">
                            @foreach($historyItems->take(3) as $item)
                                <button
                                    type="button"
                                    data-open-history-id="{{ $item['id'] }}"
                                    class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs text-gink hover:border-blue-300 hover:bg-blue-50/60 transition max-w-[240px] truncate"
                                    title="{{ $item['user_query'] }}"
                                >
                                    {{ \Illuminate\Support\Str::limit($item['user_query'], 38) }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Quick jump cue to Khujand Catalog --}}
                <div class="mt-8">
                    <button
                        type="button"
                        data-scroll-catalog
                        class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-2 text-xs font-medium text-gmuted hover:text-gblue hover:border-blue-200 shadow-2xs transition"
                    >
                        <span>{{ __('ui.jump_catalog_prefix') }} {{ $places->count() }} {{ __('ui.jump_catalog_suffix') }}</span>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                </div>
            </div>
        </main>

        {{-- Verified Khujand Centers & Clubs Catalog Showcase --}}
        @include('navigator.partials.catalog-section')
    </div>

    {{-- ===================================================================== --}}
    {{-- MODE B: GOOGLE SEARCH RESULTS VIEW                                    --}}
    {{-- ===================================================================== --}}
    <section id="results-view" class="flex-1 bg-[#FAFAFA]/60 {{ $startInResults ? '' : 'hidden' }}">
        <div id="results-wrapper" class="mx-auto max-w-5xl px-4 sm:px-6 py-6 sm:py-8">

            {{-- Google-style Multi-Step Loading Indicator --}}
            <div id="loading-state" class="no-print hidden space-y-6">
                <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gblue opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-gblue"></span>
                            </span>
                            <span id="loading-step-text" class="text-sm sm:text-base font-semibold text-gink">
                                {{ __('ui.loading_steps.0') }}
                            </span>
                        </div>
                        <span class="text-xs font-medium text-gmuted">{{ __('ui.loading_provider') }}</span>
                    </div>

                    <div class="google-progress-track">
                        <div class="google-progress-bar"></div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <div data-loader-step="0" class="loader-pill flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50/70 px-3 py-2 text-xs font-medium text-gblue transition">
                            <span class="h-2 w-2 rounded-full bg-gblue"></span>
                            <span>{{ __('ui.loading_pill_1') }}</span>
                        </div>
                        <div data-loader-step="1" class="loader-pill flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-xs font-medium text-gmuted transition">
                            <span class="h-2 w-2 rounded-full bg-gray-300"></span>
                            <span>{{ __('ui.loading_pill_2') }}</span>
                        </div>
                        <div data-loader-step="2" class="loader-pill flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-xs font-medium text-gmuted transition">
                            <span class="h-2 w-2 rounded-full bg-gray-300"></span>
                            <span>{{ __('ui.loading_pill_3') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Subtle Google-style skeletons --}}
                <div class="space-y-4 animate-pulse">
                    <div class="h-24 rounded-2xl bg-white border border-gray-200/80 p-5">
                        <div class="h-3.5 w-36 rounded bg-blue-100 mb-3"></div>
                        <div class="h-3 w-full rounded bg-gray-100 mb-2"></div>
                        <div class="h-3 w-4/5 rounded bg-gray-100"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="h-56 rounded-2xl bg-white border border-gray-200/80 overflow-hidden">
                            <div class="h-24 bg-gray-100"></div>
                            <div class="p-5 space-y-2.5">
                                <div class="h-4 w-3/4 rounded bg-gray-200"></div>
                                <div class="h-3 w-full rounded bg-gray-100"></div>
                                <div class="h-3 w-2/3 rounded bg-gray-100"></div>
                            </div>
                        </div>
                        <div class="h-56 rounded-2xl bg-white border border-gray-200/80 overflow-hidden">
                            <div class="h-24 bg-gray-100"></div>
                            <div class="p-5 space-y-2.5">
                                <div class="h-4 w-3/4 rounded bg-gray-200"></div>
                                <div class="h-3 w-full rounded bg-gray-100"></div>
                                <div class="h-3 w-2/3 rounded bg-gray-100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Friendly Error Banner --}}
            <div id="results-error-state" class="no-print hidden">
                <div class="rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-gred">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-display text-base font-bold text-gink">{{ __('ui.error_heading') }}</h3>
                            <p id="results-error-message" class="mt-1.5 text-sm text-gray-700 leading-relaxed"></p>
                            <div class="mt-4 flex flex-wrap items-center gap-2.5">
                                <button type="button" id="retry-search-btn" class="rounded-full bg-gblue px-4 py-2 text-xs sm:text-sm font-medium text-white hover:bg-blue-700 transition">
                                    {{ __('ui.btn_retry') }}
                                </button>
                                <button type="button" data-scroll-catalog class="rounded-full border border-gray-300 bg-white px-4 py-2 text-xs sm:text-sm font-medium text-gink hover:bg-gray-50 transition">
                                    {{ __('ui.btn_open_catalog') }}
                                </button>
                                <button type="button" data-open-history class="rounded-full border border-gray-300 bg-white px-4 py-2 text-xs sm:text-sm font-medium text-gink hover:bg-gray-50 transition">
                                    {{ __('ui.btn_open_history') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Structured Gemini Search Results --}}
            <div id="results-content" class="hidden space-y-6">
                {{-- Print-only Header --}}
                <div class="print-only border-b border-gray-300 pb-3 mb-4">
                    <div class="flex items-baseline justify-between">
                        <h1 class="text-xl font-bold text-gray-900">{{ __('ui.footer_brand') }}</h1>
                        <span class="text-xs text-gray-500">{{ __('ui.print_header_sub') }}</span>
                    </div>
                    <p id="print-query-text" class="mt-1 text-sm text-gray-700"></p>
                </div>

                {{-- Meta + Action Toolbar --}}
                <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-gmuted">
                        <span id="result-age-badge" class="hidden inline-flex items-center gap-1 rounded-full bg-blue-50 border border-blue-100 px-2.5 py-1 font-medium text-gblue"></span>
                        <span id="result-saved-badge" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-1 font-medium text-emerald-700">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span id="result-saved-text">{{ __('ui.saved_mysql') }}</span>
                        </span>
                        <span id="result-date-text" class="text-xs text-gmuted"></span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            id="copy-plan-btn"
                            class="inline-flex items-center gap-1.5 rounded-full border border-gray-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-medium text-gink hover:bg-gray-50 hover:border-gblue transition shadow-xs"
                        >
                            <svg class="h-4 w-4 text-gblue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                            </svg>
                            <span id="copy-plan-label">{{ __('ui.btn_copy_plan') }}</span>
                        </button>

                        <button
                            type="button"
                            id="print-plan-btn"
                            class="inline-flex items-center gap-1.5 rounded-full border border-gray-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-medium text-gink hover:bg-gray-50 hover:border-gray-400 transition shadow-xs"
                        >
                            <svg class="h-4 w-4 text-gmuted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                            </svg>
                            <span>{{ __('ui.btn_print_pdf') }}</span>
                        </button>
                    </div>
                </div>

                {{-- 1. Google AI Overview Style Summary + Gemini Voice Player --}}
                <article class="print-card rounded-2xl border border-blue-200/80 bg-gradient-to-br from-[#EEF4FF] via-[#F7FAFF] to-white p-5 sm:p-6 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-gblue">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                            </svg>
                            <span>{{ __('ui.summary_heading') }}</span>
                        </div>
                        <span id="result-lang-badge" class="hidden inline-flex items-center rounded-full bg-white border border-blue-100 px-2.5 py-0.5 text-[11px] font-semibold text-gblue"></span>
                    </div>
                    <p id="result-summary" class="text-base sm:text-[17px] leading-relaxed text-gink font-medium"></p>

                    {{-- Gemini TTS Audio Bar --}}
                    <div class="no-print mt-4 pt-3.5 border-t border-blue-100/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                id="gemini-speak-btn"
                                class="inline-flex items-center gap-2 rounded-full bg-gblue px-4 py-2 text-xs sm:text-sm font-semibold text-white shadow-xs hover:bg-blue-700 active:scale-[0.99] transition disabled:opacity-60"
                            >
                                <svg id="gemini-speak-icon" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                                </svg>
                                <span id="gemini-speak-label">{{ __('ui.btn_speak_gemini') }}</span>
                            </button>

                            <button
                                type="button"
                                id="gemini-stop-audio-btn"
                                class="hidden inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-gred hover:bg-red-100 transition"
                            >
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <rect x="6" y="6" width="12" height="12" rx="2" />
                                </svg>
                                <span>{{ __('ui.btn_stop') }}</span>
                            </button>

                            <select
                                id="gemini-voice-select"
                                title="Gemini TTS Voice"
                                class="rounded-full border border-blue-200 bg-white px-3 py-1.5 text-xs font-medium text-gink focus:border-gblue focus:outline-none"
                            >
                                <option value="Aoede" {{ $geminiTtsVoice === 'Aoede' ? 'selected' : '' }}>{{ __('ui.voice_label_prefix') }} Aoede</option>
                                <option value="Puck" {{ $geminiTtsVoice === 'Puck' ? 'selected' : '' }}>{{ __('ui.voice_label_prefix') }} Puck</option>
                                <option value="Kore" {{ $geminiTtsVoice === 'Kore' ? 'selected' : '' }}>{{ __('ui.voice_label_prefix') }} Kore</option>
                            </select>
                        </div>

                        <label class="inline-flex items-center gap-2 cursor-pointer select-none text-xs text-gmuted">
                            <input
                                type="checkbox"
                                id="auto-speak-toggle"
                                checked
                                class="h-4 w-4 rounded border-gray-300 text-gblue focus:ring-gblue"
                            >
                            <span>{{ __('ui.auto_speak_label') }}</span>
                        </label>
                    </div>

                    {{-- HTML5 Audio Player --}}
                    <div id="gemini-audio-wrap" class="no-print hidden mt-3 rounded-xl border border-blue-100 bg-white/90 px-3.5 py-2.5 flex flex-col sm:flex-row sm:items-center gap-2.5">
                        <span id="gemini-audio-meta" class="text-[11px] font-semibold text-gblue shrink-0">{{ __('ui.gemini_audio_badge') }}</span>
                        <audio id="gemini-audio-player" controls class="w-full h-9"></audio>
                    </div>
                </article>

                {{-- 2. Recommended Activities --}}
                <section class="print-section">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                        <h2 class="font-display text-lg font-bold text-gink flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-50 text-gblue text-sm">1</span>
                            {{ __('ui.section_activities') }}
                        </h2>
                        <span id="activities-count-label" class="text-xs text-gmuted"></span>
                    </div>
                    <div id="result-activities-grid" class="grid grid-cols-1 md:grid-cols-2 gap-5"></div>
                </section>

                {{-- 3. Balanced Weekly Plan --}}
                <section class="print-section">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                        <h2 class="font-display text-lg font-bold text-gink flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 text-sm">2</span>
                            {{ __('ui.section_weekly') }}
                        </h2>
                        <span class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-full px-2.5 py-0.5 font-medium">
                            {{ __('ui.weekly_badge') }}
                        </span>
                    </div>
                    <div class="print-card overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xs">
                        <div id="result-weekly-plan" class="divide-y divide-gray-100"></div>
                    </div>
                </section>

                {{-- 4 & 5. Safety Questions & Preparation Checklist --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <section class="print-card rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-xs">
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <div>
                                <h2 class="font-display text-base sm:text-lg font-bold text-gink flex items-center gap-2">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-red-50 text-gred text-sm">3</span>
                                    {{ __('ui.section_safety') }}
                                </h2>
                                <p class="text-xs text-gmuted mt-1">{{ __('ui.section_safety_sub') }}</p>
                            </div>
                            <span id="safety-progress" class="no-print shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-semibold text-gmuted">
                                0 / 5
                            </span>
                        </div>
                        <ul id="result-safety-list" class="space-y-2.5"></ul>
                    </section>

                    <section class="print-card rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-xs">
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <div>
                                <h2 class="font-display text-base sm:text-lg font-bold text-gink flex items-center gap-2">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700 text-sm">4</span>
                                    {{ __('ui.section_prep') }}
                                </h2>
                                <p class="text-xs text-gmuted mt-1">{{ __('ui.section_prep_sub') }}</p>
                            </div>
                            <span id="prep-progress" class="no-print shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-semibold text-gmuted">
                                0 / 5
                            </span>
                        </div>
                        <ul id="result-prep-list" class="space-y-2.5"></ul>
                    </section>
                </div>

                {{-- Quick link back to full Khujand Catalog --}}
                <div class="no-print pt-2 text-center">
                    <button
                        type="button"
                        data-scroll-catalog
                        class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-5 py-2.5 text-xs sm:text-sm font-medium text-gink hover:border-gblue hover:text-gblue transition shadow-2xs"
                    >
                        <svg class="h-4 w-4 text-gblue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <span>{{ __('ui.btn_view_full_catalog') }} ({{ $places->count() }})</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Minimal Google-style Footer --}}
    <footer class="no-print border-t border-gray-100 bg-white">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gmuted">
            <div>
                <strong class="font-medium text-gink">{{ __('ui.footer_brand') }}</strong>
                · {{ __('ui.footer_meta') }}
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <button type="button" data-scroll-catalog class="hover:text-gblue hover:underline transition">{{ __('ui.nav_catalog') }}</button>
                <button type="button" data-open-about class="hover:text-gblue hover:underline transition">{{ __('ui.nav_about') }}</button>
                <button type="button" data-open-history class="hover:text-gblue hover:underline transition">{{ __('ui.nav_history') }}</button>
                <span class="hidden sm:inline text-gray-400">Laravel + MySQL + Gemini API</span>
            </div>
        </div>
    </footer>
</div>

{{-- Voice Recording Modal --}}
<div id="voice-recorder-modal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-black/45 backdrop-blur-[2px] p-4" role="dialog" aria-modal="true" aria-labelledby="voice-modal-title">
    <div class="w-full max-w-md rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-gray-100 text-center">
        <div class="mx-auto mb-4 relative flex h-20 w-20 items-center justify-center">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-35"></span>
            <span class="relative flex h-16 w-16 items-center justify-center rounded-full bg-gred text-white shadow-lg">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                </svg>
            </span>
        </div>

        <h3 id="voice-modal-title" class="font-display text-lg font-bold text-gink">{{ __('ui.voice_modal_title') }}</h3>
        <p class="mt-1 text-xs sm:text-sm text-gmuted">{{ __('ui.voice_modal_sub') }}</p>

        <div class="mt-5 flex items-center justify-center gap-4">
            <div class="flex items-center gap-1 h-7" aria-hidden="true">
                <span class="voice-bar w-1 h-5 rounded-full bg-[#4285F4]" style="animation-delay:0ms"></span>
                <span class="voice-bar w-1 h-7 rounded-full bg-[#EA4335]" style="animation-delay:150ms"></span>
                <span class="voice-bar w-1 h-6 rounded-full bg-[#FBBC04]" style="animation-delay:300ms"></span>
                <span class="voice-bar w-1 h-7 rounded-full bg-[#34A853]" style="animation-delay:450ms"></span>
                <span class="voice-bar w-1 h-5 rounded-full bg-[#4285F4]" style="animation-delay:600ms"></span>
            </div>
            <span id="voice-timer" class="font-mono text-lg font-bold text-gink tabular-nums">00:00</span>
        </div>

        <p class="mt-3 text-[11px] text-gmuted">{{ __('ui.voice_modal_example') }}</p>

        <div class="mt-6 flex items-center justify-center gap-3">
            <button
                type="button"
                id="voice-cancel-btn"
                class="rounded-full border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gink hover:bg-gray-50 transition"
            >
                {{ __('ui.voice_cancel') }}
            </button>
            <button
                type="button"
                id="voice-stop-send-btn"
                class="inline-flex items-center gap-2 rounded-full bg-gblue px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 active:scale-[0.98] transition"
            >
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                    <rect x="6" y="6" width="12" height="12" rx="2" />
                </svg>
                <span>{{ __('ui.voice_stop_send') }}</span>
            </button>
        </div>
    </div>
</div>

{{-- Toast notification --}}
<div id="toast-notification" class="no-print fixed bottom-5 left-1/2 -translate-x-1/2 z-50 hidden items-center gap-2 rounded-full bg-gink px-5 py-2.5 text-sm font-medium text-white shadow-lg">
    <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
    </svg>
    <span id="toast-text"></span>
</div>

@include('navigator.partials.about-modal')
@include('navigator.partials.history-drawer')
@endsection

@push('scripts')
<script>
(() => {
    const CONFIG = {
        locale: @json($activeLang),
        i18n: @json($i18n),
        localeSwitchBaseUrl: @json(url('/locale')),
        searchUrl: @json(route('navigator.search')),
        searchVoiceUrl: @json(route('navigator.search-voice')),
        speakUrl: @json(route('navigator.speak')),
        historyUrl: @json(route('navigator.history')),
        historyShowBaseUrl: @json(url('/history')),
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        initialRecord: @json($initialRecord),
        initialHistory: @json($historyItems),
        places: @json($places),
    };

    // Keep localStorage aligned with server-active locale
    try {
        localStorage.setItem('khujand_nav_lang', CONFIG.locale);
    } catch (e) {}

    function t(key, params = {}) {
        let value = CONFIG.i18n?.[key];
        if (typeof value !== 'string') return key;
        Object.entries(params).forEach(([k, v]) => {
            value = value.replace(new RegExp(`:${k}`, 'g'), String(v));
        });
        return value;
    }

    const CATEGORY_LABELS = CONFIG.i18n?.categories || {};
    function translateCategory(dbCat) {
        return CATEGORY_LABELS[dbCat] || dbCat || '';
    }

    const state = {
        mode: CONFIG.initialRecord ? 'results' : 'home',
        isLoading: false,
        lastQuery: CONFIG.initialRecord?.user_query || '',
        currentRecord: CONFIG.initialRecord || null,
        historyItems: Array.isArray(CONFIG.initialHistory) ? CONFIG.initialHistory : [],
        places: Array.isArray(CONFIG.places) ? CONFIG.places : [],
        activeCatalogCategory: 'all',
        activeCatalogAge: 'all',
        catalogPageSize: 12,
        catalogVisibleLimit: 12,
        loaderInterval: null,
        mediaRecorder: null,
        mediaStream: null,
        audioChunks: [],
        recordingMimeType: 'audio/webm',
        recordingTimerInterval: null,
        recordingSeconds: 0,
        shouldSendRecording: false,
        isSpeakingLoading: false,
        audioCache: new Map(),
    };

    const LOADING_STEPS = Array.isArray(CONFIG.i18n?.loading_steps)
        ? CONFIG.i18n.loading_steps
        : ['Analyzing...', 'Building schedule...', 'Preparing checklist...'];

    const VOICE_LOADING_STEPS = Array.isArray(CONFIG.i18n?.voice_loading_steps)
        ? CONFIG.i18n.voice_loading_steps
        : LOADING_STEPS;

    const LANGUAGE_LABELS = CONFIG.i18n?.lang_badge || {
        en: 'Language: English',
        ru: 'Язык: Русский',
        tg: 'Забон: Тоҷикӣ',
    };

    // =========================================================================
    // Custom Bespoke SVG Illustrations per Direction (Zero broken images!)
    // =========================================================================
    const ILLUSTRATIONS = {
        robotics: {
            bg: 'from-blue-50 via-indigo-50/70 to-sky-50',
            badgeBg: 'bg-blue-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="204" cy="24" r="36" fill="#DBEAFE" fill-opacity="0.7"/><circle cx="32" cy="90" r="30" fill="#E0E7FF" fill-opacity="0.75"/><rect x="86" y="24" width="68" height="48" rx="14" fill="#FFFFFF" stroke="#1A73E8" stroke-width="2.5"/><line x1="120" y1="12" x2="120" y2="24" stroke="#1A73E8" stroke-width="2.5" stroke-linecap="round"/><circle cx="120" cy="10" r="4" fill="#EA4335"/><circle cx="105" cy="46" r="6" fill="#4285F4"/><circle cx="135" cy="46" r="6" fill="#34A853"/><rect x="106" y="59" width="28" height="4.5" rx="2.25" fill="#FBBC04"/><rect x="74" y="38" width="12" height="20" rx="5" fill="#93C5FD"/><rect x="154" y="38" width="12" height="20" rx="5" fill="#93C5FD"/><path d="M98 78H142L148 92H92L98 78Z" fill="#E8F0FE" stroke="#1A73E8" stroke-width="2"/></svg>`,
        },
        it: {
            bg: 'from-indigo-50 via-blue-50/70 to-cyan-50',
            badgeBg: 'bg-indigo-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="206" cy="82" r="34" fill="#E0E7FF" fill-opacity="0.7"/><circle cx="38" cy="24" r="24" fill="#CFFAFE" fill-opacity="0.75"/><rect x="64" y="16" width="112" height="66" rx="10" fill="#FFFFFF" stroke="#4F46E5" stroke-width="2.5"/><path d="M64 30H176" stroke="#E0E7FF" stroke-width="2"/><circle cx="76" cy="23" r="2.5" fill="#EA4335"/><circle cx="85" cy="23" r="2.5" fill="#FBBC04"/><circle cx="94" cy="23" r="2.5" fill="#34A853"/><path d="M96 46L86 55L96 64" stroke="#1A73E8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M144 46L154 55L144 64" stroke="#1A73E8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M126 42L114 68" stroke="#34A853" stroke-width="3" stroke-linecap="round"/><path d="M52 86H188" stroke="#4F46E5" stroke-width="4" stroke-linecap="round"/></svg>`,
        },
        languages: {
            bg: 'from-violet-50 via-purple-50/70 to-blue-50',
            badgeBg: 'bg-violet-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="42" cy="76" r="28" fill="#EDE9FE" fill-opacity="0.8"/><circle cx="204" cy="24" r="30" fill="#DBEAFE" fill-opacity="0.7"/><rect x="54" y="18" width="76" height="46" rx="14" fill="#FFFFFF" stroke="#7C3AED" stroke-width="2.5"/><path d="M72 64L64 76L86 64" fill="#FFFFFF" stroke="#7C3AED" stroke-width="2.5" stroke-linejoin="round"/><text x="92" y="47" text-anchor="middle" fill="#7C3AED" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="18">ABC</text><rect x="116" y="40" width="72" height="42" rx="14" fill="#EEF2FF" stroke="#1A73E8" stroke-width="2.5"/><path d="M168 82L176 92L156 82" fill="#EEF2FF" stroke="#1A73E8" stroke-width="2.5" stroke-linejoin="round"/><text x="152" y="66" text-anchor="middle" fill="#1A73E8" font-family="Plus Jakarta Sans, sans-serif" font-weight="700" font-size="14">Hello!</text></svg>`,
        },
        clubs: {
            bg: 'from-sky-50 via-blue-50/70 to-emerald-50',
            badgeBg: 'bg-sky-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="198" cy="28" r="32" fill="#BAE6FD" fill-opacity="0.55"/><circle cx="40" cy="80" r="28" fill="#D1FAE5" fill-opacity="0.65"/><circle cx="120" cy="48" r="28" fill="#FFFFFF" stroke="#0284C7" stroke-width="2.5"/><ellipse cx="120" cy="48" rx="12" ry="28" stroke="#38BDF8" stroke-width="2"/><line x1="92" y1="48" x2="148" y2="48" stroke="#38BDF8" stroke-width="2"/><circle cx="72" cy="36" r="8" fill="#FBBC04"/><circle cx="168" cy="64" r="9" fill="#34A853"/></svg>`,
        },
        swimming: {
            bg: 'from-cyan-50 via-sky-50/70 to-teal-50',
            badgeBg: 'bg-cyan-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="196" cy="24" r="22" fill="#FEF08A" fill-opacity="0.85"/><circle cx="116" cy="36" r="10" fill="#0891B2"/><path d="M84 54C96 42 114 44 134 50L152 40" stroke="#0284C7" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M24 68C40 58 56 78 72 68C88 58 104 78 120 68C136 58 152 78 168 68C184 58 200 78 216 68" stroke="#06B6D4" stroke-width="3.5" stroke-linecap="round"/><path d="M32 82C48 72 64 92 80 82C96 72 112 92 128 82C144 72 160 92 176 82C192 72 208 92 224 82" stroke="#38BDF8" stroke-width="3" stroke-linecap="round" stroke-opacity="0.75"/></svg>`,
        },
        sport: {
            bg: 'from-emerald-50 via-green-50/70 to-lime-50',
            badgeBg: 'bg-emerald-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="204" cy="26" r="32" fill="#D1FAE5" fill-opacity="0.8"/><circle cx="38" cy="82" r="28" fill="#ECFCCB" fill-opacity="0.8"/><circle cx="120" cy="52" r="28" fill="#FFFFFF" stroke="#059669" stroke-width="2.5"/><polygon points="120,38 131,46 127,59 113,59 109,46" fill="#10B981"/><path d="M56 36H74M50 48H70M58 60H74" stroke="#34D399" stroke-width="3" stroke-linecap="round"/></svg>`,
        },
        art: {
            bg: 'from-amber-50 via-orange-50/70 to-rose-50',
            badgeBg: 'bg-amber-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="202" cy="76" r="34" fill="#FDE68A" fill-opacity="0.6"/><circle cx="42" cy="24" r="24" fill="#FECDD3" fill-opacity="0.65"/><path d="M118 20C88 20 68 38 68 58C68 74 82 86 100 86C108 86 112 81 112 75C112 71 115 68 120 68H132C150 68 164 56 164 42C164 29 144 20 118 20Z" fill="#FFFFFF" stroke="#D97706" stroke-width="2.5"/><circle cx="94" cy="46" r="6" fill="#EA4335"/><circle cx="114" cy="36" r="6" fill="#FBBC04"/><circle cx="136" cy="40" r="6" fill="#34A853"/><circle cx="144" cy="54" r="5" fill="#4285F4"/><path d="M168 74L192 32" stroke="#D97706" stroke-width="4" stroke-linecap="round"/></svg>`,
        },
        chess: {
            bg: 'from-slate-50 via-purple-50/50 to-amber-50/60',
            badgeBg: 'bg-purple-700',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="52" y="68" width="136" height="18" rx="4" fill="#FFFFFF" stroke="#6D28D9" stroke-width="2"/><rect x="64" y="68" width="22" height="18" fill="#EDE9FE"/><rect x="108" y="68" width="22" height="18" fill="#EDE9FE"/><rect x="152" y="68" width="22" height="18" fill="#EDE9FE"/><path d="M104 68L108 42C102 38 102 28 112 22L120 18L128 24C135 30 134 40 128 45L136 68H104Z" fill="#FFFFFF" stroke="#6D28D9" stroke-width="2.5" stroke-linejoin="round"/><circle cx="117" cy="31" r="2.5" fill="#6D28D9"/></svg>`,
        },
        education: {
            bg: 'from-blue-50 via-slate-50 to-emerald-50/60',
            badgeBg: 'bg-blue-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="198" cy="24" r="30" fill="#DBEAFE" fill-opacity="0.7"/><circle cx="44" cy="82" r="26" fill="#D1FAE5" fill-opacity="0.7"/><path d="M64 42L120 20L176 42L120 64L64 42Z" fill="#FFFFFF" stroke="#1A73E8" stroke-width="2.5" stroke-linejoin="round"/><path d="M84 50V70C84 76 100 82 120 82C140 82 156 76 156 70V50" fill="#E8F0FE" stroke="#1A73E8" stroke-width="2.5" stroke-linejoin="round"/></svg>`,
        },
        exams: {
            bg: 'from-blue-50 via-indigo-50/60 to-amber-50/50',
            badgeBg: 'bg-blue-700',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="200" cy="26" r="28" fill="#FEF3C7" fill-opacity="0.75"/><rect x="74" y="16" width="84" height="72" rx="10" fill="#FFFFFF" stroke="#1D4ED8" stroke-width="2.5"/><path d="M90 36L96 42L108 30" stroke="#34A853" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><line x1="116" y1="36" x2="144" y2="36" stroke="#93C5FD" stroke-width="3" stroke-linecap="round"/><path d="M90 54L96 60L108 48" stroke="#34A853" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><circle cx="164" cy="64" r="18" fill="#FEF3C7" stroke="#D97706" stroke-width="2.5"/><text x="164" y="69" text-anchor="middle" fill="#B45309" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="13">A+</text></svg>`,
        },
        memory: {
            bg: 'from-fuchsia-50 via-purple-50/60 to-sky-50/60',
            badgeBg: 'bg-purple-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="68" y="24" width="104" height="58" rx="12" fill="#FFFFFF" stroke="#9333EA" stroke-width="2.5"/><line x1="80" y1="42" x2="160" y2="42" stroke="#D8B4FE" stroke-width="2"/><line x1="80" y1="62" x2="160" y2="62" stroke="#D8B4FE" stroke-width="2"/><circle cx="96" cy="42" r="6" fill="#4285F4"/><circle cx="114" cy="42" r="6" fill="#EA4335"/><circle cx="144" cy="42" r="6" fill="#FBBC04"/><circle cx="102" cy="62" r="6" fill="#34A853"/><circle cx="132" cy="62" r="6" fill="#9333EA"/></svg>`,
        },
        music: {
            bg: 'from-rose-50 via-pink-50/70 to-amber-50/60',
            badgeBg: 'bg-rose-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="202" cy="26" r="28" fill="#FFE4E6" fill-opacity="0.8"/><path d="M98 72V28L154 20V64" stroke="#E11D48" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M98 38L154 30" stroke="#FB7185" stroke-width="3"/><ellipse cx="88" cy="72" rx="11" ry="8" fill="#E11D48"/><ellipse cx="144" cy="64" rx="11" ry="8" fill="#1A73E8"/></svg>`,
        },
        nature: {
            bg: 'from-emerald-50 via-teal-50/70 to-lime-50',
            badgeBg: 'bg-green-700',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="192" cy="24" r="16" fill="#FDE047" fill-opacity="0.85"/><path d="M24 88L78 36L124 88H24Z" fill="#DCFCE7" stroke="#15803D" stroke-width="2" stroke-linejoin="round"/><path d="M96 88L148 30L208 88H96Z" fill="#BBF7D0" stroke="#15803D" stroke-width="2.5" stroke-linejoin="round"/><path d="M120 76C120 56 136 44 152 44C152 60 140 76 120 76Z" fill="#22C55E" stroke="#15803D" stroke-width="2"/></svg>`,
        },
        crafts: {
            bg: 'from-orange-50 via-amber-50/70 to-rose-50/60',
            badgeBg: 'bg-orange-600',
            svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="120" cy="52" r="28" fill="#FFFFFF" stroke="#EA580C" stroke-width="2.5"/><circle cx="120" cy="52" r="18" stroke="#FB923C" stroke-width="2" stroke-dasharray="4 3"/><path d="M108 52L120 40L132 52L120 64L108 52Z" fill="#FDE68A" stroke="#EA580C" stroke-width="2"/><circle cx="120" cy="52" r="4" fill="#EA4335"/></svg>`,
        },
    };

    function getIllustration(key) {
        return ILLUSTRATIONS[key] || ILLUSTRATIONS.education;
    }

    function guessIllustrationKey(text) {
        const lower = (text || '').toLowerCase();
        if (lower.includes('робот') || lower.includes('robot') || lower.includes('lego') || lower.includes('stem')) return 'robotics';
        if (lower.includes('it') || lower.includes('програм') || lower.includes('program') || lower.includes('python')) return 'it';
        if (lower.includes('экзамен') || lower.includes('exam') || lower.includes('нцт') || lower.includes('ielts')) return 'exams';
        if (lower.includes('ментальн') || lower.includes('mental') || lower.includes('memory') || lower.includes('памят')) return 'memory';
        if (lower.includes('музык') || lower.includes('music') || lower.includes('танц') || lower.includes('dance') || lower.includes('театр') || lower.includes('theater')) return 'music';
        if (lower.includes('природ') || lower.includes('nature') || lower.includes('eco') || lower.includes('эколог')) return 'nature';
        if (lower.includes('шить') || lower.includes('sew') || lower.includes('craft') || lower.includes('кулинар') || lower.includes('culinar')) return 'crafts';
        if (lower.includes('плав') || lower.includes('swim') || lower.includes('бассейн') || lower.includes('pool')) return 'swimming';
        if (lower.includes('шахм') || lower.includes('chess') || lower.includes('настольн') || lower.includes('board')) return 'chess';
        if (lower.includes('рисов') || lower.includes('draw') || lower.includes('art') || lower.includes('творч')) return 'art';
        if (lower.includes('язык') || lower.includes('lang') || lower.includes('англ') || lower.includes('english')) return 'languages';
        if (lower.includes('клуб') || lower.includes('club') || lower.includes('american')) return 'clubs';
        if (lower.includes('футбол') || lower.includes('football') || lower.includes('sport') || lower.includes('спорт') || lower.includes('гимн')) return 'sport';
        return 'education';
    }

    function renderLogoBadge(logoUrl, initials, illustrationKey) {
        const ill = getIllustration(illustrationKey);
        const safeInitials = escapeHtml(initials || 'KH');

        if (logoUrl) {
            return `
                <div class="relative h-11 w-11 shrink-0 rounded-xl bg-white border border-gray-200 shadow-sm flex items-center justify-center overflow-hidden">
                    <img
                        src="${escapeHtml(logoUrl)}"
                        alt="${safeInitials}"
                        loading="lazy"
                        class="h-7 w-7 object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <span style="display:none" class="h-full w-full items-center justify-center font-display text-xs font-extrabold text-white ${ill.badgeBg}">
                        ${safeInitials}
                    </span>
                </div>
            `;
        }

        return `
            <div class="relative h-11 w-11 shrink-0 rounded-xl border border-white/80 shadow-sm flex items-center justify-center font-display text-xs font-extrabold text-white ${ill.badgeBg}">
                ${safeInitials}
            </div>
        `;
    }

    // DOM Elements
    const appShell = document.getElementById('app-shell');
    const topHeader = document.getElementById('top-header');
    const headerBrandTitle = document.getElementById('header-brand-title');
    const homeView = document.getElementById('home-view');
    const resultsView = document.getElementById('results-view');
    const resultsSearchDock = document.getElementById('results-search-dock');

    const homeForm = document.getElementById('home-search-form');
    const homeInput = document.getElementById('home-query-input');
    const homeClearBtn = document.getElementById('home-clear-btn');
    const homeErrorBox = document.getElementById('home-error-box');
    const homeRecentSection = document.getElementById('home-recent-section');
    const homeRecentPills = document.getElementById('home-recent-pills');

    const resultsForm = document.getElementById('results-search-form');
    const resultsInput = document.getElementById('results-query-input');
    const resultsClearBtn = document.getElementById('results-clear-btn');

    const catalogSection = document.getElementById('catalog-section');
    const catalogGrid = document.getElementById('catalog-grid');
    const catalogEmpty = document.getElementById('catalog-empty');
    const catalogSearchInput = document.getElementById('catalog-search-input');
    const catalogAgeFilter = document.getElementById('catalog-age-filter');
    const catalogStatusText = document.getElementById('catalog-status-text');
    const catalogQuickToggleBtn = document.getElementById('catalog-quick-toggle-btn');
    const catalogPaginationBar = document.getElementById('catalog-pagination-bar');
    const catalogLoadMoreBtn = document.getElementById('catalog-load-more-btn');
    const catalogShowAllBtn = document.getElementById('catalog-show-all-btn');
    const catalogCollapseBtn = document.getElementById('catalog-collapse-btn');

    const loadingState = document.getElementById('loading-state');
    const loadingStepText = document.getElementById('loading-step-text');
    const resultsErrorState = document.getElementById('results-error-state');
    const resultsErrorMessage = document.getElementById('results-error-message');
    const resultsContent = document.getElementById('results-content');

    const resultAgeBadge = document.getElementById('result-age-badge');
    const resultLangBadge = document.getElementById('result-lang-badge');
    const resultSavedText = document.getElementById('result-saved-text');
    const resultDateText = document.getElementById('result-date-text');
    const printQueryText = document.getElementById('print-query-text');
    const resultSummary = document.getElementById('result-summary');

    const voiceRecorderModal = document.getElementById('voice-recorder-modal');
    const voiceTimerEl = document.getElementById('voice-timer');
    const voiceStopSendBtn = document.getElementById('voice-stop-send-btn');
    const voiceCancelBtn = document.getElementById('voice-cancel-btn');
    const geminiSpeakBtn = document.getElementById('gemini-speak-btn');
    const geminiSpeakLabel = document.getElementById('gemini-speak-label');
    const geminiStopAudioBtn = document.getElementById('gemini-stop-audio-btn');
    const geminiVoiceSelect = document.getElementById('gemini-voice-select');
    const autoSpeakToggle = document.getElementById('auto-speak-toggle');
    const geminiAudioWrap = document.getElementById('gemini-audio-wrap');
    const geminiAudioMeta = document.getElementById('gemini-audio-meta');
    const geminiAudioPlayer = document.getElementById('gemini-audio-player');

    const activitiesCountLabel = document.getElementById('activities-count-label');
    const activitiesGrid = document.getElementById('result-activities-grid');
    const weeklyPlanContainer = document.getElementById('result-weekly-plan');
    const safetyList = document.getElementById('result-safety-list');
    const prepList = document.getElementById('result-prep-list');
    const safetyProgress = document.getElementById('safety-progress');
    const prepProgress = document.getElementById('prep-progress');

    const aboutModal = document.getElementById('about-modal');
    const historyDrawer = document.getElementById('history-drawer');
    const historyList = document.getElementById('history-list');
    const historyFilterInput = document.getElementById('history-filter-input');
    const historyCountBadge = document.getElementById('history-count-badge');

    const toastEl = document.getElementById('toast-notification');
    const toastText = document.getElementById('toast-text');
    let toastTimeout = null;

    // Utilities
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function autoResizeTextarea(el) {
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 160) + 'px';
    }

    function syncClearButtons() {
        homeClearBtn?.classList.toggle('hidden', !homeInput.value.trim());
        resultsClearBtn?.classList.toggle('hidden', !resultsInput.value.trim());
    }

    function showToast(message) {
        toastText.textContent = message;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => {
            toastEl.classList.add('hidden');
            toastEl.classList.remove('flex');
        }, 2800);
    }

    function getCategoryColors(categoryText) {
        const lower = (categoryText || '').toLowerCase();
        if (lower.includes('робот') || lower.includes('robot') || lower.includes('it') || lower.includes('програм') || lower.includes('exam') || lower.includes('экзамен') || lower.includes('олимпиад')) {
            return 'bg-blue-50 text-blue-700 border-blue-200';
        }
        if (lower.includes('спорт') || lower.includes('sport') || lower.includes('футбол') || lower.includes('плав') || lower.includes('swim') || lower.includes('природ') || lower.includes('nature') || lower.includes('эколог')) {
            return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        }
        if (lower.includes('музык') || lower.includes('music') || lower.includes('танц') || lower.includes('dance') || lower.includes('театр') || lower.includes('theater')) {
            return 'bg-rose-50 text-rose-700 border-rose-200';
        }
        if (lower.includes('творч') || lower.includes('art') || lower.includes('рисов') || lower.includes('ремесл') || lower.includes('craft') || lower.includes('шить') || lower.includes('кулинар')) {
            return 'bg-amber-50 text-amber-800 border-amber-200';
        }
        if (lower.includes('язык') || lower.includes('lang') || lower.includes('шахм') || lower.includes('chess') || lower.includes('настольн') || lower.includes('ментальн') || lower.includes('mental') || lower.includes('клуб') || lower.includes('club')) {
            return 'bg-purple-50 text-purple-700 border-purple-200';
        }
        return 'bg-gray-100 text-gray-700 border-gray-200';
    }

    function setMode(mode) {
        state.mode = mode;
        appShell.dataset.mode = mode;

        if (mode === 'results') {
            homeView.classList.add('hidden');
            resultsView.classList.remove('hidden');
            resultsSearchDock.classList.remove('hidden');
            topHeader.classList.add('border-gray-200');
            topHeader.classList.remove('border-transparent');
            headerBrandTitle?.classList.remove('hidden');
            autoResizeTextarea(resultsInput);
        } else {
            homeView.classList.remove('hidden');
            resultsView.classList.add('hidden');
            resultsSearchDock.classList.add('hidden');
            topHeader.classList.remove('border-gray-200');
            topHeader.classList.add('border-transparent');
            homeErrorBox.classList.add('hidden');
            autoResizeTextarea(homeInput);
            if (window.location.search.includes('query_id=')) {
                window.history.replaceState({}, '', window.location.pathname);
            }
        }
    }

    function scrollToCatalog() {
        closeAboutModal();
        closeHistoryDrawer();
        if (state.mode !== 'home') {
            setMode('home');
        }
        setTimeout(() => {
            catalogSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 40);
    }

    // =========================================================================
    // Render Khujand Verified Catalog Cards (Localized Labels + Pagination)
    // =========================================================================
    function parseAgeBounds(ageStr) {
        const nums = String(ageStr || '').match(/\d+/g);
        if (!nums || nums.length === 0) return [5, 16];
        const min = parseInt(nums[0], 10);
        const max = nums.length >= 2 ? parseInt(nums[1], 10) : 18;
        return [min, Math.max(min, max)];
    }

    function matchesAgeBucket(ageStr, bucket) {
        if (!bucket || bucket === 'all') return true;
        const [bMin, bMax] = bucket.split('-').map((n) => parseInt(n, 10));
        const [pMin, pMax] = parseAgeBounds(ageStr);
        return pMin <= bMax && pMax >= bMin;
    }

    function renderCatalog() {
        if (!catalogGrid) return;
        const searchTerm = (catalogSearchInput?.value || '').trim().toLowerCase();
        const ageNumberMatch = searchTerm.match(/^(\d{1,2})(?:\s*(?:лет|года|год|сола|yrs?|years?))?$/i);

        const filtered = state.places.filter((place) => {
            const catMatch = state.activeCatalogCategory === 'all' || place.category === state.activeCatalogCategory;
            if (!catMatch) return false;
            if (!matchesAgeBucket(place.age_range, state.activeCatalogAge)) return false;
            if (!searchTerm) return true;

            if (ageNumberMatch) {
                const targetAge = parseInt(ageNumberMatch[1], 10);
                const [pMin, pMax] = parseAgeBounds(place.age_range);
                if (targetAge >= pMin && targetAge <= pMax) return true;
            }

            return (place.name || '').toLowerCase().includes(searchTerm)
                || (place.category || '').toLowerCase().includes(searchTerm)
                || (place.category_label || '').toLowerCase().includes(searchTerm)
                || (place.description || '').toLowerCase().includes(searchTerm)
                || (place.address || '').toLowerCase().includes(searchTerm)
                || (place.age_range || '').toLowerCase().includes(searchTerm);
        });

        catalogEmpty?.classList.toggle('hidden', filtered.length > 0);

        const visibleItems = filtered.slice(0, state.catalogVisibleLimit);
        const remaining = Math.max(0, filtered.length - visibleItems.length);
        const isExpanded = visibleItems.length > state.catalogPageSize;

        if (catalogStatusText) {
            catalogStatusText.textContent = filtered.length === 0
                ? t('catalog_nothing_found')
                : t('catalog_showing', { shown: visibleItems.length, total: filtered.length });
        }

        if (catalogQuickToggleBtn) {
            if (filtered.length <= state.catalogPageSize) {
                catalogQuickToggleBtn.classList.add('hidden');
            } else {
                catalogQuickToggleBtn.classList.remove('hidden');
                catalogQuickToggleBtn.textContent = remaining > 0
                    ? t('catalog_show_all', { total: filtered.length })
                    : t('catalog_collapse', { size: state.catalogPageSize });
            }
        }

        if (catalogPaginationBar) {
            catalogPaginationBar.classList.toggle('hidden', filtered.length <= state.catalogPageSize);
        }

        if (catalogLoadMoreBtn) {
            catalogLoadMoreBtn.classList.toggle('hidden', remaining === 0);
            const nextBatch = Math.min(state.catalogPageSize, remaining);
            const span = catalogLoadMoreBtn.querySelector('span');
            if (span) span.textContent = t('catalog_show_more', { next: nextBatch, remaining });
        }

        if (catalogShowAllBtn) {
            catalogShowAllBtn.classList.toggle('hidden', remaining === 0);
            const span = catalogShowAllBtn.querySelector('span');
            if (span) span.textContent = t('catalog_show_all', { total: filtered.length });
        }

        if (catalogCollapseBtn) {
            catalogCollapseBtn.classList.toggle('hidden', !isExpanded);
            const span = catalogCollapseBtn.querySelector('span');
            if (span) span.textContent = t('catalog_collapse', { size: state.catalogPageSize });
        }

        catalogGrid.innerHTML = visibleItems.map((place) => {
            const illKey = place.illustration_key || guessIllustrationKey(place.category + ' ' + place.name);
            const ill = getIllustration(illKey);
            const displayCategory = place.category_label || translateCategory(place.category);
            const catClass = getCategoryColors(place.category);
            const phoneBlock = place.phone_href
                ? `<a href="${escapeHtml(place.phone_href)}" class="font-semibold text-gblue hover:underline">${escapeHtml(place.phone)}</a>`
                : `<span class="text-gmuted italic">${escapeHtml(t('phone_tbd'))}</span>`;

            return `
                <article class="group flex flex-col justify-between rounded-2xl border border-gray-200 bg-white overflow-hidden hover:border-blue-300 hover:shadow-md transition">
                    <div>
                        <div class="relative h-28 bg-gradient-to-br ${ill.bg} px-4 pt-3 pb-2 overflow-hidden border-b border-gray-100">
                            <div class="absolute inset-0 opacity-95">${ill.svg}</div>
                            <div class="relative z-10 flex items-start justify-between gap-2">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold bg-white/90 backdrop-blur-xs ${catClass}">
                                    ${escapeHtml(displayCategory)}
                                </span>
                                <span class="inline-flex items-center rounded-full bg-white/90 backdrop-blur-xs border border-gray-200 px-2.5 py-0.5 text-[11px] font-semibold text-gink shrink-0">
                                    ${escapeHtml(t('field_age'))}: ${escapeHtml(place.age_range)}
                                </span>
                            </div>
                        </div>

                        <div class="px-5 pt-4 pb-3">
                            <div class="flex items-start gap-3">
                                ${renderLogoBadge(place.logo_url, place.initials, illKey)}
                                <div class="min-w-0">
                                    <h3 class="font-display text-base font-bold text-gink leading-snug group-hover:text-gblue transition">
                                        ${escapeHtml(place.name)}
                                    </h3>
                                    ${place.website ? `
                                        <a href="${escapeHtml(place.website)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs text-gblue hover:underline mt-0.5">
                                            <span>${escapeHtml(place.logo_domain || t('link_site_short'))}</span>
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                            </svg>
                                        </a>
                                    ` : ''}
                                </div>
                            </div>

                            <p class="mt-3 text-xs sm:text-sm text-gray-700 leading-relaxed">
                                ${escapeHtml(place.description)}
                            </p>

                            <div class="mt-4 space-y-2 text-xs text-gray-700">
                                <div class="flex items-start gap-2">
                                    <svg class="h-4 w-4 text-gred shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>
                                    <div class="leading-snug">
                                        <span class="font-medium text-gmuted">${escapeHtml(t('field_address'))}:</span>
                                        <span>${escapeHtml(place.address)}</span>
                                        <a href="${escapeHtml(place.map_url)}" target="_blank" rel="noopener noreferrer" class="ml-1.5 inline-flex items-center font-medium text-gblue hover:underline">
                                            ${escapeHtml(t('link_map'))}
                                        </a>
                                    </div>
                                </div>

                                <div class="flex items-start gap-2">
                                    <svg class="h-4 w-4 text-gblue shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="leading-snug"><span class="font-medium text-gmuted">${escapeHtml(t('field_schedule'))}:</span> ${escapeHtml(place.schedule)}</span>
                                </div>

                                <div class="flex items-start gap-2">
                                    <svg class="h-4 w-4 text-ggreen shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                    </svg>
                                    <div class="leading-snug"><span class="font-medium text-gmuted">${escapeHtml(t('field_phone'))}:</span> ${phoneBlock}</div>
                                </div>
                            </div>

                            ${place.verification_note ? `
                                <p class="mt-3 rounded-xl bg-amber-50/70 border border-amber-100 px-3 py-2 text-[11px] text-amber-900 leading-snug">
                                    ${escapeHtml(place.verification_note)}
                                </p>
                            ` : ''}
                        </div>
                    </div>

                    <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/60 flex items-center justify-between gap-2">
                        <button
                            type="button"
                            data-plan-with-place="${escapeHtml(place.name)}"
                            data-place-cat="${escapeHtml(displayCategory)}"
                            class="plan-with-place-btn inline-flex items-center gap-1.5 text-xs font-semibold text-gblue hover:text-blue-800 transition"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                            </svg>
                            <span>${escapeHtml(t('btn_plan_with_center'))}</span>
                        </button>
                        ${place.source_url ? `
                            <a href="${escapeHtml(place.source_url)}" target="_blank" rel="noopener noreferrer" class="text-[11px] text-gmuted hover:text-gink hover:underline">
                                ${escapeHtml(t('link_source'))}
                            </a>
                        ` : ''}
                    </div>
                </article>
            `;
        }).join('');
    }

    // Loading state
    function startLoading(query, steps = LOADING_STEPS) {
        stopAllAudioPlayback();
        state.isLoading = true;
        state.lastQuery = query;
        resultsInput.value = query;
        homeInput.value = query;
        syncClearButtons();
        setMode('results');

        resultsErrorState.classList.add('hidden');
        resultsContent.classList.add('hidden');
        loadingState.classList.remove('hidden');

        let stepIndex = 0;
        const updateLoaderUI = (idx) => {
            loadingStepText.textContent = steps[idx] || steps[0];
            document.querySelectorAll('.loader-pill').forEach((pill, i) => {
                const dot = pill.querySelector('span:first-child');
                if (i < idx) {
                    pill.className = 'loader-pill flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 text-xs font-medium text-emerald-700 transition';
                    if (dot) dot.className = 'h-2 w-2 rounded-full bg-emerald-500';
                } else if (i === idx) {
                    pill.className = 'loader-pill flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50/70 px-3 py-2 text-xs font-medium text-gblue transition';
                    if (dot) dot.className = 'h-2 w-2 rounded-full bg-gblue animate-pulse';
                } else {
                    pill.className = 'loader-pill flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-xs font-medium text-gmuted transition';
                    if (dot) dot.className = 'h-2 w-2 rounded-full bg-gray-300';
                }
            });
        };

        updateLoaderUI(0);
        clearInterval(state.loaderInterval);
        state.loaderInterval = setInterval(() => {
            stepIndex = Math.min(stepIndex + 1, steps.length - 1);
            updateLoaderUI(stepIndex);
        }, 2200);

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function stopLoading() {
        state.isLoading = false;
        clearInterval(state.loaderInterval);
        loadingState.classList.add('hidden');
    }

    function showResultsError(message) {
        stopLoading();
        resultsContent.classList.add('hidden');
        resultsErrorMessage.textContent = message || t('err_generic_search');
        resultsErrorState.classList.remove('hidden');
    }

    function updateChecklistCounter(listEl, badgeEl) {
        const inputs = listEl.querySelectorAll('input[type="checkbox"]');
        const checked = listEl.querySelectorAll('input[type="checkbox"]:checked').length;
        badgeEl.textContent = `${checked} / ${inputs.length}`;
        badgeEl.className = inputs.length > 0 && checked === inputs.length
            ? 'no-print shrink-0 rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-800'
            : 'no-print shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-semibold text-gmuted';
    }

    // Render structured Gemini plan
    function renderRecord(record, updateUrl = true) {
        stopLoading();
        resultsErrorState.classList.add('hidden');
        state.currentRecord = record;
        state.lastQuery = record.user_query || '';

        homeInput.value = state.lastQuery;
        resultsInput.value = state.lastQuery;
        syncClearButtons();
        setMode('results');

        if (updateUrl && record.id) {
            window.history.replaceState({}, '', `${window.location.pathname}?query_id=${record.id}`);
        }

        const plan = record.plan || {};

        if (record.child_age) {
            resultAgeBadge.textContent = `${t('age_prefix')} ${record.child_age}`;
            resultAgeBadge.classList.remove('hidden');
        } else {
            resultAgeBadge.classList.add('hidden');
        }

        resultSavedText.textContent = record.id ? `${t('saved_mysql')} #${record.id}` : t('saved_mysql');
        resultDateText.textContent = record.created_at_formatted || '';
        printQueryText.textContent = `${t('print_query_prefix')} «${record.user_query || ''}»${record.created_at_formatted ? ' · ' + record.created_at_formatted : ''}`;

        stopAllAudioPlayback();
        geminiAudioWrap?.classList.add('hidden');
        const langCode = plan.detected_language || CONFIG.locale || 'en';
        if (resultLangBadge) {
            resultLangBadge.textContent = LANGUAGE_LABELS[langCode] || LANGUAGE_LABELS.en;
            resultLangBadge.classList.remove('hidden');
        }
        resultSummary.textContent = plan.summary || t('summary_fallback');

        const activities = Array.isArray(plan.recommended_activities) ? plan.recommended_activities : [];
        activitiesCountLabel.textContent = `${activities.length} ${t('options_count')}`;
        activitiesGrid.innerHTML = activities.map((act) => {
            const illKey = act.illustration_key || guessIllustrationKey((act.category || '') + ' ' + (act.title || ''));
            const ill = getIllustration(illKey);
            const displayCat = translateCategory(act.category) || act.category || 'Club';
            const catClass = getCategoryColors(act.category);
            const initials = act.initials || (act.title || 'KH').slice(0, 2).toUpperCase();
            const mapUrl = act.map_url || `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent((act.title || '') + ' Khujand')}`;

            const phoneHtml = act.phone_href
                ? `<a href="${escapeHtml(act.phone_href)}" class="font-semibold text-gblue hover:underline">${escapeHtml(act.phone)}</a>`
                : `<span class="text-gmuted italic">${escapeHtml(t('phone_tbd'))}</span>`;

            return `
                <article class="print-card flex flex-col justify-between rounded-2xl border border-gray-200 bg-white overflow-hidden hover:border-blue-200 hover:shadow-sm transition">
                    <div>
                        <div class="relative h-24 bg-gradient-to-br ${ill.bg} px-4 pt-2.5 overflow-hidden border-b border-gray-100">
                            <div class="absolute inset-0 opacity-95">${ill.svg}</div>
                            <div class="relative z-10 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold bg-white/90 ${catClass}">
                                    ${escapeHtml(displayCat)}
                                </span>
                                <div class="flex items-center gap-1.5">
                                    ${act.is_verified_place ? `
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white shadow-xs">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                            ${escapeHtml(t('verified_badge'))}
                                        </span>
                                    ` : ''}
                                    <span class="inline-flex items-center rounded-full bg-white/90 border border-gray-200 px-2.5 py-0.5 text-[11px] font-semibold text-gink">
                                        ${escapeHtml(act.estimated_budget_tjs || t('budget_tbd'))}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="flex items-start gap-3">
                                ${renderLogoBadge(act.logo_url, initials, illKey)}
                                <div class="min-w-0">
                                    <h3 class="font-display text-base font-bold text-gink leading-snug">
                                        ${escapeHtml(act.title)}
                                    </h3>
                                    ${act.age_range ? `<span class="text-[11px] font-medium text-gmuted">${escapeHtml(t('age_prefix'))} ${escapeHtml(act.age_range)}</span>` : ''}
                                </div>
                            </div>

                            <p class="mt-3 text-sm text-gray-700 leading-relaxed">
                                ${escapeHtml(act.why_it_fits)}
                            </p>

                            <div class="mt-4 pt-3 border-t border-gray-100 space-y-2 text-xs text-gray-700">
                                ${act.address ? `
                                    <div class="flex items-start gap-2">
                                        <svg class="h-4 w-4 text-gred shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                        </svg>
                                        <div class="leading-snug">
                                            <span class="font-medium text-gmuted">${escapeHtml(t('field_address'))}:</span>
                                            <span>${escapeHtml(act.address)}</span>
                                            <a href="${escapeHtml(mapUrl)}" target="_blank" rel="noopener noreferrer" class="no-print ml-1.5 font-medium text-gblue hover:underline">
                                                ${escapeHtml(t('link_map'))}
                                            </a>
                                        </div>
                                    </div>
                                ` : ''}

                                <div class="flex items-start gap-2">
                                    <svg class="h-4 w-4 text-gblue shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="leading-snug"><span class="font-medium text-gmuted">${escapeHtml(t('field_schedule'))}:</span> ${escapeHtml(act.schedule_hint || t('schedule_tbd'))}</span>
                                </div>

                                <div class="flex items-start gap-2">
                                    <svg class="h-4 w-4 text-ggreen shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                    </svg>
                                    <div class="leading-snug"><span class="font-medium text-gmuted">${escapeHtml(t('field_phone'))}:</span> ${phoneHtml}</div>
                                </div>
                            </div>

                            ${act.verification_note ? `
                                <p class="mt-3 rounded-xl bg-gray-50 border border-gray-100 px-3 py-2 text-[11px] text-gmuted leading-snug">
                                    ${escapeHtml(act.verification_note)}
                                </p>
                            ` : ''}
                        </div>
                    </div>

                    ${act.website ? `
                        <div class="no-print px-5 py-2.5 border-t border-gray-100 bg-gray-50/50 flex items-center justify-end">
                            <a href="${escapeHtml(act.website)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-medium text-gblue hover:underline">
                                <span>${escapeHtml(t('link_site'))}</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                            </a>
                        </div>
                    ` : ''}
                </article>
            `;
        }).join('');

        const weeklyPlan = Array.isArray(plan.weekly_plan) ? plan.weekly_plan : [];
        weeklyPlanContainer.innerHTML = weeklyPlan.map((slot) => {
            const isRestDay = /отдых|выходн|свободн|восстанов|истироҳат|rest|free/i.test(slot.activity || '');
            return `
                <div class="p-4 sm:px-5 sm:py-4 flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-4 ${isRestDay ? 'bg-emerald-50/30' : 'bg-white'}">
                    <div class="sm:w-36 shrink-0">
                        <span class="inline-block font-display text-sm font-bold text-gink">${escapeHtml(slot.day)}</span>
                        <div class="text-xs font-medium text-gblue mt-0.5">${escapeHtml(slot.time_slot)}</div>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-gink">${escapeHtml(slot.activity)}</div>
                        ${slot.rest_note ? `
                            <div class="mt-1 inline-flex items-center gap-1.5 text-xs text-emerald-700">
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>${escapeHtml(slot.rest_note)}</span>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
        }).join('');

        const safetyQuestions = Array.isArray(plan.safety_questions) ? plan.safety_questions : [];
        safetyList.innerHTML = safetyQuestions.map((question, idx) => `
            <li>
                <label class="check-item flex items-start gap-3 rounded-xl border border-gray-100 bg-gray-50/60 hover:bg-blue-50/40 px-3.5 py-2.5 cursor-pointer transition">
                    <input type="checkbox" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-gblue focus:ring-gblue shrink-0">
                    <span class="text-sm text-gink leading-snug"><strong class="text-gmuted font-semibold mr-1">${idx + 1}.</strong>${escapeHtml(question)}</span>
                </label>
            </li>
        `).join('');
        updateChecklistCounter(safetyList, safetyProgress);

        const prepChecklist = Array.isArray(plan.preparation_checklist) ? plan.preparation_checklist : [];
        prepList.innerHTML = prepChecklist.map((item, idx) => `
            <li>
                <label class="check-item flex items-start gap-3 rounded-xl border border-gray-100 bg-gray-50/60 hover:bg-amber-50/40 px-3.5 py-2.5 cursor-pointer transition">
                    <input type="checkbox" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 shrink-0">
                    <span class="text-sm text-gink leading-snug"><strong class="text-gmuted font-semibold mr-1">${idx + 1}.</strong>${escapeHtml(item)}</span>
                </label>
            </li>
        `).join('');
        updateChecklistCounter(prepList, prepProgress);

        resultsContent.classList.remove('hidden', 'animate-result-in');
        void resultsContent.offsetWidth;
        resultsContent.classList.add('animate-result-in');
    }

    // Text Search -> Laravel -> Gemini API -> MySQL
    async function runSearch(rawQuery) {
        const query = (rawQuery || '').trim();

        if (query.length < 5) {
            const msg = t('err_query_short');
            if (state.mode === 'home') {
                homeErrorBox.textContent = msg;
                homeErrorBox.classList.remove('hidden');
                homeInput.focus();
            } else {
                showResultsError(msg);
            }
            return;
        }

        homeErrorBox.classList.add('hidden');
        startLoading(query, LOADING_STEPS);

        try {
            const response = await fetch(CONFIG.searchUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                    'X-App-Locale': CONFIG.locale,
                },
                body: JSON.stringify({ query, lang: CONFIG.locale }),
            });

            const data = await response.json().catch(() => null);

            if (!response.ok || !data || !data.success) {
                const validationError = data?.errors?.query?.[0];
                showResultsError(validationError || data?.message || t('err_generic_search'));
                return;
            }

            if (data.history_item) {
                state.historyItems = [
                    data.history_item,
                    ...state.historyItems.filter((item) => item.id !== data.history_item.id),
                ];
                renderHistoryList();
                renderHomeRecentPills();
            }

            renderRecord(data.record, true);
        } catch (err) {
            showResultsError(t('err_server_unreachable'));
        }
    }

    async function openHistoryRecord(id) {
        closeHistoryDrawer();
        startLoading(t('loading_saved_plan'), LOADING_STEPS);

        try {
            const response = await fetch(`${CONFIG.historyShowBaseUrl}/${id}`, {
                headers: { 'Accept': 'application/json', 'X-App-Locale': CONFIG.locale },
            });
            const data = await response.json().catch(() => null);

            if (!response.ok || !data || !data.success) {
                showResultsError(t('err_history_load'));
                return;
            }

            renderRecord(data.record, true);
            showToast(t('toast_history_loaded'));
        } catch (err) {
            showResultsError(t('err_history_load'));
        }
    }

    async function refreshHistory() {
        try {
            const response = await fetch(CONFIG.historyUrl, {
                headers: { 'Accept': 'application/json', 'X-App-Locale': CONFIG.locale },
            });
            const data = await response.json();
            if (data?.success && Array.isArray(data.items)) {
                state.historyItems = data.items;
                renderHistoryList();
                renderHomeRecentPills();
            }
        } catch (err) {}
    }

    function renderHistoryList() {
        historyCountBadge.textContent = state.historyItems.length;
        const filter = (historyFilterInput?.value || '').trim().toLowerCase();

        const filtered = state.historyItems.filter((item) => {
            if (!filter) return true;
            return (item.user_query || '').toLowerCase().includes(filter)
                || (item.child_age || '').toLowerCase().includes(filter)
                || (item.summary_preview || '').toLowerCase().includes(filter);
        });

        if (filtered.length === 0) {
            historyList.innerHTML = `
                <div class="rounded-2xl border border-dashed border-gray-200 p-8 text-center">
                    <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 text-gmuted">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-gink">${escapeHtml(state.historyItems.length === 0 ? t('history_empty_title') : t('history_no_match'))}</p>
                    <p class="mt-1 text-xs text-gmuted">${escapeHtml(state.historyItems.length === 0 ? t('history_empty_sub') : t('history_no_match_sub'))}</p>
                </div>
            `;
            return;
        }

        historyList.innerHTML = filtered.map((item) => {
            const isActive = state.currentRecord?.id === item.id;
            return `
                <button
                    type="button"
                    data-history-id="${item.id}"
                    class="history-item-btn w-full text-left rounded-2xl border p-4 transition ${isActive ? 'border-gblue bg-blue-50/50 shadow-xs' : 'border-gray-200 bg-white hover:border-blue-300 hover:bg-gray-50/70'}"
                >
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[11px] font-semibold text-gmuted">#${item.id}</span>
                            ${item.child_age ? `<span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-gblue">${escapeHtml(item.child_age)}</span>` : ''}
                        </div>
                        <span class="text-[11px] text-gmuted">${escapeHtml(item.created_at_formatted)}</span>
                    </div>
                    <p class="text-sm font-semibold text-gink leading-snug line-clamp-2">${escapeHtml(item.user_query)}</p>
                    ${item.summary_preview ? `<p class="mt-1.5 text-xs text-gmuted leading-relaxed line-clamp-2">${escapeHtml(item.summary_preview)}</p>` : ''}
                </button>
            `;
        }).join('');
    }

    function renderHomeRecentPills() {
        if (!homeRecentSection || !homeRecentPills) return;
        if (state.historyItems.length === 0) {
            homeRecentSection.classList.add('hidden');
            return;
        }
        homeRecentSection.classList.remove('hidden');
        homeRecentPills.innerHTML = state.historyItems.slice(0, 3).map((item) => {
            const shortText = item.user_query.length > 38 ? item.user_query.slice(0, 38) + '…' : item.user_query;
            return `
                <button
                    type="button"
                    data-open-history-id="${item.id}"
                    class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs text-gink hover:border-blue-300 hover:bg-blue-50/60 transition max-w-[240px] truncate"
                    title="${escapeHtml(item.user_query)}"
                >
                    ${escapeHtml(shortText)}
                </button>
            `;
        }).join('');
    }

    function buildFamilyShareText(record) {
        const plan = record.plan || {};
        const lines = [];
        lines.push(t('share_header'));
        lines.push(`${t('share_query')}: ${record.user_query}`);
        if (record.child_age) lines.push(`${t('share_age')}: ${record.child_age}`);
        lines.push('');

        if (plan.summary) {
            lines.push(t('share_summary'));
            lines.push(plan.summary);
            lines.push('');
        }

        if (Array.isArray(plan.recommended_activities) && plan.recommended_activities.length) {
            lines.push(t('share_activities'));
            plan.recommended_activities.forEach((act, i) => {
                lines.push(`${i + 1}. ${act.title} (${translateCategory(act.category)})`);
                lines.push(`   • ${t('share_why')}: ${act.why_it_fits}`);
                if (act.address) lines.push(`   • ${t('share_address')}: ${act.address}`);
                if (act.phone) lines.push(`   • ${t('share_phone')}: ${act.phone}`);
                lines.push(`   • ${t('share_budget')}: ${act.estimated_budget_tjs} | ${t('share_schedule')}: ${act.schedule_hint}`);
                if (act.website) lines.push(`   • ${t('share_website')}: ${act.website}`);
            });
            lines.push('');
        }

        if (Array.isArray(plan.weekly_plan) && plan.weekly_plan.length) {
            lines.push(t('share_weekly'));
            plan.weekly_plan.forEach((slot) => {
                const rest = slot.rest_note ? ` — ${slot.rest_note}` : '';
                lines.push(`• ${slot.day} (${slot.time_slot}): ${slot.activity}${rest}`);
            });
            lines.push('');
        }

        if (Array.isArray(plan.safety_questions) && plan.safety_questions.length) {
            lines.push(t('share_safety'));
            plan.safety_questions.forEach((q, i) => lines.push(`${i + 1}. ${q}`));
            lines.push('');
        }

        if (Array.isArray(plan.preparation_checklist) && plan.preparation_checklist.length) {
            lines.push(t('share_prep'));
            plan.preparation_checklist.forEach((item, i) => lines.push(`${i + 1}. ${item}`));
            lines.push('');
        }

        lines.push(t('share_footer'));
        return lines.join('\n');
    }

    async function copyPlanToClipboard() {
        if (!state.currentRecord) return;
        const text = buildFamilyShareText(state.currentRecord);

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
            } else {
                const helper = document.createElement('textarea');
                helper.value = text;
                helper.style.position = 'fixed';
                helper.style.opacity = '0';
                document.body.appendChild(helper);
                helper.select();
                document.execCommand('copy');
                document.body.removeChild(helper);
            }

            const label = document.getElementById('copy-plan-label');
            const original = label.textContent;
            label.textContent = t('btn_copied');
            showToast(t('toast_copied'));
            setTimeout(() => { label.textContent = original; }, 2200);
        } catch (err) {
            showToast(t('toast_copy_fail'));
        }
    }

    // Modal & Drawer Controls
    function openAboutModal() {
        aboutModal.classList.remove('hidden');
        aboutModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeAboutModal() {
        aboutModal.classList.add('hidden');
        aboutModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function openHistoryDrawer() {
        renderHistoryList();
        historyDrawer.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        refreshHistory();
    }

    function closeHistoryDrawer() {
        historyDrawer.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // =========================================================================
    // VOICE MODULE: MediaRecorder -> POST /search-voice (Gemini Multimodal Audio)
    // =========================================================================
    function formatRecordingTimer(totalSeconds) {
        const mins = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
        const secs = String(totalSeconds % 60).padStart(2, '0');
        return `${mins}:${secs}`;
    }

    function pickSupportedAudioMimeType() {
        if (typeof MediaRecorder === 'undefined' || typeof MediaRecorder.isTypeSupported !== 'function') return '';
        const candidates = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/ogg;codecs=opus', 'audio/ogg'];
        return candidates.find((type) => MediaRecorder.isTypeSupported(type)) || '';
    }

    function mimeToFileExtension(mimeType) {
        const lower = (mimeType || '').toLowerCase();
        if (lower.includes('mp4')) return 'm4a';
        if (lower.includes('ogg')) return 'ogg';
        if (lower.includes('wav')) return 'wav';
        return 'webm';
    }

    function releaseMicrophoneStream() {
        if (state.mediaStream) {
            state.mediaStream.getTracks().forEach((track) => track.stop());
            state.mediaStream = null;
        }
        clearInterval(state.recordingTimerInterval);
        state.recordingTimerInterval = null;
    }

    function openVoiceModal() {
        voiceRecorderModal?.classList.remove('hidden');
        voiceRecorderModal?.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeVoiceModal() {
        voiceRecorderModal?.classList.add('hidden');
        voiceRecorderModal?.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    async function startVoiceRecording() {
        stopAllAudioPlayback();

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || typeof MediaRecorder === 'undefined') {
            showToast(t('toast_voice_unsupported'));
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            state.mediaStream = stream;
            state.audioChunks = [];
            state.shouldSendRecording = false;
            state.recordingSeconds = 0;

            const chosenMime = pickSupportedAudioMimeType();
            const recorder = new MediaRecorder(stream, chosenMime ? { mimeType: chosenMime } : {});
            state.recordingMimeType = recorder.mimeType || chosenMime || 'audio/webm';
            state.mediaRecorder = recorder;

            recorder.ondataavailable = (event) => {
                if (event.data && event.data.size > 0) state.audioChunks.push(event.data);
            };

            recorder.onstop = async () => {
                const shouldSend = state.shouldSendRecording;
                const mimeType = state.recordingMimeType || 'audio/webm';
                const chunks = state.audioChunks.slice();
                state.mediaRecorder = null;
                state.audioChunks = [];
                releaseMicrophoneStream();
                closeVoiceModal();

                if (!shouldSend) return;

                const blob = new Blob(chunks, { type: mimeType });
                if (blob.size < 400) {
                    showToast(t('toast_voice_too_short'));
                    return;
                }

                await submitVoiceBlob(blob, mimeType);
            };

            recorder.start(250);
            voiceTimerEl.textContent = '00:00';
            openVoiceModal();

            clearInterval(state.recordingTimerInterval);
            state.recordingTimerInterval = setInterval(() => {
                state.recordingSeconds += 1;
                voiceTimerEl.textContent = formatRecordingTimer(state.recordingSeconds);
                if (state.recordingSeconds >= 45) stopVoiceRecording(true);
            }, 1000);
        } catch (err) {
            releaseMicrophoneStream();
            closeVoiceModal();
            const denied = err && (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError');
            showToast(denied ? t('toast_mic_denied') : t('toast_mic_failed'));
        }
    }

    function stopVoiceRecording(shouldSend) {
        state.shouldSendRecording = shouldSend;
        if (state.mediaRecorder && state.mediaRecorder.state !== 'inactive') {
            state.mediaRecorder.stop();
        } else {
            releaseMicrophoneStream();
            closeVoiceModal();
        }
    }

    async function submitVoiceBlob(blob, mimeType) {
        homeErrorBox.classList.add('hidden');
        startLoading(t('loading_voice_query'), VOICE_LOADING_STEPS);

        const ext = mimeToFileExtension(mimeType);
        const formData = new FormData();
        formData.append('audio', blob, `voice-query.${ext}`);
        formData.append('mime_type', mimeType);
        formData.append('lang', CONFIG.locale);

        try {
            const response = await fetch(CONFIG.searchVoiceUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                    'X-App-Locale': CONFIG.locale,
                },
                body: formData,
            });

            const data = await response.json().catch(() => null);

            if (!response.ok || !data || !data.success) {
                showResultsError(data?.message || t('err_voice_failed'));
                return;
            }

            if (data.history_item) {
                state.historyItems = [
                    data.history_item,
                    ...state.historyItems.filter((item) => item.id !== data.history_item.id),
                ];
                renderHistoryList();
                renderHomeRecentPills();
            }

            renderRecord(data.record, true);
            showToast(t('toast_voice_recognized'));

            if (autoSpeakToggle && autoSpeakToggle.checked) {
                speakCurrentPlan();
            }
        } catch (err) {
            showResultsError(t('err_voice_upload'));
        }
    }

    // =========================================================================
    // GEMINI AUDIO / TTS: POST /speak -> HTML5 <audio> + SpeechSynthesis Fallback
    // =========================================================================
    function base64ToBlobUrl(base64, mimeType) {
        const binaryString = atob(base64);
        const bytes = new Uint8Array(binaryString.length);
        for (let i = 0; i < binaryString.length; i++) bytes[i] = binaryString.charCodeAt(i);
        return URL.createObjectURL(new Blob([bytes], { type: mimeType || 'audio/wav' }));
    }

    function stopAllAudioPlayback() {
        if (geminiAudioPlayer) {
            geminiAudioPlayer.pause();
            geminiAudioPlayer.currentTime = 0;
        }
        if ('speechSynthesis' in window) window.speechSynthesis.cancel();
        geminiStopAudioBtn?.classList.add('hidden');
        setSpeakButtonBusy(false);
    }

    function setSpeakButtonBusy(isBusy) {
        state.isSpeakingLoading = isBusy;
        if (!geminiSpeakBtn || !geminiSpeakLabel) return;
        geminiSpeakBtn.disabled = isBusy;
        geminiSpeakLabel.textContent = isBusy ? t('btn_speak_loading') : t('btn_speak_gemini');
    }

    function fallbackBrowserSpeech(text, langCode, reasonToast) {
        if (!('speechSynthesis' in window)) {
            showToast(t('toast_tts_unsupported'));
            return;
        }

        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        const speechLangMap = { en: 'en-US', ru: 'ru-RU', tg: 'tg-TJ' };
        const targetLang = speechLangMap[langCode] || speechLangMap[CONFIG.locale] || 'en-US';
        utterance.lang = targetLang;
        utterance.rate = 1.0;

        const voices = window.speechSynthesis.getVoices ? window.speechSynthesis.getVoices() : [];
        const matchedVoice = voices.find((v) => v.lang && v.lang.toLowerCase().startsWith(targetLang.slice(0, 2)))
            || (langCode === 'tg' ? voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('ru')) : null);
        if (matchedVoice) utterance.voice = matchedVoice;

        utterance.onstart = () => geminiStopAudioBtn?.classList.remove('hidden');
        utterance.onend = () => geminiStopAudioBtn?.classList.add('hidden');
        utterance.onerror = () => geminiStopAudioBtn?.classList.add('hidden');

        if (reasonToast) showToast(reasonToast);
        window.speechSynthesis.speak(utterance);
    }

    async function speakCurrentPlan() {
        if (!state.currentRecord || state.isSpeakingLoading) return;

        const plan = state.currentRecord.plan || {};
        const textToSpeak = (plan.voice_summary || plan.summary || '').trim();
        const langCode = plan.detected_language || CONFIG.locale || 'en';
        const selectedVoice = geminiVoiceSelect?.value || 'Aoede';

        if (!textToSpeak) {
            showToast(t('toast_tts_empty'));
            return;
        }

        stopAllAudioPlayback();

        const cacheKey = `${state.currentRecord.id || 'tmp'}:${selectedVoice}`;
        if (state.audioCache.has(cacheKey)) {
            const cached = state.audioCache.get(cacheKey);
            playGeminiAudioUrl(cached.blobUrl, cached.voice);
            return;
        }

        setSpeakButtonBusy(true);

        try {
            const response = await fetch(CONFIG.speakUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                    'X-App-Locale': CONFIG.locale,
                },
                body: JSON.stringify({
                    text: textToSpeak,
                    language: langCode,
                    lang: CONFIG.locale,
                    voice: selectedVoice,
                }),
            });

            const data = await response.json().catch(() => null);
            setSpeakButtonBusy(false);

            if (!response.ok || !data || !data.success || !data.audio_base64) {
                fallbackBrowserSpeech(textToSpeak, langCode, t('toast_tts_fallback'));
                return;
            }

            const blobUrl = base64ToBlobUrl(data.audio_base64, data.mime_type || 'audio/wav');
            state.audioCache.set(cacheKey, {
                blobUrl,
                voice: data.voice || selectedVoice,
                modelUsed: data.model_used || 'Gemini TTS',
            });

            playGeminiAudioUrl(blobUrl, data.voice || selectedVoice);
        } catch (err) {
            setSpeakButtonBusy(false);
            fallbackBrowserSpeech(textToSpeak, langCode, t('toast_tts_no_response'));
        }
    }

    function playGeminiAudioUrl(blobUrl, voice) {
        if (!geminiAudioPlayer || !geminiAudioWrap) return;

        geminiAudioMeta.textContent = `${t('gemini_audio_badge')} (${voice})`;
        geminiAudioPlayer.src = blobUrl;
        geminiAudioWrap.classList.remove('hidden');
        geminiStopAudioBtn?.classList.remove('hidden');

        const playPromise = geminiAudioPlayer.play();
        if (playPromise && typeof playPromise.catch === 'function') {
            playPromise.catch(() => {
                geminiStopAudioBtn?.classList.add('hidden');
                showToast(t('toast_tts_autoplay'));
            });
        }
    }

    // Language Switcher Handler (saves to localStorage + Laravel Session & Cookie via /locale/{lang})
    document.querySelectorAll('[data-switch-lang]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextLang = btn.dataset.switchLang;
            if (!nextLang || nextLang === CONFIG.locale) return;
            try {
                localStorage.setItem('khujand_nav_lang', nextLang);
            } catch (e) {}
            const queryId = state.currentRecord?.id ? `?query_id=${state.currentRecord.id}` : '';
            window.location.href = `${CONFIG.localeSwitchBaseUrl}/${nextLang}${queryId}`;
        });
    });

    // Event Listeners
    homeForm.addEventListener('submit', (e) => {
        e.preventDefault();
        runSearch(homeInput.value);
    });

    resultsForm.addEventListener('submit', (e) => {
        e.preventDefault();
        runSearch(resultsInput.value);
    });

    [homeInput, resultsInput].forEach((input) => {
        input.addEventListener('input', () => {
            autoResizeTextarea(input);
            syncClearButtons();
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                runSearch(input.value);
            }
        });
    });

    homeClearBtn.addEventListener('click', () => {
        homeInput.value = '';
        autoResizeTextarea(homeInput);
        syncClearButtons();
        homeInput.focus();
    });

    resultsClearBtn.addEventListener('click', () => {
        resultsInput.value = '';
        autoResizeTextarea(resultsInput);
        syncClearButtons();
        resultsInput.focus();
    });

    document.querySelectorAll('.example-chip').forEach((chip) => {
        chip.addEventListener('click', () => {
            const q = chip.dataset.exampleQuery || '';
            homeInput.value = q;
            resultsInput.value = q;
            autoResizeTextarea(homeInput);
            syncClearButtons();
            runSearch(q);
        });
    });

    document.getElementById('brand-home-btn').addEventListener('click', () => {
        setMode('home');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    document.getElementById('nav-search-btn').addEventListener('click', () => {
        closeAboutModal();
        closeHistoryDrawer();
        setMode('home');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        setTimeout(() => homeInput.focus(), 100);
    });

    document.getElementById('nav-catalog-btn').addEventListener('click', scrollToCatalog);
    document.querySelectorAll('[data-scroll-catalog]').forEach((btn) => btn.addEventListener('click', scrollToCatalog));

    document.getElementById('nav-about-btn').addEventListener('click', openAboutModal);
    document.querySelectorAll('[data-open-about]').forEach((btn) => btn.addEventListener('click', openAboutModal));
    document.querySelectorAll('[data-close-about]').forEach((btn) => btn.addEventListener('click', closeAboutModal));

    document.getElementById('nav-history-btn').addEventListener('click', openHistoryDrawer);
    document.querySelectorAll('[data-open-history]').forEach((btn) => btn.addEventListener('click', openHistoryDrawer));
    document.querySelectorAll('[data-close-history]').forEach((btn) => btn.addEventListener('click', closeHistoryDrawer));

    aboutModal.addEventListener('click', (e) => {
        if (e.target === aboutModal) closeAboutModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAboutModal();
            closeHistoryDrawer();
            if (state.mediaRecorder && state.mediaRecorder.state !== 'inactive') stopVoiceRecording(false);
        }
    });

    document.querySelectorAll('[data-start-voice]').forEach((btn) => btn.addEventListener('click', startVoiceRecording));
    voiceStopSendBtn?.addEventListener('click', () => stopVoiceRecording(true));
    voiceCancelBtn?.addEventListener('click', () => stopVoiceRecording(false));

    geminiSpeakBtn?.addEventListener('click', speakCurrentPlan);
    geminiStopAudioBtn?.addEventListener('click', stopAllAudioPlayback);

    geminiAudioPlayer?.addEventListener('ended', () => geminiStopAudioBtn?.classList.add('hidden'));
    geminiAudioPlayer?.addEventListener('pause', () => {
        if (geminiAudioPlayer.ended || geminiAudioPlayer.currentTime === 0) geminiStopAudioBtn?.classList.add('hidden');
    });

    if (autoSpeakToggle) {
        const savedPref = localStorage.getItem('khujand_nav_autospeak');
        if (savedPref !== null) autoSpeakToggle.checked = savedPref === '1';
        autoSpeakToggle.addEventListener('change', () => {
            localStorage.setItem('khujand_nav_autospeak', autoSpeakToggle.checked ? '1' : '0');
        });
    }

    // Catalog filter & pagination events
    document.querySelectorAll('.catalog-cat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            state.activeCatalogCategory = btn.dataset.catalogCat || 'all';
            state.catalogVisibleLimit = state.catalogPageSize;
            document.querySelectorAll('.catalog-cat-btn').forEach((other) => {
                const isSelected = other === btn;
                other.className = isSelected
                    ? 'catalog-cat-btn rounded-full border border-gblue bg-gblue px-4 py-1.5 text-xs sm:text-sm font-medium text-white transition'
                    : 'catalog-cat-btn rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-xs sm:text-sm font-medium text-gink hover:border-blue-300 hover:bg-blue-50/50 transition';
            });
            renderCatalog();
        });
    });

    catalogSearchInput?.addEventListener('input', () => {
        state.catalogVisibleLimit = state.catalogPageSize;
        renderCatalog();
    });

    catalogAgeFilter?.addEventListener('change', () => {
        state.activeCatalogAge = catalogAgeFilter.value || 'all';
        state.catalogVisibleLimit = state.catalogPageSize;
        renderCatalog();
    });

    catalogLoadMoreBtn?.addEventListener('click', () => {
        state.catalogVisibleLimit += state.catalogPageSize;
        renderCatalog();
    });

    catalogShowAllBtn?.addEventListener('click', () => {
        state.catalogVisibleLimit = state.places.length;
        renderCatalog();
    });

    catalogCollapseBtn?.addEventListener('click', () => {
        state.catalogVisibleLimit = state.catalogPageSize;
        renderCatalog();
        catalogSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    catalogQuickToggleBtn?.addEventListener('click', () => {
        state.catalogVisibleLimit = state.catalogVisibleLimit < state.places.length
            ? state.places.length
            : state.catalogPageSize;
        renderCatalog();
    });

    document.getElementById('catalog-reset-btn')?.addEventListener('click', () => {
        state.activeCatalogCategory = 'all';
        state.activeCatalogAge = 'all';
        state.catalogVisibleLimit = state.catalogPageSize;
        if (catalogSearchInput) catalogSearchInput.value = '';
        if (catalogAgeFilter) catalogAgeFilter.value = 'all';
        document.querySelector('.catalog-cat-btn[data-catalog-cat="all"]')?.click();
    });

    catalogGrid?.addEventListener('click', (e) => {
        const btn = e.target.closest('.plan-with-place-btn');
        if (!btn) return;
        const name = btn.dataset.planWithPlace || '';
        const cat = btn.dataset.placeCat || '';
        const query = t('plan_with_center_prompt', { name, category: cat });
        homeInput.value = query;
        resultsInput.value = query;
        syncClearButtons();
        runSearch(query);
    });

    historyFilterInput.addEventListener('input', renderHistoryList);
    document.getElementById('refresh-history-btn').addEventListener('click', () => {
        refreshHistory();
        showToast(t('toast_history_refreshed'));
    });

    historyList.addEventListener('click', (e) => {
        const btn = e.target.closest('.history-item-btn');
        if (!btn) return;
        openHistoryRecord(btn.dataset.historyId);
    });

    homeRecentPills?.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-open-history-id]');
        if (!btn) return;
        openHistoryRecord(btn.dataset.openHistoryId);
    });

    document.getElementById('retry-search-btn').addEventListener('click', () => {
        runSearch(resultsInput.value || state.lastQuery);
    });

    document.getElementById('copy-plan-btn').addEventListener('click', copyPlanToClipboard);
    document.getElementById('print-plan-btn').addEventListener('click', () => window.print());

    safetyList.addEventListener('change', () => updateChecklistCounter(safetyList, safetyProgress));
    prepList.addEventListener('change', () => updateChecklistCounter(prepList, prepProgress));

    renderCatalog();
    renderHistoryList();
    syncClearButtons();

    if (CONFIG.initialRecord) {
        renderRecord(CONFIG.initialRecord, false);
    }
})();
</script>
@endpush
