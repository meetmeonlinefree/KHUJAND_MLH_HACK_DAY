{{-- Slide-over Drawer: Query History (MySQL) — Localized EN / RU / TJ --}}
<div id="history-drawer" class="no-print fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="history-drawer-title">
    <div data-close-history class="absolute inset-0 bg-black/35 backdrop-blur-[1px]"></div>

    <div class="absolute right-0 top-0 bottom-0 w-full max-w-md bg-white shadow-2xl border-l border-gray-200 flex flex-col">
        {{-- Drawer header --}}
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <div>
                <h2 id="history-drawer-title" class="font-display text-base font-bold text-gink flex items-center gap-2">
                    <svg class="h-5 w-5 text-gblue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ __('ui.history_title') }}
                </h2>
                <p class="text-xs text-gmuted mt-0.5">{{ __('ui.history_sub') }}</p>
            </div>
            <button type="button" data-close-history class="rounded-full p-2 text-gmuted hover:bg-gray-100 hover:text-gink transition" aria-label="{{ __('ui.voice_cancel') }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Filter input --}}
        <div class="px-5 py-3 border-b border-gray-100 bg-gray-50/70">
            <div class="relative">
                <svg class="h-4 w-4 text-gmuted absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input
                    id="history-filter-input"
                    type="text"
                    placeholder="{{ __('ui.history_filter_placeholder') }}"
                    class="w-full rounded-full border border-gray-200 bg-white pl-9 pr-4 py-2 text-sm text-gink placeholder:text-gray-400 focus:border-gblue focus:outline-none focus:ring-2 focus:ring-blue-100"
                >
            </div>
        </div>

        {{-- History list --}}
        <div id="history-list" class="flex-1 overflow-y-auto p-4 space-y-2.5"></div>

        <div class="border-t border-gray-100 px-5 py-3 bg-gray-50/60 flex items-center justify-between text-xs text-gmuted">
            <span>{{ __('ui.history_table_label') }} <code class="font-mono text-gray-700">search_queries</code></span>
            <button type="button" id="refresh-history-btn" class="inline-flex items-center gap-1 text-gblue font-medium hover:underline">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                {{ __('ui.history_refresh') }}
            </button>
        </div>
    </div>
</div>
