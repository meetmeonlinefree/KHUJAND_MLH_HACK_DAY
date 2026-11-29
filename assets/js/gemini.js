/* ============================================================================
 * Khujand Activities & Clubs Navigator — Browser Gemini API Client (Static)
 * Direct browser calls to Google Gemini API (Structured JSON, Multimodal Audio,
 * and Gemini Audio/TTS with raw PCM L16 -> WAV wrapping).
 * ============================================================================ */

(() => {
    const STORAGE_KEY_API = 'khujand_static_gemini_api_key';
    const STORAGE_KEY_MODEL = 'khujand_static_gemini_model';
    const STORAGE_KEY_VOICE = 'khujand_static_gemini_voice';

    const DEFAULT_MODEL = 'gemini-2.5-flash';
    const FALLBACK_MODELS = ['gemini-3.1-flash-lite', 'gemini-3.5-flash-lite', 'gemini-3.8-flash'];
    const TTS_MODELS = ['gemini-2.5-flash-preview-tts', 'gemini-3.8-flash-lite-tts', 'gemini-3.1-flash-tts-preview'];

    const ENDPOINT = (model) =>
        `https://generativelanguage.googleapis.com/v1beta/models/${encodeURIComponent(model)}:generateContent`;

    function getApiKey() {
        try {
            return (localStorage.getItem(STORAGE_KEY_API) || '').trim();
        } catch {
            return '';
        }
    }

    function setApiKey(key) {
        try {
            const clean = (key || '').trim();
            if (clean) localStorage.setItem(STORAGE_KEY_API, clean);
            else localStorage.removeItem(STORAGE_KEY_API);
        } catch {}
    }

    function getModel() {
        try {
            return (localStorage.getItem(STORAGE_KEY_MODEL) || DEFAULT_MODEL).trim() || DEFAULT_MODEL;
        } catch {
            return DEFAULT_MODEL;
        }
    }

    function setModel(model) {
        try {
            const clean = (model || DEFAULT_MODEL).trim() || DEFAULT_MODEL;
            localStorage.setItem(STORAGE_KEY_MODEL, clean);
        } catch {}
    }

    function getVoice() {
        try {
            return (localStorage.getItem(STORAGE_KEY_VOICE) || 'Aoede').trim() || 'Aoede';
        } catch {
            return 'Aoede';
        }
    }

    function setVoice(voice) {
        try {
            localStorage.setItem(STORAGE_KEY_VOICE, (voice || 'Aoede').trim());
        } catch {}
    }

    function localeDisplayName(locale) {
        if (locale === 'ru') return 'Russian';
        if (locale === 'tg') return 'Tajik (Тоҷикӣ)';
        return 'English';
    }

    function formatPlacesContext(places) {
        if (!Array.isArray(places) || places.length === 0) {
            return 'Catalog unavailable — suggest realistic Khujand club formats without fabricating contacts.';
        }

        return places
            .map((p) =>
                `[ID:${p.id}] ${p.name} | ${p.category} | ${p.age_range} | Addr: ${p.address} | Phone: ${p.phone || 'Check upon enrollment'} | Schedule: ${p.schedule} | Site: ${p.website || 'none'}`
            )
            .join('\n');
    }

    function buildSystemPrompt(places, isVoiceMode, preferredLocale) {
        const localeName = localeDisplayName(preferredLocale);
        const placesContext = formatPlacesContext(places);
        const voiceExtra = isVoiceMode
            ? `\nVoice Query Mode:\n- Transcribe the user's speech verbatim into \`transcribed_query\` in its spoken language (English, Russian, or Tajik).\n- Set \`detected_language\` strictly to "en", "ru", or "tg" (default "${preferredLocale}" if unclear).\n- Generate ALL text fields strictly in that same language!`
            : '';

        return `You are "Khujand Activities & Clubs Navigator" (Team Neuronit, Khujand Hack Day '26, Smart City track).
Your mission is to help parents of children and teens aged 5–16 in Khujand (Tajikistan) find real, safe clubs and sections in 1 minute, build a balanced weekly schedule without overload, prepare 5 safety questions for the coach/admin, and provide a 5-item first-day preparation checklist.

Language Rules (CRITICAL):
- The active default UI language is: ${localeName} (\`${preferredLocale}\`).
- Support queries in English (\`en\`), Russian (\`ru\`), and Tajik (\`tg\` / Тоҷикӣ).
- If the user clearly writes or speaks in English, Russian, or Tajik, ALWAYS respect the user's language, set \`detected_language\` accordingly ("en", "ru", or "tg"), and write the ENTIRE JSON response strictly in that language.
- If ambiguous or very short, respond in ${localeName} (\`${preferredLocale}\`).
- Provide \`voice_summary\`: a warm, natural 2–3 sentence spoken overview (no emojis, no lists, no URLs) strictly in the resolved language.${voiceExtra}

Khujand Context:
- School shifts: 1st shift (08:00–13:00), 2nd shift (13:30–18:00). Always leave time for lunch, commute, homework, and sleep.
- Geography: Right & Left banks of Syr Darya (I. Somoni Ave, 18–20 mkr, 31–34 mkr, Gulbahor, Center, Panchshanbe). Avoid excessive daily travel.
- Realistic budgets in Somoni (TJS/month, сомони/мес, or сомонӣ/моҳ).
- Golden rule: NEVER overload the child! 2–3 balanced activities + 1–2 rest days.

Verified Khujand Catalog (${places.length} places):
${placesContext}

Strict Grounding Rules:
1. In \`recommended_activities\` (3–4 items), FIRST prioritize real matching centers from the catalog above and include their exact numeric \`place_id\`, real \`address\`, \`phone\`, and \`website\` WITHOUT fabricating anything.
2. For niches not listed, use \`place_id: 0\` and honestly note in \`phone\` that contacts should be checked upon enrollment — NEVER invent fake phone numbers or addresses.
3. Return strictly valid JSON matching the schema.`;
    }

    function responseSchema(includeTranscription) {
        const required = [
            'detected_language',
            'child_age',
            'summary',
            'voice_summary',
            'recommended_activities',
            'weekly_plan',
            'safety_questions',
            'preparation_checklist',
        ];

        const properties = {
            detected_language: { type: 'STRING', enum: ['en', 'ru', 'tg'] },
            child_age: { type: 'STRING' },
            summary: { type: 'STRING' },
            voice_summary: { type: 'STRING' },
            recommended_activities: {
                type: 'ARRAY',
                items: {
                    type: 'OBJECT',
                    required: ['place_id', 'title', 'category', 'why_it_fits', 'estimated_budget_tjs', 'schedule_hint', 'address', 'phone', 'website'],
                    properties: {
                        place_id: { type: 'INTEGER' },
                        title: { type: 'STRING' },
                        category: { type: 'STRING' },
                        why_it_fits: { type: 'STRING' },
                        estimated_budget_tjs: { type: 'STRING' },
                        schedule_hint: { type: 'STRING' },
                        address: { type: 'STRING' },
                        phone: { type: 'STRING' },
                        website: { type: 'STRING' },
                    },
                },
            },
            weekly_plan: {
                type: 'ARRAY',
                items: {
                    type: 'OBJECT',
                    required: ['day', 'time_slot', 'activity', 'rest_note'],
                    properties: {
                        day: { type: 'STRING' },
                        time_slot: { type: 'STRING' },
                        activity: { type: 'STRING' },
                        rest_note: { type: 'STRING' },
                    },
                },
            },
            safety_questions: { type: 'ARRAY', items: { type: 'STRING' } },
            preparation_checklist: { type: 'ARRAY', items: { type: 'STRING' } },
        };

        if (includeTranscription) {
            required.unshift('transcribed_query');
            properties.transcribed_query = { type: 'STRING' };
        }

        return { type: 'OBJECT', required, properties };
    }

    function extractTextFromResponse(body) {
        const parts = body?.candidates?.[0]?.content?.parts || [];
        for (const part of parts) {
            if (part && !part.thought && typeof part.text === 'string' && part.text.trim()) {
                return part.text.trim();
            }
        }
        return (parts[0]?.text || '').trim();
    }

    function decodeJsonSafely(rawText) {
        let cleaned = (rawText || '').trim();
        if (cleaned.startsWith('```')) {
            cleaned = cleaned.replace(/^```(?:json)?\s*/i, '').replace(/\s*```$/, '').trim();
        }
        try {
            const parsed = JSON.parse(cleaned);
            return parsed && typeof parsed === 'object' ? parsed : null;
        } catch {
            return null;
        }
    }

    function extractAgeFallback(query, lang) {
        const match = String(query || '').match(/\b(\d{1,2})\s*(?:лет|года|год|сола|years?|y\.?o\.?|-year-old)\b/i);
        if (!match) return '';
        const age = parseInt(match[1], 10);
        if (age < 3 || age > 18) return '';
        if (lang === 'en') return `${age} years`;
        if (lang === 'tg') return `${age} сола`;
        return `${age} лет`;
    }

    function extractTelHref(phone) {
        if (!phone) return null;
        const m = String(phone).match(/\+?\d[\d\s\-()]{6,}/);
        if (!m) return null;
        const clean = m[0].replace(/[^\d+]/g, '');
        return clean.replace(/\D/g, '').length >= 7 ? `tel:${clean}` : null;
    }

    function findMatchingPlace(item, placesById, allPlaces) {
        const id = Number(item.place_id || 0);
        if (id > 0 && placesById.has(id)) return placesById.get(id);

        const needle = (item.title || '').toLowerCase().trim();
        if (!needle) return null;

        for (const p of allPlaces) {
            const name = (p.name || '').toLowerCase();
            if (name === needle || needle.includes(name) || name.includes(needle)) return p;
        }

        const keywords = [
            ['arkon-khujand', ['аркон', 'arkon']],
            ['shakespeare-center-khujand', ['шекспир', 'shakespeare']],
            ['it-run-khujand', ['it-run', 'it run']],
            ['alif-academy-khujand', ['алиф академ', 'alif academy']],
            ['american-space-khujand', ['american space']],
            ['liga-robotov-khujand', ['лига роботов', 'liga robotov']],
            ['coddy-khujand', ['coddy']],
            ['pifagorka-mental-arithmetic', ['пифагорка', 'pifagorka']],
            ['dono-art-khujand', ['доно', 'dono']],
            ['judo-center-khujand', ['центр дзюдо', 'judo center']],
            ['pool-20-independence-khujand', ['20-летия', '20th anniversary']],
            ['spartak-kasri-varzish-khujand', ['спартак', 'spartak', 'касри варзиш']],
        ];

        for (const [slug, terms] of keywords) {
            if (terms.some((term) => needle.includes(term))) {
                const found = allPlaces.find((p) => p.slug === slug);
                if (found) return found;
            }
        }
        return null;
    }

    function normalizePlan(decoded, userQuery, places, preferredLocale) {
        let detectedLanguage = String(decoded.detected_language || preferredLocale || 'en').toLowerCase().trim();
        if (!['en', 'ru', 'tg'].includes(detectedLanguage)) detectedLanguage = preferredLocale || 'en';

        let childAge = String(decoded.child_age || '').trim();
        if (!childAge || ['не указан', 'not specified', 'номаълум'].includes(childAge.toLowerCase())) {
            childAge = extractAgeFallback(userQuery, detectedLanguage);
        }

        const placesById = new Map((places || []).map((p) => [Number(p.id), p]));

        const activities = (Array.isArray(decoded.recommended_activities) ? decoded.recommended_activities : [])
            .slice(0, 4)
            .map((item) => {
                const matched = findMatchingPlace(item, placesById, places || []);
                if (matched) {
                    return {
                        place_id: matched.id,
                        is_verified_place: true,
                        title: (item.title || '').trim() || matched.name,
                        category: (item.category || '').trim() || matched.category,
                        age_range: matched.age_range,
                        why_it_fits: (item.why_it_fits || '').trim(),
                        estimated_budget_tjs: (item.estimated_budget_tjs || '').trim(),
                        schedule_hint: (item.schedule_hint || '').trim() || matched.schedule,
                        address: matched.address,
                        map_url: matched.map_url,
                        phone: matched.phone,
                        phone_href: matched.phone_href,
                        website: matched.website,
                        source_url: matched.source_url,
                        logo_url: matched.logo_url,
                        initials: matched.initials,
                        illustration_key: matched.illustration_key,
                        verification_note: matched.verification_note,
                    };
                }

                const phoneHref = extractTelHref(item.phone);
                return {
                    place_id: null,
                    is_verified_place: false,
                    title: (item.title || 'Club / Activity').trim(),
                    category: (item.category || '').trim(),
                    age_range: childAge || '5–16',
                    why_it_fits: (item.why_it_fits || '').trim(),
                    estimated_budget_tjs: (item.estimated_budget_tjs || '').trim(),
                    schedule_hint: (item.schedule_hint || '').trim(),
                    address: (item.address || 'Khujand').trim(),
                    map_url: `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${item.title || ''} ${item.address || ''} Khujand`)}`,
                    phone: phoneHref ? String(item.phone).trim() : null,
                    phone_href: phoneHref,
                    website: null,
                    logo_url: null,
                    initials: (item.title || 'KH').trim().slice(0, 2).toUpperCase(),
                    illustration_key: null,
                    verification_note: null,
                };
            });

        const summary = String(decoded.summary || '').trim();
        const voiceSummary = String(decoded.voice_summary || '').trim() || summary;

        return {
            child_age: childAge || null,
            detected_language: detectedLanguage,
            plan: {
                detected_language: detectedLanguage,
                summary,
                voice_summary: voiceSummary,
                recommended_activities: activities,
                weekly_plan: (Array.isArray(decoded.weekly_plan) ? decoded.weekly_plan : []).map((s) => ({
                    day: String(s.day || '').trim(),
                    time_slot: String(s.time_slot || '').trim(),
                    activity: String(s.activity || '').trim(),
                    rest_note: String(s.rest_note || '').trim(),
                })),
                safety_questions: (Array.isArray(decoded.safety_questions) ? decoded.safety_questions : [])
                    .map((q) => String(q || '').trim())
                    .filter(Boolean)
                    .slice(0, 5),
                preparation_checklist: (Array.isArray(decoded.preparation_checklist) ? decoded.preparation_checklist : [])
                    .map((i) => String(i || '').trim())
                    .filter(Boolean)
                    .slice(0, 5),
            },
        };
    }

    async function callStructuredGemini(payload, errorMessages = {}) {
        const apiKey = getApiKey();
        if (!apiKey) {
            const err = new Error(errorMessages.noKey || 'Gemini API key is not set. Click "API Key" in the header to add your key.');
            err.code = 'NO_API_KEY';
            throw err;
        }

        const primary = getModel();
        const modelsToTry = [...new Set([primary, ...FALLBACK_MODELS].filter(Boolean))];
        let lastError = null;

        for (let i = 0; i < modelsToTry.length; i++) {
            const model = modelsToTry[i];
            const hasFallback = i < modelsToTry.length - 1;

            let response;
            try {
                response = await fetch(ENDPOINT(model), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'x-goog-api-key': apiKey,
                    },
                    body: JSON.stringify(payload),
                });
            } catch (networkErr) {
                lastError = new Error(errorMessages.network || 'Could not reach Google Gemini API. Check your internet connection.');
                if (hasFallback) continue;
                throw lastError;
            }

            const body = await response.json().catch(() => null);

            if (!response.ok) {
                const status = response.status;
                const apiMsg = body?.error?.message || '';
                if ([400, 401, 403].includes(status)) {
                    throw new Error(
                        status !== 400 || apiMsg.toLowerCase().includes('api key')
                            ? (errorMessages.auth || 'Invalid or restricted GEMINI_API_KEY. Please check your key in API Settings.')
                            : (errorMessages.rejected || `Gemini API rejected the request: ${apiMsg}`)
                    );
                }
                if (status === 429) {
                    lastError = new Error(errorMessages.rateLimit || 'Gemini API rate limit reached. Wait 15–30 seconds or open a saved plan from History.');
                    if (hasFallback) continue;
                    throw lastError;
                }
                if (status === 404 || status >= 500) {
                    lastError = new Error(errorMessages.unavailable || `Gemini service temporarily unavailable (HTTP ${status}).`);
                    if (hasFallback) continue;
                    throw lastError;
                }
                throw new Error(errorMessages.unavailable || `Gemini API error (HTTP ${status}).`);
            }

            const rawText = extractTextFromResponse(body);
            const decoded = decodeJsonSafely(rawText);
            if (!decoded) {
                lastError = new Error(errorMessages.badJson || 'Could not parse structured JSON response from Gemini AI.');
                if (hasFallback) continue;
                throw lastError;
            }

            return { decoded, modelUsed: model };
        }

        throw lastError || new Error(errorMessages.unavailable || 'Gemini API is temporarily unavailable.');
    }

    async function generatePlan(userQuery, preferredLocale = 'en', places = [], errorMessages = {}) {
        const localeName = localeDisplayName(preferredLocale);
        const payload = {
            systemInstruction: {
                parts: [{ text: buildSystemPrompt(places, false, preferredLocale) }],
            },
            contents: [
                {
                    role: 'user',
                    parts: [
                        {
                            text: `Active UI language: ${localeName} (${preferredLocale}).\nParent query from Khujand:\n${userQuery.trim()}\n\nRespond strictly in the query's language if clearly written in English, Russian, or Tajik; otherwise use ${localeName}. Return strictly valid JSON.`,
                        },
                    ],
                },
            ],
            generationConfig: {
                temperature: 0.45,
                responseMimeType: 'application/json',
                responseSchema: responseSchema(false),
            },
        };

        const { decoded, modelUsed } = await callStructuredGemini(payload, errorMessages);
        const normalized = normalizePlan(decoded, userQuery, places, preferredLocale);
        normalized.model_used = modelUsed;
        return normalized;
    }

    async function analyzeVoiceQuery(audioBase64, mimeType, preferredLocale = 'en', places = [], errorMessages = {}) {
        const cleanMime = String(mimeType || 'audio/webm').split(';')[0].trim() || 'audio/webm';
        const localeName = localeDisplayName(preferredLocale);

        const payload = {
            systemInstruction: {
                parts: [{ text: buildSystemPrompt(places, true, preferredLocale) }],
            },
            contents: [
                {
                    role: 'user',
                    parts: [
                        { inlineData: { mimeType: cleanMime, data: audioBase64 } },
                        {
                            text: `Active UI default language: ${localeName} (${preferredLocale}).\nListen to this parent voice request from Khujand:\n1) Transcribe speech verbatim into \`transcribed_query\` in its spoken language (English, Russian, or Tajik).\n2) Set \`detected_language\` to "en", "ru", or "tg" (default "${preferredLocale}" if unclear).\n3) Generate ALL JSON fields strictly in that same language.`,
                        },
                    ],
                },
            ],
            generationConfig: {
                temperature: 0.4,
                responseMimeType: 'application/json',
                responseSchema: responseSchema(true),
            },
        };

        const { decoded, modelUsed } = await callStructuredGemini(payload, errorMessages);
        const transcribed = String(decoded.transcribed_query || '').trim();
        if (!transcribed) {
            throw new Error(errorMessages.unintelligible || 'Could not recognize speech. Please speak louder and try again.');
        }

        const normalized = normalizePlan(decoded, transcribed, places, preferredLocale);
        normalized.transcribed_query = transcribed;
        normalized.model_used = modelUsed;
        return normalized;
    }

    // Wrap raw PCM L16 (signed 16-bit LE) bytes into a browser-playable WAV Blob
    function pcmL16ToWavBlob(pcmBytes, sampleRate = 24000, channels = 1) {
        const bitsPerSample = 16;
        const dataSize = pcmBytes.length;
        const buffer = new ArrayBuffer(44 + dataSize);
        const view = new DataView(buffer);

        const writeStr = (offset, str) => {
            for (let i = 0; i < str.length; i++) view.setUint8(offset + i, str.charCodeAt(i));
        };

        writeStr(0, 'RIFF');
        view.setUint32(4, 36 + dataSize, true);
        writeStr(8, 'WAVE');
        writeStr(12, 'fmt ');
        view.setUint32(16, 16, true);
        view.setUint16(20, 1, true);
        view.setUint16(22, channels, true);
        view.setUint32(24, sampleRate, true);
        view.setUint32(28, sampleRate * channels * (bitsPerSample / 8), true);
        view.setUint16(32, channels * (bitsPerSample / 8), true);
        view.setUint16(34, bitsPerSample, true);
        writeStr(36, 'data');
        view.setUint32(40, dataSize, true);

        new Uint8Array(buffer, 44).set(pcmBytes);
        return new Blob([buffer], { type: 'audio/wav' });
    }

    function base64ToUint8Array(base64) {
        const binary = atob(base64);
        const bytes = new Uint8Array(binary.length);
        for (let i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);
        return bytes;
    }

    async function synthesizeSpeech(text, voiceName) {
        const apiKey = getApiKey();
        if (!apiKey) {
            throw new Error('NO_API_KEY');
        }

        const cleanText = String(text || '').replace(/\s+/g, ' ').trim().slice(0, 1200);
        const voice = voiceName || getVoice() || 'Aoede';

        for (const model of TTS_MODELS) {
            const promptText = model.includes('2.5-flash')
                ? `Say warmly and clearly: ${cleanText}`
                : cleanText;

            try {
                const response = await fetch(ENDPOINT(model), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'x-goog-api-key': apiKey,
                    },
                    body: JSON.stringify({
                        contents: [{ role: 'user', parts: [{ text: promptText }] }],
                        generationConfig: {
                            responseModalities: ['AUDIO'],
                            speechConfig: {
                                voiceConfig: {
                                    prebuiltVoiceConfig: { voiceName: voice },
                                },
                            },
                        },
                    }),
                });

                if (!response.ok) continue;

                const body = await response.json().catch(() => null);
                const parts = body?.candidates?.[0]?.content?.parts || [];
                const audioPart = parts.find((p) => p?.inlineData?.data || p?.inline_data?.data);
                if (!audioPart) continue;

                const inline = audioPart.inlineData || audioPart.inline_data;
                const rawMime = String(inline.mimeType || inline.mime_type || 'audio/L16;codec=pcm;rate=24000');
                const bytes = base64ToUint8Array(inline.data);

                let blob;
                if (/l16|pcm/i.test(rawMime)) {
                    const rateMatch = rawMime.match(/rate=(\d+)/i);
                    const chanMatch = rawMime.match(/channels=(\d+)/i);
                    blob = pcmL16ToWavBlob(
                        bytes,
                        rateMatch ? parseInt(rateMatch[1], 10) : 24000,
                        chanMatch ? parseInt(chanMatch[1], 10) : 1
                    );
                } else {
                    blob = new Blob([bytes], { type: rawMime });
                }

                return {
                    blobUrl: URL.createObjectURL(blob),
                    modelUsed: model,
                    voice,
                };
            } catch {
                continue;
            }
        }

        throw new Error('TTS_UNAVAILABLE');
    }

    window.GeminiClient = {
        getApiKey,
        setApiKey,
        getModel,
        setModel,
        getVoice,
        setVoice,
        generatePlan,
        analyzeVoiceQuery,
        synthesizeSpeech,
    };
})();
