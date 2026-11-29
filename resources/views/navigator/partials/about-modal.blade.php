{{-- Modal: About & Problem (Localized EN / RU / TJ) --}}
<div id="about-modal" class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-[2px] p-4" role="dialog" aria-modal="true" aria-labelledby="about-modal-title">
    <div class="relative w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-2xl border border-gray-100">
        {{-- Modal header --}}
        <div class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white/95 backdrop-blur px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-gblue">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
                    </svg>
                </div>
                <div>
                    <h2 id="about-modal-title" class="font-display text-lg font-bold text-gink">{{ __('ui.about_title') }}</h2>
                    <p class="text-xs text-gmuted">{{ __('ui.about_sub') }}</p>
                </div>
            </div>
            <button type="button" data-close-about class="rounded-full p-2 text-gmuted hover:bg-gray-100 hover:text-gink transition" aria-label="{{ __('ui.voice_cancel') }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Modal body --}}
        <div class="p-6 space-y-6">
            {{-- About --}}
            <div class="rounded-2xl bg-gradient-to-br from-blue-50/80 via-white to-emerald-50/50 border border-blue-100 p-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-semibold text-gblue shadow-sm border border-blue-100 mb-3">
                    <span class="h-2 w-2 rounded-full bg-gblue"></span>
                    {{ __('ui.about_badge') }}
                </span>
                <p class="text-sm sm:text-base leading-relaxed text-gink">
                    {!! __('ui.about_desc_html') !!}
                </p>
            </div>

            {{-- Problem vs Solution --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-2xl border border-red-100 bg-red-50/40 p-5">
                    <div class="flex items-center gap-2 text-red-700 font-semibold text-sm mb-2.5">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        {{ __('ui.problem_title') }}
                    </div>
                    <p class="text-sm leading-relaxed text-gray-700">
                        {{ __('ui.problem_desc') }}
                    </p>
                </div>

                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-5">
                    <div class="flex items-center gap-2 text-emerald-700 font-semibold text-sm mb-2.5">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ __('ui.solution_title') }}
                    </div>
                    <p class="text-sm leading-relaxed text-gray-700">
                        {!! __('ui.solution_desc_html') !!}
                    </p>
                </div>
            </div>

            {{-- Audience --}}
            <div class="rounded-2xl border border-gray-200 bg-gray-50/70 p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gink">{{ __('ui.audience_title') }}</h3>
                    <p class="text-sm text-gmuted mt-0.5">
                        {!! __('ui.audience_desc_html') !!}
                    </p>
                </div>
            </div>

            {{-- Local Khujand Database Overview --}}
            @if(isset($placeCategories) && $placeCategories->isNotEmpty())
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-semibold text-gink">{{ __('ui.about_db_heading') }} (<code class="text-xs font-normal text-gmuted">khujand_places</code>)</h3>
                        <span class="text-xs text-gmuted">{{ __('ui.about_db_counts', ['places' => $places->count(), 'categories' => $placeCategories->count()]) }}</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($placeCategories as $catInfo)
                            <div class="rounded-xl border border-gray-200 px-3.5 py-2.5 bg-white flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-gink">{{ $catInfo['label'] }}</span>
                                <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 rounded-full px-2.5 py-0.5 shrink-0">{{ $catInfo['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="border-t border-gray-100 bg-gray-50/60 px-6 py-3.5 flex items-center justify-between">
            <span class="text-xs text-gmuted">{{ __('ui.about_model_footer') }} <strong>{{ $geminiModel }}</strong> · Laravel + MySQL</span>
            <button type="button" data-close-about class="rounded-full bg-gblue px-5 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
                {{ __('ui.about_close_cta') }}
            </button>
        </div>
    </div>
</div>
