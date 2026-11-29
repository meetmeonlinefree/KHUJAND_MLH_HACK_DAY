{{-- Showcase / Catalog: Khujand Centers, Clubs & Sports (MySQL: khujand_places) — Localized EN / RU / TJ --}}
<section id="catalog-section" class="no-print border-t border-gray-100 bg-[#FAFAFA]/80 py-12 sm:py-16">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        {{-- Section Header --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-white border border-gray-200 px-3 py-1 text-xs font-medium text-gmuted mb-2.5 shadow-2xs">
                    <span class="h-2 w-2 rounded-full bg-ggreen"></span>
                    <span>{{ __('ui.catalog_db_badge') }} (<code class="font-mono text-[11px] text-gink">khujand_places</code>) · {{ $places->count() }} {{ __('ui.catalog_items_word') }}</span>
                </div>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-gink">
                    {{ __('ui.catalog_title') }}
                    <span class="text-gblue">({{ $places->count() }} {{ __('ui.catalog_variants_word') }})</span>
                </h2>
                <p class="mt-1.5 text-sm text-gmuted max-w-2xl">
                    {{ __('ui.catalog_subtitle') }}
                </p>
            </div>

            {{-- Quick Search + Age Filter --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto shrink-0">
                <div class="relative flex-1 sm:w-64">
                    <svg class="h-4 w-4 text-gmuted absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input
                        id="catalog-search-input"
                        type="text"
                        placeholder="{{ __('ui.catalog_search_placeholder') }}"
                        class="w-full rounded-full border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gink placeholder:text-gray-400 focus:border-gblue focus:outline-none focus:ring-2 focus:ring-blue-100 shadow-2xs"
                    >
                </div>

                <select
                    id="catalog-age-filter"
                    aria-label="{{ __('ui.field_age') }}"
                    class="rounded-full border border-gray-200 bg-white px-4 py-2.5 text-sm text-gink focus:border-gblue focus:outline-none focus:ring-2 focus:ring-blue-100 shadow-2xs"
                >
                    <option value="all">{{ __('ui.age_filter_all') }}</option>
                    <option value="5-7">{{ __('ui.age_filter_5_7') }}</option>
                    <option value="8-11">{{ __('ui.age_filter_8_11') }}</option>
                    <option value="12-16">{{ __('ui.age_filter_12_16') }}</option>
                </select>
            </div>
        </div>

        {{-- Category Filter Pills with Live Counts --}}
        <div id="catalog-category-pills" class="flex flex-wrap items-center gap-2 mb-5">
            <button
                type="button"
                data-catalog-cat="all"
                class="catalog-cat-btn rounded-full border border-gblue bg-gblue px-4 py-1.5 text-xs sm:text-sm font-medium text-white transition"
            >
                {{ __('ui.catalog_all_categories') }} ({{ $places->count() }})
            </button>
            @foreach($placeCategories as $catInfo)
                <button
                    type="button"
                    data-catalog-cat="{{ $catInfo['name'] }}"
                    class="catalog-cat-btn rounded-full border border-gray-200 bg-white px-3.5 py-1.5 text-xs sm:text-sm font-medium text-gink hover:border-blue-300 hover:bg-blue-50/50 transition"
                >
                    {{ $catInfo['label'] }} <span class="opacity-70">({{ $catInfo['count'] }})</span>
                </button>
            @endforeach
        </div>

        {{-- Status Summary Row --}}
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4 text-xs text-gmuted">
            <span id="catalog-status-text">{{ __('ui.catalog_showing', ['shown' => min(12, $places->count()), 'total' => $places->count()]) }}</span>
            <button type="button" id="catalog-quick-toggle-btn" class="font-medium text-gblue hover:underline">
                {{ __('ui.catalog_show_all', ['total' => $places->count()]) }}
            </button>
        </div>

        {{-- Places Grid --}}
        <div id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"></div>

        {{-- Pagination / Show All / Collapse Controls --}}
        <div id="catalog-pagination-bar" class="mt-7 flex flex-wrap items-center justify-center gap-3">
            <button
                type="button"
                id="catalog-load-more-btn"
                class="inline-flex items-center gap-2 rounded-full bg-gblue px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 active:scale-[0.99] transition"
            >
                <span>{{ __('ui.catalog_show_more', ['next' => 12, 'remaining' => max(0, $places->count() - 12)]) }}</span>
            </button>

            <button
                type="button"
                id="catalog-show-all-btn"
                class="inline-flex items-center gap-2 rounded-full border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gink hover:border-gblue hover:text-gblue transition"
            >
                <span>{{ __('ui.catalog_show_all', ['total' => $places->count()]) }}</span>
            </button>

            <button
                type="button"
                id="catalog-collapse-btn"
                class="hidden inline-flex items-center gap-2 rounded-full border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gmuted hover:text-gink hover:bg-gray-50 transition"
            >
                <span>{{ __('ui.catalog_collapse', ['size' => 12]) }}</span>
            </button>
        </div>

        {{-- Empty filter state --}}
        <div id="catalog-empty" class="hidden rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center">
            <p class="text-sm font-semibold text-gink">{{ __('ui.catalog_empty_title') }}</p>
            <p class="mt-1 text-xs text-gmuted">{{ __('ui.catalog_empty_sub') }}</p>
            <button type="button" id="catalog-reset-btn" class="mt-4 rounded-full bg-gblue px-4 py-2 text-xs font-medium text-white hover:bg-blue-700 transition">
                {{ __('ui.catalog_reset_btn') }}
            </button>
        </div>

        {{-- Honest data note --}}
        <p class="mt-7 text-xs text-gmuted leading-relaxed text-center max-w-3xl mx-auto">
            {{ __('ui.catalog_disclaimer') }}
        </p>
    </div>
</section>
