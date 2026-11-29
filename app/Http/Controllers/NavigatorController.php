<?php

namespace App\Http\Controllers;

use App\Exceptions\GeminiApiException;
use App\Http\Middleware\SetLocale;
use App\Models\KhujandPlace;
use App\Models\LocalCategory;
use App\Models\SearchQuery;
use App\Services\GeminiNavigatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class NavigatorController extends Controller
{
    public function __construct(
        protected GeminiNavigatorService $geminiService
    ) {
    }

    /**
     * Render the main Google-style search page and Khujand places catalog in active locale (default: en).
     */
    public function index(Request $request): View
    {
        $currentLocale = app()->getLocale();
        $ui = __('ui');
        $categoryLabels = is_array($ui['categories'] ?? null) ? $ui['categories'] : [];

        $history = SearchQuery::query()
            ->latest('id')
            ->limit(30)
            ->get()
            ->map(fn (SearchQuery $item) => $item->toHistorySummary())
            ->values();

        $categories = LocalCategory::query()
            ->orderBy('id')
            ->get();

        $places = KhujandPlace::query()
            ->orderBy('id')
            ->get()
            ->map(function (KhujandPlace $place) use ($categoryLabels): array {
                $arr = $place->toFrontendArray();
                $arr['category_label'] = $categoryLabels[$arr['category']] ?? $arr['category'];

                return $arr;
            })
            ->values();

        $placeCategories = $places
            ->groupBy('category')
            ->map(fn ($group, $name) => [
                'name' => $name,
                'label' => $categoryLabels[$name] ?? $name,
                'count' => $group->count(),
            ])
            ->values();

        $exampleChips = collect((array) ($ui['example_chips'] ?? []))
            ->map(fn (string $q) => ['query' => $q])
            ->values()
            ->all();

        $initialRecord = null;
        if ($request->filled('query_id')) {
            $found = SearchQuery::query()->find((int) $request->query('query_id'));
            if ($found) {
                $initialRecord = $found->toFrontendPayload();
            }
        }

        return view('navigator.index', [
            'currentLocale' => $currentLocale,
            'i18n' => $ui,
            'exampleChips' => $exampleChips,
            'historyItems' => $history,
            'categories' => $categories,
            'places' => $places,
            'placeCategories' => $placeCategories,
            'initialRecord' => $initialRecord,
            'geminiConfigured' => trim((string) config('services.gemini.api_key')) !== '',
            'geminiModel' => (string) config('services.gemini.model', 'gemini-2.5-flash'),
            'geminiTtsVoice' => (string) config('services.gemini.tts_voice', 'Aoede'),
        ]);
    }

    /**
     * Persist selected UI language in session + cookie (AJAX).
     */
    public function setLocale(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lang' => ['required', 'string', 'in:en,ru,tg'],
        ]);

        $lang = $validated['lang'];
        app()->setLocale($lang);
        $request->session()->put('app_locale', $lang);

        return response()
            ->json(['success' => true, 'locale' => $lang])
            ->cookie(SetLocale::COOKIE_NAME, $lang, 60 * 24 * 365, '/', null, false, false);
    }

    /**
     * Persist selected UI language via GET link and redirect cleanly.
     */
    public function switchLocale(Request $request, string $lang): RedirectResponse
    {
        if (!in_array($lang, SetLocale::SUPPORTED_LOCALES, true)) {
            $lang = SetLocale::DEFAULT_LOCALE;
        }

        app()->setLocale($lang);
        $request->session()->put('app_locale', $lang);

        $redirectParams = [];
        if ($request->filled('query_id')) {
            $redirectParams['query_id'] = (int) $request->query('query_id');
        }

        return redirect()
            ->route('navigator.index', $redirectParams)
            ->cookie(SetLocale::COOKIE_NAME, $lang, 60 * 24 * 365, '/', null, false, false);
    }

    /**
     * Handle a text search request (EN / RU / TJ) via Google Gemini API and persist it in MySQL.
     */
    public function search(Request $request): JsonResponse
    {
        $lang = $this->resolveRequestLang($request);
        app()->setLocale($lang);

        $validated = $request->validate([
            'query' => ['required', 'string', 'min:5', 'max:1000'],
            'lang' => ['nullable', 'string', 'in:en,ru,tg'],
        ], [
            'query.required' => __('ui.val_query_required'),
            'query.min' => __('ui.val_query_min'),
            'query.max' => __('ui.val_query_max'),
        ]);

        $userQuery = trim($validated['query']);

        try {
            $result = $this->geminiService->generatePlan($userQuery, $lang);

            $record = SearchQuery::create([
                'user_query' => $userQuery,
                'child_age' => $result['child_age'],
                'gemini_response_json' => json_encode(
                    $result['plan'],
                    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
                ),
            ]);

            return response()->json([
                'success' => true,
                'detected_language' => $result['detected_language'] ?? $lang,
                'record' => $record->toFrontendPayload(),
                'history_item' => $record->toHistorySummary(),
            ]);
        } catch (GeminiApiException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $e->getStatusCode());
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => __('ui.err_generic_search'),
            ], 500);
        }
    }

    /**
     * Handle a multimodal voice recording (FormData audio file or base64 JSON) directly via Google Gemini API.
     */
    public function searchVoice(Request $request): JsonResponse
    {
        $lang = $this->resolveRequestLang($request);
        app()->setLocale($lang);

        $audioBase64 = '';
        $mimeType = 'audio/webm';

        if ($request->hasFile('audio')) {
            $request->validate([
                'audio' => ['required', 'file', 'max:15360'],
                'mime_type' => ['nullable', 'string', 'max:120'],
                'lang' => ['nullable', 'string', 'in:en,ru,tg'],
            ], [
                'audio.required' => __('ui.val_audio_required'),
                'audio.max' => __('ui.val_audio_max'),
            ]);

            $file = $request->file('audio');
            $rawBytes = file_get_contents($file->getRealPath());
            if ($rawBytes === false || strlen($rawBytes) < 100) {
                return response()->json([
                    'success' => false,
                    'message' => __('ui.val_audio_short'),
                ], 422);
            }

            $audioBase64 = base64_encode($rawBytes);
            $mimeType = (string) ($request->input('mime_type') ?: $file->getClientMimeType() ?: 'audio/webm');
        } else {
            $validated = $request->validate([
                'audio_base64' => ['required', 'string', 'min:100'],
                'mime_type' => ['nullable', 'string', 'max:120'],
                'lang' => ['nullable', 'string', 'in:en,ru,tg'],
            ], [
                'audio_base64.required' => __('ui.val_audio_required'),
                'audio_base64.min' => __('ui.val_audio_short'),
            ]);

            $audioBase64 = trim($validated['audio_base64']);
            $mimeType = (string) ($validated['mime_type'] ?? 'audio/webm');
        }

        try {
            $result = $this->geminiService->analyzeVoiceQuery($audioBase64, $mimeType, $lang);
            $transcribedQuery = $result['transcribed_query'];

            $record = SearchQuery::create([
                'user_query' => $transcribedQuery,
                'child_age' => $result['child_age'],
                'gemini_response_json' => json_encode(
                    $result['plan'],
                    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
                ),
            ]);

            return response()->json([
                'success' => true,
                'transcribed_query' => $transcribedQuery,
                'detected_language' => $result['detected_language'] ?? $lang,
                'record' => $record->toFrontendPayload(),
                'history_item' => $record->toHistorySummary(),
            ]);
        } catch (GeminiApiException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $e->getStatusCode());
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => __('ui.err_generic_voice'),
            ], 500);
        }
    }

    /**
     * Synthesize speech via Google Gemini TTS (`POST /speak`) and return playable base64 WAV audio.
     */
    public function speak(Request $request): JsonResponse
    {
        $lang = $this->resolveRequestLang($request);
        app()->setLocale($lang);

        $validated = $request->validate([
            'text' => ['required', 'string', 'min:2', 'max:1500'],
            'language' => ['nullable', 'string', 'in:tg,ru,en'],
            'voice' => ['nullable', 'string', 'max:32'],
        ], [
            'text.required' => __('ui.val_text_required'),
        ]);

        try {
            $audio = $this->geminiService->synthesizeSpeech(
                $validated['text'],
                $validated['language'] ?? $lang,
                $validated['voice'] ?? null
            );

            return response()->json([
                'success' => true,
                'audio_base64' => $audio['audio_base64'],
                'mime_type' => $audio['mime_type'],
                'model_used' => $audio['model_used'],
                'voice' => $audio['voice'],
            ]);
        } catch (GeminiApiException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $e->getStatusCode());
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => __('ui.err_generic_tts'),
            ], 503);
        }
    }

    /**
     * Return verified Khujand places catalog from MySQL with localized category labels.
     */
    public function places(Request $request): JsonResponse
    {
        $categoryLabels = (array) __('ui.categories');

        $places = KhujandPlace::query()
            ->orderBy('id')
            ->get()
            ->map(function (KhujandPlace $place) use ($categoryLabels): array {
                $arr = $place->toFrontendArray();
                $arr['category_label'] = $categoryLabels[$arr['category']] ?? $arr['category'];

                return $arr;
            })
            ->values();

        return response()->json([
            'success' => true,
            'locale' => app()->getLocale(),
            'count' => $places->count(),
            'places' => $places,
        ]);
    }

    /**
     * Return saved search history from MySQL.
     */
    public function history(): JsonResponse
    {
        $items = SearchQuery::query()
            ->latest('id')
            ->limit(50)
            ->get()
            ->map(fn (SearchQuery $item) => $item->toHistorySummary())
            ->values();

        return response()->json([
            'success' => true,
            'items' => $items,
        ]);
    }

    /**
     * Load a specific saved plan from MySQL by ID in 1 click.
     */
    public function showHistory(SearchQuery $searchQuery): JsonResponse
    {
        return response()->json([
            'success' => true,
            'record' => $searchQuery->toFrontendPayload(),
        ]);
    }

    protected function resolveRequestLang(Request $request): string
    {
        $candidate = strtolower((string) ($request->input('lang') ?: $request->header('X-App-Locale') ?: app()->getLocale()));

        return in_array($candidate, SetLocale::SUPPORTED_LOCALES, true)
            ? $candidate
            : SetLocale::DEFAULT_LOCALE;
    }
}
