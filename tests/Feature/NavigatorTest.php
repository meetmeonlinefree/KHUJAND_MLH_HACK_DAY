<?php

namespace Tests\Feature;

use App\Models\KhujandPlace;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NavigatorTest extends TestCase
{
    use DatabaseTransactions;

    public function test_default_home_page_renders_in_english_with_language_switcher_and_catalog(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('lang="en"', false);
        $response->assertSee('Clubs &amp; Activities Navigator', false);
        $response->assertSee('Find with Gemini AI');
        $response->assertSee('Speak with Gemini AI');
        $response->assertSee('Khujand Centers, Clubs &amp; Sports Catalog', false);
        $response->assertSee('10-year-old son, loves robotics and football, free after 15:00, medium budget');
        $response->assertSee('English');
        $response->assertSee('Русский');
        $response->assertSee('Тоҷикӣ');
        $response->assertSee('IT-RUN Academy', false);
    }

    public function test_language_switching_to_russian_and_tajik_persists_in_session(): void
    {
        // Switch to Russian via /locale/ru
        $this->get('/locale/ru')->assertRedirect('/');
        $ruResponse = $this->get('/');
        $ruResponse->assertStatus(200);
        $ruResponse->assertSee('lang="ru"', false);
        $ruResponse->assertSee('Навигатор кружков и секций');
        $ruResponse->assertSee('Подобрать с Gemini AI');
        $ruResponse->assertSee('Каталог центров, кружков и секций Худжанда');

        // Switch to Tajik via /locale/tg
        $this->get('/locale/tg')->assertRedirect('/');
        $tgResponse = $this->get('/');
        $tgResponse->assertStatus(200);
        $tgResponse->assertSee('lang="tg"', false);
        $tgResponse->assertSee('Роҳнамои маҳфил ва бахшҳо');
        $tgResponse->assertSee('Бо Gemini AI интихоб кунед');
        $tgResponse->assertSee('Каталоги марказҳо, маҳфилҳо ва бахшҳои Хуҷанд');

        // Switch back to English via POST /locale
        $this->postJson('/locale', ['lang' => 'en'])
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('locale', 'en');
    }

    public function test_places_endpoint_returns_90_khujand_centers_with_localized_categories(): void
    {
        $enResponse = $this->getJson('/places?lang=en');
        $enResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('locale', 'en')
            ->assertJsonFragment(['slug' => 'arkon-khujand', 'category_label' => 'Languages & Education', 'phone_href' => 'tel:+992929011010'])
            ->assertJsonFragment(['slug' => 'it-run-khujand', 'category_label' => 'IT & Programming', 'phone_href' => 'tel:+992927256060']);

        $this->assertGreaterThanOrEqual(85, $enResponse->json('count'));

        $tgResponse = $this->getJson('/places?lang=tg');
        $tgResponse->assertStatus(200)
            ->assertJsonPath('locale', 'tg')
            ->assertJsonFragment(['slug' => 'arkon-khujand', 'category_label' => 'Забонҳо ва маориф']);
    }

    public function test_search_hydrates_verified_khujand_place_and_saves_to_mysql(): void
    {
        config([
            'services.gemini.api_key' => 'test-key',
            'services.gemini.model' => 'gemini-2.5-flash',
            'services.gemini.fallback_models' => [],
        ]);

        $itRun = KhujandPlace::query()->where('slug', 'it-run-khujand')->firstOrFail();

        $fakeGeminiPlan = [
            'detected_language' => 'en',
            'child_age' => '14 years',
            'summary' => 'A balanced IT and chess plan for a 14-year-old teen in Khujand without school overload.',
            'voice_summary' => 'We picked IT-RUN Academy and a weekend chess club so your teen learns coding while staying rested.',
            'recommended_activities' => [
                [
                    'place_id' => $itRun->id,
                    'title' => 'IT-RUN Academy (IT-RUN Kids)',
                    'category' => 'IT и программирование',
                    'why_it_fits' => 'Strong Python and web foundation for a 14-year-old teen.',
                    'estimated_budget_tjs' => '300–500 TJS/month',
                    'schedule_hint' => 'Tue & Thu, 16:00–17:30',
                    'address' => $itRun->address,
                    'phone' => $itRun->phone,
                    'website' => $itRun->website,
                ],
                [
                    'place_id' => 0,
                    'title' => 'Weekend Chess Club',
                    'category' => 'Шахматы и настольные игры',
                    'why_it_fits' => 'Screen-free strategic thinking.',
                    'estimated_budget_tjs' => '100–200 TJS/month',
                    'schedule_hint' => 'Sat, 11:00–12:30',
                    'address' => 'Khujand Center',
                    'phone' => 'Check upon enrollment',
                    'website' => '',
                ],
            ],
            'weekly_plan' => [
                [
                    'day' => 'Tuesday',
                    'time_slot' => '16:00–17:30',
                    'activity' => 'IT-RUN Academy',
                    'rest_note' => '1.5h lunch and rest break after school',
                ],
                [
                    'day' => 'Sunday',
                    'time_slot' => 'All day',
                    'activity' => 'Family rest day',
                    'rest_note' => 'No clubs or heavy screen time',
                ],
            ],
            'safety_questions' => [
                'What is the instructor’s experience teaching teens?',
                'How many students are in one group?',
                'Is a free trial lesson available?',
                'Are computers and materials included in the fee?',
                'Are breaks for eye rest and ventilation scheduled?',
            ],
            'preparation_checklist' => [
                'Call ahead to schedule a free trial lesson',
                'Bring a notebook and pen',
                'Pack a water bottle',
                'Plan a safe route to I. Somoni Ave, 41A',
                'Agree on homework and rest times beforehand',
            ],
        ];

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => json_encode($fakeGeminiPlan, JSON_UNESCAPED_UNICODE)],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $queryText = '14-year-old teen, programming and chess, no overload before school';

        $response = $this->postJson('/search', ['query' => $queryText, 'lang' => 'en']);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('detected_language', 'en')
            ->assertJsonPath('record.child_age', '14 years')
            ->assertJsonPath('record.plan.recommended_activities.0.is_verified_place', true)
            ->assertJsonPath('record.plan.recommended_activities.0.phone_href', 'tel:+992927256060')
            ->assertJsonPath('record.plan.recommended_activities.0.website', 'https://itrun.tj')
            ->assertJsonPath('record.plan.recommended_activities.1.is_verified_place', false);

        $savedId = $response->json('record.id');
        $this->assertDatabaseHas('search_queries', [
            'id' => $savedId,
            'user_query' => $queryText,
            'child_age' => '14 years',
        ]);

        $this->getJson('/history')->assertStatus(200)->assertJsonPath('success', true);
        $this->getJson("/history/{$savedId}")->assertStatus(200)->assertJsonPath('record.id', $savedId);
        $this->get("/?query_id={$savedId}")->assertStatus(200)->assertSee($queryText);
    }

    public function test_missing_api_key_returns_localized_error_in_english_and_russian(): void
    {
        config(['services.gemini.api_key' => '']);

        $this->postJson('/search', [
            'query' => '7-year-old daughter, drawing and English',
            'lang' => 'en',
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonFragment(['message' => 'Google Gemini API key is not configured. Add GEMINI_API_KEY to .env and refresh.']);

        $this->postJson('/search', [
            'query' => 'Дочь 7 лет, рисование и английский язык',
            'lang' => 'ru',
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonFragment(['message' => 'Ключ Google Gemini API не настроен. Укажите GEMINI_API_KEY в файле .env и обновите страницу.']);
    }

    public function test_short_query_fails_validation(): void
    {
        $this->postJson('/search', ['query' => '7', 'lang' => 'en'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['query']);
    }

    public function test_voice_search_accepts_audio_upload_transcribes_tajik_and_saves_to_mysql(): void
    {
        config([
            'services.gemini.api_key' => 'test-key',
            'services.gemini.model' => 'gemini-2.5-flash',
            'services.gemini.fallback_models' => [],
        ]);

        $liga = KhujandPlace::query()->where('slug', 'liga-robotov-khujand')->firstOrFail();

        $fakeVoicePlan = [
            'transcribed_query' => 'Писарам 10 сола аст, робототехника ва футболро дӯст медорад',
            'detected_language' => 'tg',
            'child_age' => '10 сола',
            'summary' => 'Нақшаи мутавозин барои писари 10-сола дар Хуҷанд бе бори зиёдатӣ.',
            'voice_summary' => 'Салом! Барои писари 10-солаатон маҳфили робототехника ва футболро пешниҳод мекунем.',
            'recommended_activities' => [
                [
                    'place_id' => $liga->id,
                    'title' => 'Лига Роботов (Худжанд)',
                    'category' => 'Робототехника и STEM',
                    'why_it_fits' => 'Барои рушди тафаккури муҳандисӣ мувофиқ аст.',
                    'estimated_budget_tjs' => '250–450 сомонӣ/моҳ',
                    'schedule_hint' => 'Сешанбе ва Панҷшанбе пас аз мактаб',
                    'address' => $liga->address,
                    'phone' => $liga->phone,
                    'website' => $liga->website,
                ],
            ],
            'weekly_plan' => [
                [
                    'day' => 'Сешанбе',
                    'time_slot' => '16:00–17:30',
                    'activity' => 'Робототехника',
                    'rest_note' => 'Истироҳат пас аз мактаб',
                ],
            ],
            'safety_questions' => ['Q1', 'Q2', 'Q3', 'Q4', 'Q5'],
            'preparation_checklist' => ['P1', 'P2', 'P3', 'P4', 'P5'],
        ];

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => json_encode($fakeVoicePlan, JSON_UNESCAPED_UNICODE)],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $fakeAudioFile = UploadedFile::fake()->createWithContent('voice-query.webm', str_repeat('WEBM_AUDIO_BYTES', 30));

        $response = $this->post('/search-voice', [
            'audio' => $fakeAudioFile,
            'mime_type' => 'audio/webm;codecs=opus',
            'lang' => 'en',
        ], ['Accept' => 'application/json']);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('detected_language', 'tg')
            ->assertJsonPath('transcribed_query', $fakeVoicePlan['transcribed_query'])
            ->assertJsonPath('record.plan.recommended_activities.0.phone_href', 'tel:+992550150530');

        $this->assertDatabaseHas('search_queries', [
            'id' => $response->json('record.id'),
            'user_query' => $fakeVoicePlan['transcribed_query'],
            'child_age' => '10 сола',
        ]);
    }

    public function test_speak_endpoint_wraps_raw_pcm_l16_from_gemini_tts_into_playable_wav(): void
    {
        config([
            'services.gemini.api_key' => 'test-key',
            'services.gemini.tts_model' => 'gemini-2.5-flash-preview-tts',
            'services.gemini.tts_fallback_models' => [],
        ]);

        $fakePcmBytes = str_repeat("\x00\x01", 200);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'inlineData' => [
                                        'mimeType' => 'audio/L16;codec=pcm;rate=24000',
                                        'data' => base64_encode($fakePcmBytes),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson('/speak', [
            'text' => 'Hello! Here is your balanced Khujand activity plan.',
            'language' => 'en',
            'voice' => 'Aoede',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('mime_type', 'audio/wav')
            ->assertJsonPath('voice', 'Aoede');

        $decodedWav = base64_decode((string) $response->json('audio_base64'), true);
        $this->assertIsString($decodedWav);
        $this->assertSame('RIFF', substr($decodedWav, 0, 4));
        $this->assertSame('WAVE', substr($decodedWav, 8, 4));
    }
}
