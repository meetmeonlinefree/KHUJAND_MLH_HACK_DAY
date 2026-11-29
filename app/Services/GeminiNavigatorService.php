<?php

namespace App\Services;

use App\Exceptions\GeminiApiException;
use App\Models\KhujandPlace;
use App\Models\LocalCategory;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeminiNavigatorService
{
    protected string $endpointTemplate = 'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent';

    /**
     * Send a text parent request (EN / RU / TJ) to Google Gemini API and return a normalized structured plan
     * grounded in the verified MySQL catalog of Khujand places.
     *
     * @throws GeminiApiException
     */
    public function generatePlan(string $userQuery, ?string $preferredLocale = null): array
    {
        $locale = $this->normalizeLocale($preferredLocale ?: app()->getLocale());
        $places = $this->loadKhujandPlaces();
        $localeName = $this->localeDisplayName($locale);

        $payload = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => $this->buildSystemPrompt($places, false, $locale)],
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        [
                            'text' => "Active UI language: {$localeName} ({$locale}).\n"
                                . "Parent query from Khujand:\n"
                                . trim($userQuery)
                                . "\n\nRespond strictly in the query's language if clearly written in English, Russian, or Tajik; otherwise respond in {$localeName} ({$locale}). Return strictly valid JSON matching the schema.",
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.45,
                'responseMimeType' => 'application/json',
                'responseSchema' => $this->responseSchema(false),
            ],
        ];

        $result = $this->requestStructuredJson($payload);
        $normalized = $this->normalizeResponse($result['decoded'], $userQuery, $places, $locale);
        $normalized['model_used'] = $result['model_used'];

        return $normalized;
    }

    /**
     * Analyze a multimodal audio recording directly via Google Gemini API (English / Russian / Tajik):
     * transcribes speech into `transcribed_query`, detects `detected_language` ("en"|"ru"|"tg"),
     * and generates the full structured plan + `voice_summary` strictly in that language.
     *
     * @throws GeminiApiException
     */
    public function analyzeVoiceQuery(string $audioBase64, string $mimeType = 'audio/webm', ?string $preferredLocale = null): array
    {
        $locale = $this->normalizeLocale($preferredLocale ?: app()->getLocale());
        $localeName = $this->localeDisplayName($locale);

        $cleanBase64 = trim($audioBase64);
        if ($cleanBase64 === '') {
            throw new GeminiApiException(__('ui.err_voice_empty_audio'), 422);
        }

        // Normalize MIME type (strip codec params like ";codecs=opus" for broad Gemini inlineData compatibility)
        $cleanMime = trim(explode(';', $mimeType)[0] ?? 'audio/webm');
        if ($cleanMime === '' || !str_starts_with($cleanMime, 'audio/')) {
            $cleanMime = 'audio/webm';
        }

        $places = $this->loadKhujandPlaces();

        $payload = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => $this->buildSystemPrompt($places, true, $locale)],
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        [
                            'inlineData' => [
                                'mimeType' => $cleanMime,
                                'data' => $cleanBase64,
                            ],
                        ],
                        [
                            'text' => "Active UI default language: {$localeName} ({$locale}).\n"
                                . "Listen to this voice recording from a parent in Khujand:\n"
                                . "1) Transcribe the user's speech verbatim into `transcribed_query` in its spoken language (English, Russian, or Tajik).\n"
                                . "2) Set `detected_language` strictly to \"en\", \"ru\", or \"tg\" (if ambiguous, use \"{$locale}\").\n"
                                . "3) Generate ALL remaining JSON fields (`summary`, `voice_summary`, `recommended_activities`, `weekly_plan`, `safety_questions`, `preparation_checklist`) STRICTLY in that same language!\n"
                                . "If the audio is too quiet or unclear, state that honestly in `transcribed_query` in {$localeName} and still provide a helpful general plan.",
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.4,
                'responseMimeType' => 'application/json',
                'responseSchema' => $this->responseSchema(true),
            ],
        ];

        $result = $this->requestStructuredJson($payload);
        $decoded = $result['decoded'];

        $transcribed = trim((string) ($decoded['transcribed_query'] ?? ''));
        if ($transcribed === '') {
            throw new GeminiApiException(__('ui.err_voice_unintelligible'), 422);
        }

        $normalized = $this->normalizeResponse($decoded, $transcribed, $places, $locale);
        $normalized['transcribed_query'] = $transcribed;
        $normalized['model_used'] = $result['model_used'];

        return $normalized;
    }

    /**
     * Synthesize natural spoken audio using Google Gemini TTS (`responseModalities: ["AUDIO"]`).
     * Automatically wraps raw PCM L16 responses in a valid WAV header so HTML5 <audio> plays seamlessly.
     *
     * @return array{audio_base64: string, mime_type: string, model_used: string, voice: string}
     *
     * @throws GeminiApiException
     */
    public function synthesizeSpeech(string $text, ?string $language = null, ?string $voiceName = null): array
    {
        $apiKey = $this->requireApiKey();
        $cleanText = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);

        if ($cleanText === '') {
            throw new GeminiApiException('Нет текста для озвучки.', 422);
        }

        // Keep TTS concise and snappy for instant playback
        if (mb_strlen($cleanText) > 1200) {
            $cleanText = mb_substr($cleanText, 0, 1197) . '...';
        }

        $primaryTtsModel = trim((string) config('services.gemini.tts_model', 'gemini-2.5-flash-preview-tts'));
        $fallbackTtsModels = (array) config('services.gemini.tts_fallback_models', []);
        $voice = trim((string) ($voiceName ?: config('services.gemini.tts_voice', 'Aoede')));
        $timeout = (int) config('services.gemini.timeout', 45);

        $allowedVoices = ['Aoede', 'Puck', 'Kore', 'Charon', 'Fenrir', 'Leda', 'Orus', 'Zephyr'];
        if (!in_array($voice, $allowedVoices, true)) {
            $voice = 'Aoede';
        }

        $modelsToTry = array_values(array_unique(array_filter(array_merge([$primaryTtsModel], $fallbackTtsModels))));
        $lastException = null;

        foreach ($modelsToTry as $index => $model) {
            $hasNextFallback = $index < count($modelsToTry) - 1;
            $url = sprintf($this->endpointTemplate, urlencode($model));

            // gemini-2.5-flash-preview-tts expects an explicit read-aloud style cue before the colon;
            // newer 3.x TTS models speak plain text directly without a prefix.
            $ttsPrompt = str_contains($model, '2.5-flash')
                ? "Say warmly and clearly: {$cleanText}"
                : $cleanText;

            $payload = [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $ttsPrompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseModalities' => ['AUDIO'],
                    'speechConfig' => [
                        'voiceConfig' => [
                            'prebuiltVoiceConfig' => [
                                'voiceName' => $voice,
                            ],
                        ],
                    ],
                ],
            ];

            try {
                $response = Http::timeout($timeout)
                    ->connectTimeout(12)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($url, $payload);
            } catch (ConnectionException $e) {
                Log::warning('Gemini TTS connection error', ['model' => $model, 'error' => $e->getMessage()]);
                $lastException = new GeminiApiException('Не удалось подключиться к голосовому сервису Gemini TTS.', 503, $e);
                if ($hasNextFallback) {
                    continue;
                }
                throw $lastException;
            } catch (Throwable $e) {
                Log::error('Unexpected Gemini TTS error', ['model' => $model, 'error' => $e->getMessage()]);
                throw new GeminiApiException('Ошибка при генерации голоса Gemini.', 503, $e);
            }

            if ($response->failed()) {
                $status = $response->status();
                $apiMessage = (string) data_get($response->json(), 'error.message', '');

                Log::warning('Gemini TTS non-2xx status', [
                    'status' => $status,
                    'model' => $model,
                    'error_message' => $apiMessage,
                ]);

                if (in_array($status, [401, 403], true)) {
                    throw new GeminiApiException('Ключ GEMINI_API_KEY недействителен или ограничен для TTS.', 502);
                }

                $lastException = new GeminiApiException(
                    $status === 429
                        ? 'Достигнут лимит запросов Gemini TTS.'
                        : 'Голосовая модель Gemini временно недоступна (код ' . $status . ').',
                    $status === 429 ? 429 : 503
                );

                if ($hasNextFallback) {
                    continue;
                }

                throw $lastException;
            }

            $audioPart = $this->extractAudioInlineData($response->json());
            if (!$audioPart) {
                Log::warning('Gemini TTS returned no inlineData audio', ['model' => $model]);
                $lastException = new GeminiApiException('Модель Gemini TTS не вернула аудиоданные.', 502);
                if ($hasNextFallback) {
                    continue;
                }
                throw $lastException;
            }

            $rawMime = $audioPart['mime_type'];
            $base64Data = $audioPart['data'];

            // Convert raw PCM L16 (e.g. "audio/L16;codec=pcm;rate=24000") into browser-playable WAV
            if (stripos($rawMime, 'l16') !== false || stripos($rawMime, 'pcm') !== false) {
                $sampleRate = 24000;
                $channels = 1;
                if (preg_match('/rate=(\d+)/i', $rawMime, $rateMatch)) {
                    $sampleRate = (int) $rateMatch[1];
                }
                if (preg_match('/channels=(\d+)/i', $rawMime, $chanMatch)) {
                    $channels = (int) $chanMatch[1];
                }

                $pcmBytes = base64_decode($base64Data, true);
                if ($pcmBytes === false || $pcmBytes === '') {
                    throw new GeminiApiException('Не удалось декодировать аудиопоток Gemini TTS.', 502);
                }

                $wavBytes = $this->wrapPcmAsWav($pcmBytes, $sampleRate, $channels, 16);
                $base64Data = base64_encode($wavBytes);
                $rawMime = 'audio/wav';
            }

            return [
                'audio_base64' => $base64Data,
                'mime_type' => $rawMime,
                'model_used' => $model,
                'voice' => $voice,
            ];
        }

        throw $lastException ?? new GeminiApiException('Голосовая модель Gemini временно недоступна.', 503);
    }

    /**
     * Send a structured JSON generation request across primary + fallback Gemini models.
     *
     * @return array{decoded: array, model_used: string}
     *
     * @throws GeminiApiException
     */
    protected function requestStructuredJson(array $payload): array
    {
        $apiKey = $this->requireApiKey();
        $primaryModel = trim((string) config('services.gemini.model', 'gemini-2.5-flash')) ?: 'gemini-2.5-flash';
        $fallbackModels = (array) config('services.gemini.fallback_models', []);
        $timeout = (int) config('services.gemini.timeout', 45);

        $modelsToTry = array_values(array_unique(array_filter(array_merge([$primaryModel], $fallbackModels))));
        $lastException = null;

        foreach ($modelsToTry as $index => $model) {
            $hasNextFallback = $index < count($modelsToTry) - 1;
            $url = sprintf($this->endpointTemplate, urlencode($model));

            try {
                $response = Http::timeout($timeout)
                    ->connectTimeout(12)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($url, $payload);
            } catch (ConnectionException $e) {
                Log::warning('Gemini API connection error', [
                    'model' => $model,
                    'error' => $e->getMessage(),
                ]);

                $lastException = new GeminiApiException(__('ui.err_gemini_connect'), 503, $e);

                if ($hasNextFallback) {
                    continue;
                }

                throw $lastException;
            } catch (Throwable $e) {
                Log::error('Unexpected error calling Gemini API', [
                    'model' => $model,
                    'error' => $e->getMessage(),
                ]);

                throw new GeminiApiException(__('ui.err_gemini_unexpected'), 503, $e);
            }

            if ($response->failed()) {
                $status = $response->status();
                $apiMessage = (string) data_get($response->json(), 'error.message', '');

                Log::warning('Gemini API returned non-2xx status', [
                    'status' => $status,
                    'model' => $model,
                    'error_message' => $apiMessage,
                ]);

                if (in_array($status, [400, 401, 403], true)) {
                    $hint = str_contains(strtolower($apiMessage), 'api key') || $status !== 400
                        ? __('ui.err_gemini_auth')
                        : __('ui.err_gemini_rejected');

                    throw new GeminiApiException($hint, 502);
                }

                if ($status === 404) {
                    $lastException = new GeminiApiException(__('ui.err_gemini_404', ['model' => $model]), 502);

                    if ($hasNextFallback) {
                        continue;
                    }

                    throw $lastException;
                }

                if ($status === 429) {
                    $lastException = new GeminiApiException(__('ui.err_gemini_429'), 429);

                    if ($hasNextFallback) {
                        continue;
                    }

                    throw $lastException;
                }

                $lastException = new GeminiApiException(__('ui.err_gemini_5xx', ['status' => $status]), 503);

                if ($hasNextFallback && $status >= 500) {
                    continue;
                }

                throw $lastException;
            }

            $body = $response->json();
            $rawText = $this->extractResponseText($body);

            if ($rawText === '') {
                Log::warning('Gemini API returned empty text payload', [
                    'model' => $model,
                    'body' => $body,
                ]);

                $lastException = new GeminiApiException(__('ui.err_gemini_empty'), 502);

                if ($hasNextFallback) {
                    continue;
                }

                throw $lastException;
            }

            $decoded = $this->decodeJson($rawText);

            if (!is_array($decoded)) {
                Log::warning('Failed to decode Gemini JSON response', [
                    'model' => $model,
                    'raw' => $rawText,
                ]);

                $lastException = new GeminiApiException(__('ui.err_gemini_json'), 502);

                if ($hasNextFallback) {
                    continue;
                }

                throw $lastException;
            }

            return [
                'decoded' => $decoded,
                'model_used' => $model,
            ];
        }

        throw $lastException ?? new GeminiApiException(__('ui.err_gemini_unexpected'), 503);
    }

    protected function requireApiKey(): string
    {
        $apiKey = trim((string) config('services.gemini.api_key'));
        if ($apiKey === '') {
            throw new GeminiApiException(__('ui.err_gemini_no_key'), 422);
        }

        return $apiKey;
    }

    protected function normalizeLocale(?string $locale): string
    {
        $code = strtolower(trim((string) $locale));

        return in_array($code, ['en', 'ru', 'tg'], true) ? $code : 'en';
    }

    protected function localeDisplayName(string $locale): string
    {
        return match ($locale) {
            'ru' => 'Russian',
            'tg' => 'Tajik (Тоҷикӣ)',
            default => 'English',
        };
    }

    /**
     * Extract audio inlineData part from Gemini TTS response.
     *
     * @return ?array{mime_type: string, data: string}
     */
    protected function extractAudioInlineData(?array $body): ?array
    {
        $parts = (array) data_get($body, 'candidates.0.content.parts', []);

        foreach ($parts as $part) {
            if (!is_array($part)) {
                continue;
            }
            $inline = $part['inlineData'] ?? $part['inline_data'] ?? null;
            if (is_array($inline) && !empty($inline['data'])) {
                return [
                    'mime_type' => (string) ($inline['mimeType'] ?? $inline['mime_type'] ?? 'audio/L16;codec=pcm;rate=24000'),
                    'data' => (string) $inline['data'],
                ];
            }
        }

        return null;
    }

    /**
     * Wrap raw signed 16-bit little-endian PCM bytes in a standard RIFF/WAVE header.
     */
    protected function wrapPcmAsWav(string $pcmBytes, int $sampleRate = 24000, int $channels = 1, int $bitsPerSample = 16): string
    {
        $dataSize = strlen($pcmBytes);
        $byteRate = $sampleRate * $channels * ($bitsPerSample / 8);
        $blockAlign = $channels * ($bitsPerSample / 8);
        $riffChunkSize = 36 + $dataSize;

        $header = pack(
            'A4VA4A4VvvVVvvA4V',
            'RIFF',
            $riffChunkSize,
            'WAVE',
            'fmt ',
            16,
            1, // PCM format
            $channels,
            $sampleRate,
            (int) $byteRate,
            (int) $blockAlign,
            $bitsPerSample,
            'data',
            $dataSize
        );

        return $header . $pcmBytes;
    }

    /**
     * Load verified Khujand places from MySQL.
     *
     * @return Collection<int, KhujandPlace>
     */
    protected function loadKhujandPlaces(): Collection
    {
        try {
            return KhujandPlace::query()->orderBy('id')->get();
        } catch (Throwable $e) {
            return collect();
        }
    }

    /**
     * Extract text output from Gemini response parts, ignoring thinking/thought parts if present.
     */
    protected function extractResponseText(?array $body): string
    {
        $parts = (array) data_get($body, 'candidates.0.content.parts', []);

        foreach ($parts as $part) {
            if (!is_array($part)) {
                continue;
            }
            if (!empty($part['thought'])) {
                continue;
            }
            if (isset($part['text']) && is_string($part['text']) && trim($part['text']) !== '') {
                return trim($part['text']);
            }
        }

        return trim((string) data_get($body, 'candidates.0.content.parts.0.text', ''));
    }

    /**
     * Build the system prompt enriched with both local_categories and real khujand_places from MySQL.
     *
     * @param Collection<int, KhujandPlace> $places
     */
    protected function buildSystemPrompt(Collection $places, bool $isVoiceMode = false, string $preferredLocale = 'en'): string
    {
        $categoriesContext = $this->formatKhujandCategoriesContext();
        $placesContext = $this->formatKhujandPlacesContext($places);
        $localeName = $this->localeDisplayName($preferredLocale);

        $voiceExtra = $isVoiceMode
            ? "\nVoice Query Mode:\n- Transcribe the user's speech accurately into `transcribed_query` in its original spoken language (English, Russian, or Tajik).\n- Set `detected_language` strictly to `\"en\"`, `\"ru\"`, or `\"tg\"` (if unclear, use `\"{$preferredLocale}\"`).\n- Generate ALL text fields (`summary`, `voice_summary`, `recommended_activities`, `weekly_plan`, `safety_questions`, `preparation_checklist`) STRICTLY in that same language!"
            : '';

        return <<<PROMPT
You are "Khujand Activities & Clubs Navigator" (Team Neuronit, Khujand Hack Day '26, Smart City track).
Your mission is to help parents of children and teens aged 5–16 in Khujand (Tajikistan) find real, safe clubs and sections in 1 minute, build a balanced weekly schedule without overload, prepare 5 safety questions for the coach/admin, and provide a 5-item first-day preparation checklist.

Language Rules (CRITICAL):
- The active default UI language is: {$localeName} (`{$preferredLocale}`).
- Support queries in English (`en`), Russian (`ru`), and Tajik (`tg` / Тоҷикӣ).
- If the user clearly writes or speaks in English, Russian, or Tajik, ALWAYS respect the user's language, set `detected_language` accordingly (`"en"`, `"ru"`, or `"tg"`), and write the ENTIRE JSON response strictly in that language!
- If the query language is ambiguous or very short, default strictly to {$localeName} (`{$preferredLocale}`).
- Keep official Khujand center names, street names, and landmarks recognizable and accurate.
- Provide `voice_summary`: a warm, natural 2–3 sentence spoken overview (no emojis, no bullet lists, no URLs) strictly in the resolved language.{$voiceExtra}

Khujand City Context:
- School shifts in Khujand: 1st shift (~08:00–13:00) and 2nd shift (~13:30–18:00). Always leave time for lunch, commute, homework, and sleep.
- Geography: Right & Left banks of the Syr Darya river (I. Somoni Ave, 18–20 mkr, 31–34 mkr, Gulbahor, Center, Panchshanbe). Avoid excessive daily travel.
- Budgets: realistic in Tajikistani Somoni (`TJS/month`, `сомони/мес`, or `сомонӣ/моҳ` matching the response language).
- Golden rule: NEVER overload the child! 2–3 well-balanced activities + 1–2 rest days.

Verified Khujand Catalog from MySQL (`khujand_places`):
{$placesContext}

Khujand Activity Categories Reference (`local_categories`):
{$categoriesContext}

Strict Grounding Rules for `khujand_places`:
1. In `recommended_activities` (3–4 items), FIRST prioritize real matching centers from `khujand_places` above and include their exact numeric `place_id`, real `address`, `phone`, and `website` WITHOUT fabricating anything!
2. If a specific niche isn't listed, you may suggest a realistic Khujand format with `place_id: 0` and honestly note in `phone` that contacts should be checked upon enrollment — NEVER invent fake phone numbers or addresses!
3. Return strictly valid JSON matching the provided schema.
PROMPT;
    }

    /**
     * Format verified Khujand places from MySQL for prompt grounding.
     *
     * @param Collection<int, KhujandPlace> $places
     */
    protected function formatKhujandPlacesContext(Collection $places): string
    {
        if ($places->isEmpty()) {
            return 'Каталог мест пока не заполнен — предлагай реалистичные форматы кружков в Худжанде без вымышленных контактов.';
        }

        return $places->map(function (KhujandPlace $place): string {
            return sprintf(
                "[ID:%d] %s | %s | %s | Адрес: %s | Тел: %s | График: %s | Сайт: %s",
                $place->id,
                $place->name,
                $place->category,
                $place->age_range,
                $place->address,
                $place->phone ?: 'Уточняется при записи',
                $place->schedule,
                $place->website ?: 'нет'
            );
        })->implode("\n");
    }

    /**
     * Load Khujand categories from MySQL for system prompt grounding.
     */
    protected function formatKhujandCategoriesContext(): string
    {
        try {
            $categories = LocalCategory::query()->orderBy('id')->get();
        } catch (Throwable $e) {
            $categories = collect();
        }

        if ($categories->isEmpty()) {
            return "- Робототехника и STEM (7–15 лет, 250–500 сомони/мес)\n"
                . "- IT и программирование (9–16 лет, 250–600 сомони/мес)\n"
                . "- Языковые курсы (6–16 лет, 180–400 сомони/мес)\n"
                . "- Спортивные секции и футбол (6–16 лет, 100–300 сомони/мес, ДЮСШ льготные)\n"
                . "- Плавание и гимнастика (5–14 лет, 200–450 сомони/мес)\n"
                . "- Творчество, рисование и музыка (5–15 лет, 120–350 сомони/мес)\n"
                . "- Шахматы и логика (6–16 лет, 100–250 сомони/мес)";
        }

        return $categories->map(function (LocalCategory $cat): string {
            return sprintf(
                '- %s (возраст: %s; бюджет: %s; график: %s). Контекст Худжанда: %s',
                $cat->name,
                $cat->typical_age_range,
                $cat->budget_range_tjs,
                $cat->schedule_notes,
                $cat->khujand_context
            );
        })->implode("\n");
    }

    /**
     * Strict Gemini JSON schema for structured responses (text & voice modes).
     */
    protected function responseSchema(bool $includeTranscription = false): array
    {
        $required = [
            'detected_language',
            'child_age',
            'summary',
            'voice_summary',
            'recommended_activities',
            'weekly_plan',
            'safety_questions',
            'preparation_checklist',
        ];

        $properties = [
            'detected_language' => [
                'type' => 'STRING',
                'description' => 'Код языка запроса: строго "tg" (таджикский), "ru" (русский) или "en" (английский).',
                'enum' => ['tg', 'ru', 'en'],
            ],
            'child_age' => [
                'type' => 'STRING',
                'description' => 'Возраст ребёнка из запроса (например "10 лет", "10 сола", "10 years" или "не указан").',
            ],
            'summary' => [
                'type' => 'STRING',
                'description' => 'Краткий вывод для родителя (1-2 предложения), почему этот план подходит, на языке запроса.',
            ],
            'voice_summary' => [
                'type' => 'STRING',
                'description' => 'Естественное голосовое резюме ответа из 2-3 коротких предложений для озвучки (без эмодзи и ссылок), строго на языке запроса.',
            ],
            'recommended_activities' => [
                'type' => 'ARRAY',
                'description' => 'Массив из 3-4 подходящих кружков/секций в Худжанде (с приоритетом центров из каталога).',
                'items' => [
                    'type' => 'OBJECT',
                    'required' => [
                        'place_id',
                        'title',
                        'category',
                        'why_it_fits',
                        'estimated_budget_tjs',
                        'schedule_hint',
                        'address',
                        'phone',
                        'website',
                    ],
                    'properties' => [
                        'place_id' => ['type' => 'INTEGER', 'description' => 'ID из каталога khujand_places или 0 если общий формат.'],
                        'title' => ['type' => 'STRING'],
                        'category' => ['type' => 'STRING'],
                        'why_it_fits' => ['type' => 'STRING'],
                        'estimated_budget_tjs' => ['type' => 'STRING'],
                        'schedule_hint' => ['type' => 'STRING'],
                        'address' => ['type' => 'STRING'],
                        'phone' => ['type' => 'STRING'],
                        'website' => ['type' => 'STRING'],
                    ],
                ],
            ],
            'weekly_plan' => [
                'type' => 'ARRAY',
                'description' => 'Сбалансированный недельный план без перегрузки с учётом школы и отдыха.',
                'items' => [
                    'type' => 'OBJECT',
                    'required' => ['day', 'time_slot', 'activity', 'rest_note'],
                    'properties' => [
                        'day' => ['type' => 'STRING'],
                        'time_slot' => ['type' => 'STRING'],
                        'activity' => ['type' => 'STRING'],
                        'rest_note' => ['type' => 'STRING'],
                    ],
                ],
            ],
            'safety_questions' => [
                'type' => 'ARRAY',
                'description' => 'Ровно 5 конкретных вопросов тренеру/администратору секции перед оплатой.',
                'items' => ['type' => 'STRING'],
            ],
            'preparation_checklist' => [
                'type' => 'ARRAY',
                'description' => 'Ровно 5 пунктов, что подготовить ребёнку и семье к первому занятию.',
                'items' => ['type' => 'STRING'],
            ],
        ];

        if ($includeTranscription) {
            array_unshift($required, 'transcribed_query');
            $properties = array_merge([
                'transcribed_query' => [
                    'type' => 'STRING',
                    'description' => 'Точная расшифровка речи пользователя на языке оригинала (таджикский, русский или английский).',
                ],
            ], $properties);
        }

        return [
            'type' => 'OBJECT',
            'required' => $required,
            'properties' => $properties,
        ];
    }

    /**
     * Decode JSON even if wrapped in accidental markdown fences.
     */
    protected function decodeJson(string $rawText): ?array
    {
        $trimmed = trim($rawText);

        if (str_starts_with($trimmed, '```')) {
            $trimmed = preg_replace('/^```(?:json)?\s*/i', '', $trimmed) ?? $trimmed;
            $trimmed = preg_replace('/\s*```$/', '', $trimmed) ?? $trimmed;
            $trimmed = trim($trimmed);
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Normalize response structure and hydrate verified KhujandPlace metadata from MySQL.
     *
     * @param Collection<int, KhujandPlace> $places
     */
    protected function normalizeResponse(array $decoded, string $userQuery, Collection $places, string $preferredLocale = 'en'): array
    {
        $detectedLanguage = strtolower(trim((string) ($decoded['detected_language'] ?? $preferredLocale)));
        if (!in_array($detectedLanguage, ['tg', 'ru', 'en'], true)) {
            $detectedLanguage = $preferredLocale;
        }

        $childAge = trim((string) ($decoded['child_age'] ?? ''));
        if ($childAge === '' || in_array(mb_strtolower($childAge), ['не указан', 'not specified', 'номаълум'], true)) {
            $childAge = $this->extractAgeFromQuery($userQuery, $detectedLanguage);
        }

        $placesById = $places->keyBy('id');

        $activities = [];
        foreach ((array) ($decoded['recommended_activities'] ?? []) as $item) {
            if (!is_array($item)) {
                continue;
            }

            $title = trim((string) ($item['title'] ?? 'Кружок / секция'));
            $category = trim((string) ($item['category'] ?? 'Развитие'));
            $placeId = (int) ($item['place_id'] ?? 0);

            /** @var ?KhujandPlace $matchedPlace */
            $matchedPlace = $placeId > 0 ? $placesById->get($placeId) : null;

            if (!$matchedPlace && $places->isNotEmpty()) {
                $matchedPlace = $this->findMatchingPlaceByTitle($title, $places);
            }

            if ($matchedPlace) {
                $placeData = $matchedPlace->toFrontendArray();
                $activities[] = [
                    'place_id' => $placeData['id'],
                    'is_verified_place' => true,
                    'title' => $title !== '' ? $title : $placeData['name'],
                    'place_name' => $placeData['name'],
                    'category' => $category !== '' ? $category : $placeData['category'],
                    'age_range' => $placeData['age_range'],
                    'why_it_fits' => trim((string) ($item['why_it_fits'] ?? '')),
                    'estimated_budget_tjs' => trim((string) ($item['estimated_budget_tjs'] ?? 'Уточняется при записи')),
                    'schedule_hint' => trim((string) ($item['schedule_hint'] ?? $placeData['schedule'])),
                    'address' => $placeData['address'],
                    'map_url' => $placeData['map_url'],
                    'phone' => $placeData['phone'],
                    'phone_href' => $placeData['phone_href'],
                    'website' => $placeData['website'],
                    'source_url' => $placeData['source_url'],
                    'logo_url' => $placeData['logo_url'],
                    'initials' => $placeData['initials'],
                    'illustration_key' => $placeData['illustration_key'],
                    'verification_note' => $placeData['verification_note'],
                ];
            } else {
                $rawAddress = trim((string) ($item['address'] ?? 'г. Худжанд (подбирается ближе к дому/школе)'));
                $rawPhone = trim((string) ($item['phone'] ?? ''));
                $cleanPhone = $this->isPlaceholderPhone($rawPhone) ? null : $rawPhone;

                $activities[] = [
                    'place_id' => null,
                    'is_verified_place' => false,
                    'title' => $title,
                    'place_name' => null,
                    'category' => $category,
                    'age_range' => $childAge ?: '5–16 лет',
                    'why_it_fits' => trim((string) ($item['why_it_fits'] ?? '')),
                    'estimated_budget_tjs' => trim((string) ($item['estimated_budget_tjs'] ?? 'Уточняется')),
                    'schedule_hint' => trim((string) ($item['schedule_hint'] ?? 'По расписанию группы')),
                    'address' => $rawAddress,
                    'map_url' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($title . ', ' . $rawAddress . ', Худжанд'),
                    'phone' => $cleanPhone,
                    'phone_href' => $cleanPhone ? $this->extractTelHref($cleanPhone) : null,
                    'website' => null,
                    'source_url' => null,
                    'logo_url' => null,
                    'initials' => $this->makeInitials($title),
                    'illustration_key' => $this->guessIllustrationKey($category . ' ' . $title),
                    'verification_note' => 'Рекомендуемый формат — точный филиал, расписание и контакты уточняйте при записи.',
                ];
            }
        }

        $weeklyPlan = [];
        foreach ((array) ($decoded['weekly_plan'] ?? []) as $slot) {
            if (!is_array($slot)) {
                continue;
            }
            $weeklyPlan[] = [
                'day' => trim((string) ($slot['day'] ?? '')),
                'time_slot' => trim((string) ($slot['time_slot'] ?? '')),
                'activity' => trim((string) ($slot['activity'] ?? '')),
                'rest_note' => trim((string) ($slot['rest_note'] ?? '')),
            ];
        }

        $safetyQuestions = array_values(array_filter(array_map(
            static fn ($q) => is_string($q) ? trim($q) : '',
            (array) ($decoded['safety_questions'] ?? [])
        )));

        $preparationChecklist = array_values(array_filter(array_map(
            static fn ($item) => is_string($item) ? trim($item) : '',
            (array) ($decoded['preparation_checklist'] ?? [])
        )));

        $summary = trim((string) ($decoded['summary'] ?? ''));
        $voiceSummary = trim((string) ($decoded['voice_summary'] ?? ''));
        if ($voiceSummary === '') {
            $voiceSummary = $summary;
        }

        return [
            'child_age' => $childAge !== '' ? $childAge : null,
            'detected_language' => $detectedLanguage,
            'plan' => [
                'detected_language' => $detectedLanguage,
                'summary' => $summary,
                'voice_summary' => $voiceSummary,
                'recommended_activities' => array_slice($activities, 0, 4),
                'weekly_plan' => $weeklyPlan,
                'safety_questions' => array_slice($safetyQuestions, 0, 5),
                'preparation_checklist' => array_slice($preparationChecklist, 0, 5),
            ],
        ];
    }

    /**
     * Match a recommended title against any verified KhujandPlace from MySQL.
     *
     * @param Collection<int, KhujandPlace> $places
     */
    protected function findMatchingPlaceByTitle(string $title, Collection $places): ?KhujandPlace
    {
        $needle = mb_strtolower(trim($title));
        if ($needle === '') {
            return null;
        }

        // 1. Direct name substring match against all loaded KhujandPlace rows
        foreach ($places as $place) {
            $placeName = mb_strtolower($place->name);
            if ($placeName === $needle || str_contains($needle, $placeName) || str_contains($placeName, $needle)) {
                return $place;
            }
        }

        // 2. Brand/landmark keyword fallback
        $keywords = [
            'arkon-taj-city' => ['тадж сити', 'taj city'],
            'arkon-shyolkokombinat' => ['шёлкокомбинат', 'шелкокомбинат'],
            'arkon-khujand' => ['аркон', 'arkon'],
            'shakespeare-kamoli-khujandi' => ['камоли худжанди, 157'],
            'shakespeare-center-khujand' => ['шекспир', 'shakespeare'],
            'it-run-khujand' => ['it-run', 'it run', 'айти ран'],
            'alif-academy-khujand' => ['алиф академ', 'alif academy'],
            'american-space-khujand' => ['american space', 'американский центр'],
            'liga-robotov-khujand' => ['лига роботов', 'liga robotov'],
            'kvantorium-robokvantum' => ['кванториум', 'робоквантум'],
            'coddy-khujand' => ['coddy', 'кодди'],
            'it-school-khujand' => ['it school', 'doodle.tj'],
            'intellect-khujand' => ['интеллект', 'кохи матбуот'],
            'pifagorka-mental-arithmetic' => ['пифагорка', 'пифагор'],
            'triumph-kids-art-studio' => ['триумф'],
            'russian-house-khujand' => ['русский дом'],
            'judo-center-khujand' => ['центр дзюдо'],
            'dono-art-khujand' => ['доно', 'dono'],
            'dshi-2-khujand' => ['ниёзов', 'школа искусств № 2', 'школа искусств №2'],
            'pool-20-independence-khujand' => ['20-летия', '20 солаги'],
            'pool-tanburi-khujand' => ['танбури', 'tanburi'],
            'pool-sugdiyon-spa' => ['сугдиён', 'sugdiyon'],
            'english-time-ielts-khujand' => ['english time'],
            'ntc-official-info-khujand' => ['нцт', 'ммт', 'ntc.tj'],
            'music-college-khujand-prep' => ['музыкальный колледж'],
            'botanical-garden-young-naturalists' => ['ботанический сад'],
            'rowing-syrdarya-navruzgoh' => ['гребл', 'байдарк', 'наврузгох'],
            'badminton-sections-khujand' => ['бадминтон'],
            'spartak-kasri-varzish-khujand' => ['спартак', 'касри варзиш', 'дворец спорта'],
        ];

        foreach ($keywords as $slug => $terms) {
            foreach ($terms as $term) {
                if (str_contains($needle, $term)) {
                    $found = $places->firstWhere('slug', $slug);
                    if ($found) {
                        return $found;
                    }
                }
            }
        }

        return null;
    }

    protected function isPlaceholderPhone(string $phone): bool
    {
        if ($phone === '') {
            return true;
        }

        return !preg_match('/\+?\d[\d\s\-\(\)]{6,}/', $phone);
    }

    protected function extractTelHref(string $phone): ?string
    {
        if (preg_match('/\+?\d[\d\s\-\(\)]{6,}/', $phone, $matches)) {
            $clean = preg_replace('/[^\d\+]/', '', $matches[0]);
            if (strlen(preg_replace('/\D/', '', $clean)) >= 7) {
                return 'tel:' . $clean;
            }
        }

        return null;
    }

    protected function makeInitials(string $title): string
    {
        $words = preg_split('/\s+/u', trim(preg_replace('/[«»"\'\(\)]/u', ' ', $title) ?? $title)) ?: [];
        if (count($words) >= 2) {
            return mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        }

        return mb_strtoupper(mb_substr($words[0] ?? 'ХД', 0, 2));
    }

    protected function guessIllustrationKey(string $text): string
    {
        $lower = mb_strtolower($text);

        return match (true) {
            str_contains($lower, 'робот') || str_contains($lower, 'lego') || str_contains($lower, 'stem') => 'robotics',
            str_contains($lower, 'it') || str_contains($lower, 'програм') || str_contains($lower, 'python') || str_contains($lower, 'код') => 'it',
            str_contains($lower, 'экзамен') || str_contains($lower, 'нцт') || str_contains($lower, 'ммт') || str_contains($lower, 'олимпиад') || str_contains($lower, 'ielts') || str_contains($lower, 'toefl') => 'exams',
            str_contains($lower, 'ментальн') || str_contains($lower, 'скорочтен') || str_contains($lower, 'памят') || str_contains($lower, 'логопед') || str_contains($lower, 'каллиграф') => 'memory',
            str_contains($lower, 'музык') || str_contains($lower, 'танц') || str_contains($lower, 'хореограф') || str_contains($lower, 'балет') || str_contains($lower, 'вокал') || str_contains($lower, 'гитар') || str_contains($lower, 'театр') => 'music',
            str_contains($lower, 'природ') || str_contains($lower, 'эколог') || str_contains($lower, 'ботаническ') || str_contains($lower, 'туризм') || str_contains($lower, 'вело') => 'nature',
            str_contains($lower, 'шить') || str_contains($lower, 'кройк') || str_contains($lower, 'дӯзандаг') || str_contains($lower, 'кулинар') || str_contains($lower, 'ремесл') || str_contains($lower, 'столяр') || str_contains($lower, 'авиамодел') => 'crafts',
            str_contains($lower, 'плав') || str_contains($lower, 'бассейн') || str_contains($lower, 'гребл') || str_contains($lower, 'swim') || str_contains($lower, 'шино') => 'swimming',
            str_contains($lower, 'шахм') || str_contains($lower, 'настольн') || str_contains($lower, 'спидкуб') || str_contains($lower, 'chess') || str_contains($lower, 'логик') || str_contains($lower, 'шоҳмот') => 'chess',
            str_contains($lower, 'рисов') || str_contains($lower, 'изо') || str_contains($lower, 'творч') || str_contains($lower, 'искусств') || str_contains($lower, 'art') || str_contains($lower, 'расм') => 'art',
            str_contains($lower, 'язык') || str_contains($lower, 'англ') || str_contains($lower, 'english') || str_contains($lower, 'забон') => 'languages',
            str_contains($lower, 'клуб') || str_contains($lower, 'american') || str_contains($lower, 'дебат') => 'clubs',
            str_contains($lower, 'футбол') || str_contains($lower, 'спорт') || str_contains($lower, 'гимн') || str_contains($lower, 'дзюдо') || str_contains($lower, 'таэквон') || str_contains($lower, 'бадминтон') || str_contains($lower, 'sport') || str_contains($lower, 'варзиш') => 'sport',
            default => 'education',
        };
    }

    /**
     * Fallback regex extractor for child age in EN / RU / TJ text.
     */
    protected function extractAgeFromQuery(string $query, string $lang = 'en'): string
    {
        if (preg_match('/\b(\d{1,2})\s*(?:лет|года|год|сола|years?|y\.?o\.?|-year-old)\b/ui', $query, $matches)) {
            $age = (int) $matches[1];
            if ($age >= 3 && $age <= 18) {
                if ($lang === 'en') {
                    return "{$age} years";
                }
                if ($lang === 'tg') {
                    return "{$age} сола";
                }

                $word = match (true) {
                    $age % 10 === 1 && $age % 100 !== 11 => 'год',
                    in_array($age % 10, [2, 3, 4], true) && !in_array($age % 100, [12, 13, 14], true) => 'года',
                    default => 'лет',
                };

                return "{$age} {$word}";
            }
        }

        return '';
    }
}
