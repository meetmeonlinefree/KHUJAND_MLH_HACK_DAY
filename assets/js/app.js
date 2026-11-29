/* ============================================================================
 * Khujand Activities & Clubs Navigator — Standalone Static App (GitHub Pages)
 * Trilingual UI (EN default / RU / TJ), 90-place Khujand Catalog, localStorage
 * History + Demo Plans, MediaRecorder Voice Input, and Gemini TTS + Fallback.
 * ============================================================================ */

(() => {
    const STORAGE_KEY_LANG = 'khujand_static_lang';
    const STORAGE_KEY_HISTORY = 'khujand_static_history_v1';
    const STORAGE_KEY_AUTOSPEAK = 'khujand_static_autospeak';

    const I18N = {
        en: {
            meta_title: 'Khujand Activities & Clubs Navigator — Gemini AI',
            brand_short: 'Navigator · Khujand',
            smart_city_badge: 'Smart City',
            hackday_badge: 'Khujand Hack Day ’26 · Neuronit · Smart City',
            nav_search: 'Search',
            nav_catalog: 'Catalog',
            nav_about: 'About',
            nav_history: 'History',
            nav_api_key: 'API Key',
            hero_title_line1: 'Clubs & Activities Navigator',
            hero_title_highlight: 'in Khujand',
            hero_subtitle: 'Smart recommendations of real Khujand centers, balanced weekly schedules, and safety checklists for families powered by',
            search_placeholder_home: 'Example: 10-year-old son, loves robotics and football, free after 15:00, medium budget...',
            search_placeholder_results: 'Ask in English, Русский, or Тоҷикӣ: age, interests, schedule...',
            search_lang_hint: 'Supports English · Русский · Тоҷикӣ · auto-detected',
            search_lang_hint_short: 'English · Русский · Тоҷикӣ',
            btn_voice: 'Speak with Gemini AI',
            btn_voice_short: 'Voice',
            btn_search: 'Find with Gemini AI',
            btn_search_short: 'Search',
            examples_heading: 'Try an example in 1 click',
            recent_local: 'Instant Demo & Saved Plans:',
            jump_catalog: 'Browse :count verified centers & clubs in Khujand',
            api_key_banner_text: 'Add your Google Gemini API key to generate live AI plans, or browse the 90-place catalog & demo plans right away.',
            btn_set_api_key: 'Set API Key',
            btn_try_demo_plan: 'Open Demo Plan (No Key)',
            example_chips: [
                '10-year-old son, loves robotics and football, free after 15:00, medium budget',
                '7-year-old daughter, drawing and English, weekends and Wednesday evening only',
                '14-year-old teen, programming and chess, no overload before school',
                '6-year-old child, swimming or gymnastics in Khujand, needs a safe beginner club',
            ],
            catalog_db_badge: 'Static JSON database (khujand_places.json) · :count places',
            catalog_title: 'Khujand Centers, Clubs & Sports Catalog',
            catalog_count_heading: '(:count options)',
            catalog_subtitle: 'Educational centers, language schools, IT academies, robotics, clubs, swimming pools, sports sections, and creative studios in Khujand. Passed directly into Gemini AI for grounded recommendations.',
            catalog_search_placeholder: 'Search: name, street, sport, 10 yrs...',
            age_filter_all: 'Any age',
            age_filter_5_7: '5–7 yrs',
            age_filter_8_11: '8–11 yrs',
            age_filter_12_16: '12–16 yrs',
            catalog_all_categories: 'All categories',
            catalog_showing: 'Showing :shown of :total',
            catalog_nothing_found: 'No matching places found',
            catalog_show_more: 'Show :next more (:remaining left)',
            catalog_show_all: 'Show all (:total)',
            catalog_collapse: 'Collapse to :size',
            catalog_empty_title: 'No centers matched your filter',
            catalog_empty_sub: 'Reset the filter or ask a free-form question above.',
            catalog_reset_btn: 'Show all centers',
            catalog_disclaimer: 'We never fabricate phone numbers or addresses: all contacts come from official and open Khujand sources. Where a direct phone number or group timetable is not published, the card honestly states "Check upon enrollment".',
            loading_provider: 'Gemini AI · Khujand catalog',
            loading_steps: [
                'Analyzing interests, age, and Khujand catalog...',
                'Building a balanced week without overload...',
                'Preparing safety checklist and verified contacts...',
            ],
            voice_loading_steps: [
                'Listening & transcribing speech (English / Русский / Тоҷикӣ)...',
                'Matching Khujand centers & balanced weekly schedule...',
                'Preparing safety checklist and Gemini voice reply...',
            ],
            loading_pill_1: '1. Interests & Khujand centers',
            loading_pill_2: '2. Balanced week',
            loading_pill_3: '3. Safety checklist',
            error_heading: 'Could not get a plan from Gemini AI',
            btn_retry: 'Try again',
            btn_open_history: 'History',
            print_header_sub: 'Team Neuronit · Khujand Hack Day ’26',
            print_query_prefix: 'Family request:',
            age_prefix: 'Age:',
            saved_local: 'Saved in localStorage',
            demo_badge: 'Instant Demo Plan',
            btn_copy_plan: 'Copy Plan for Family',
            btn_copied: 'Copied!',
            btn_print_pdf: 'Print / PDF',
            summary_heading: 'Gemini AI Overview',
            btn_speak_gemini: 'Gemini Voice: Read Aloud',
            btn_speak_loading: 'Generating Gemini voice...',
            btn_stop: 'Stop',
            auto_speak_label: 'Auto-speak after voice query',
            gemini_audio_badge: 'Gemini Voice',
            section_activities: 'Recommended Centers, Clubs & Sections in Khujand',
            options_count: 'options',
            verified_badge: 'Khujand',
            section_weekly: 'Balanced Weekly Plan Without Overload',
            weekly_badge: 'With school & rest',
            section_safety: '5 Safety Questions Before Paying',
            section_safety_sub: 'Coach qualification, safety, and transparent pricing checklist',
            section_prep: 'First-Day Preparation Checklist',
            section_prep_sub: 'What the child and family should prepare in advance',
            btn_view_full_catalog: 'Browse full Khujand catalog (:count)',
            field_address: 'Address',
            field_schedule: 'Schedule',
            field_phone: 'Phone',
            field_age: 'Age',
            link_map: 'Map ↗',
            link_site: 'Visit website',
            link_source: 'Source ↗',
            phone_tbd: 'Check upon enrollment',
            budget_tbd: 'Check upon enrollment',
            schedule_tbd: 'By group schedule',
            btn_plan_with_center: 'Build plan with Gemini AI',
            plan_with_center_prompt: 'Build a balanced weekly plan in Khujand including ":name" (:category), without overload after school and with a checklist of questions before enrollment',
            apikey_modal_title: 'Google Gemini API Settings',
            apikey_modal_sub: 'Stored locally in your browser (localStorage)',
            apikey_help: 'Get a free API key at aistudio.google.com. Your key stays in localStorage and is only sent directly to Google Gemini API.',
            btn_clear_key: 'Clear key',
            btn_save_key: 'Save',
            about_title: 'About & Problem',
            about_sub: 'Khujand Hack Day ’26 · Team Neuronit · Smart City',
            about_badge: 'About the Project',
            about_desc_html: '<strong>Khujand Activities &amp; Clubs Navigator</strong> is a <strong>Smart City</strong> web service built for <strong>Khujand Hack Day ’26</strong> (team <strong>Neuronit</strong>), powered by <strong>Google Gemini API</strong>.',
            problem_title: 'Problem — How Parents Search Today',
            problem_desc: 'Chaotic searching across parent chats, random social media stories, and enrolling "by guesswork" without factoring in school shifts, commute across Khujand, or rest.',
            solution_title: 'Solution — Our Approach',
            solution_desc_html: 'In <strong>1 minute</strong>, the app turns a parent’s text or voice query into verified Khujand clubs, a balanced weekly schedule without overload, 5 safety questions, and a first-day checklist.',
            audience_title: 'Who It Is For',
            audience_desc_html: 'Parents of children and teens aged <strong>5–16 in Khujand</strong> seeking safe extracurricular choices tailored to school shifts, interests, and budget in TJS.',
            about_close_cta: 'Go to Search',
            history_title: 'Query History (localStorage)',
            history_sub: 'Reopen any saved or demo plan in 1 click',
            history_filter_placeholder: 'Filter saved queries...',
            btn_clear_history: 'Clear my history',
            history_empty_title: 'No matching plans',
            history_empty_sub: 'Try another filter or run a new Gemini AI search.',
            voice_modal_title: 'Listening to your request...',
            voice_modal_sub: 'Speak freely in English, Русский, or Тоҷикӣ',
            voice_modal_example: 'e.g. "10-year-old son, loves robotics and football" or "Писарам 10 сола аст, робототехника ва футболро дӯст медорад"',
            voice_cancel: 'Cancel',
            voice_stop_send: 'Stop & Search',
            footer_brand: 'Khujand Activities & Clubs Navigator',
            footer_meta: 'Team Neuronit · Khujand Hack Day ’26 (Smart City)',
            lang_badge: { en: 'Language: English', ru: 'Язык: Русский', tg: 'Забон: Тоҷикӣ' },
            toast_key_saved: 'Gemini API key saved in localStorage',
            toast_key_cleared: 'Gemini API key removed',
            toast_copied: 'Plan with contacts copied for Telegram / WhatsApp',
            toast_demo_loaded: 'Opened instant demo plan (no API key needed)',
            toast_history_cleared: 'Personal history cleared (demo plans kept)',
            toast_voice_recognized: 'Speech recognized via Gemini AI',
            toast_tts_fallback: 'Gemini Voice unavailable — using browser voice',
            toast_tts_autoplay: 'Gemini Audio ready — press Play',
            toast_mic_denied: 'Microphone permission denied in browser.',
            toast_mic_unsupported: 'Microphone recording is not supported in this browser.',
            toast_voice_short: 'Recording was too short. Please speak a bit longer.',
            err_query_short: 'Please describe age, interests, and schedule in a bit more detail.',
            err_no_key: 'Gemini API key is not configured yet. Click "Set API Key" above or open an instant Demo Plan.',
            categories: {
                'Языки и образование': 'Languages & Education',
                'IT и программирование': 'IT & Programming',
                'Робототехника и STEM': 'Robotics & STEM',
                'Клубы и развитие': 'Clubs & Personal Growth',
                'Спорт и плавание': 'Sports & Swimming',
                'Спорт и секции': 'Sports & Athletics',
                'Творчество и искусство': 'Arts & Creativity',
                'Экзамены и олимпиады': 'Exams & Olympiads',
                'Ментальная арифметика и память': 'Mental Math & Memory',
                'Музыка, танцы и театр': 'Music, Dance & Theater',
                'Шахматы и настольные игры': 'Chess & Board Games',
                'Природа, туризм и экология': 'Nature, Outdoors & Eco',
                'Ремесла, шитьё и кулинария': 'Crafts, Sewing & Culinary',
            },
        },
        ru: {
            meta_title: 'Навигатор кружков и секций в Худжанде — Gemini AI',
            brand_short: 'Навигатор · Худжанд',
            smart_city_badge: 'Умный город',
            hackday_badge: 'Khujand Hack Day ’26 · Neuronit · Умный город',
            nav_search: 'Поиск',
            nav_catalog: 'Каталог',
            nav_about: 'О проекте',
            nav_history: 'История',
            nav_api_key: 'API-ключ',
            hero_title_line1: 'Навигатор кружков и секций',
            hero_title_highlight: 'в Худжанде',
            hero_subtitle: 'Умный подбор реальных центров Худжанда, сбалансированного расписания и чек-листа безопасности для семей на базе',
            search_placeholder_home: 'Например: Сын 10 лет, любит робототехнику и футбол, свободен после 15:00, бюджет средний...',
            search_placeholder_results: 'Запрос на English, Русском или Тоҷикӣ: возраст, интересы, время...',
            search_lang_hint: 'Поддерживаются English · Русский · Тоҷикӣ · язык определяется автоматически',
            search_lang_hint_short: 'English · Русский · Тоҷикӣ',
            btn_voice: 'Говорить с Gemini AI',
            btn_voice_short: 'Голос',
            btn_search: 'Подобрать с Gemini AI',
            btn_search_short: 'Найти',
            examples_heading: 'Попробуйте готовый пример в 1 клик',
            recent_local: 'Демо-планы и сохранённые:',
            jump_catalog: 'Смотреть :count проверенных центров и секций Худжанда',
            api_key_banner_text: 'Укажите ваш Google Gemini API-ключ для живых ИИ-подборов или откройте каталог из 90 мест и готовые демо-планы без ключа.',
            btn_set_api_key: 'Указать API-ключ',
            btn_try_demo_plan: 'Открыть демо-план (без ключа)',
            example_chips: [
                'Сын 10 лет, любит робототехнику и футбол, свободен после 15:00, бюджет средний',
                'Дочь 7 лет, рисование и английский язык, только выходные и среда вечером',
                'Подросток 14 лет, программирование и шахматы, без перегрузки перед школой',
                'Ребёнок 6 лет, плавание или гимнастика в Худжанде, нужна безопасная секция для новичка',
            ],
            catalog_db_badge: 'Локальная JSON-база (khujand_places.json) · :count мест',
            catalog_title: 'Каталог центров, кружков и секций Худжанда',
            catalog_count_heading: '(:count вариантов)',
            catalog_subtitle: 'Образовательные центры, языковые школы, IT-академии, робототехника, клубы, бассейны, спортивные секции и творческие студии Худжанда. Каталог передаётся в Gemini AI для точных рекомендаций.',
            catalog_search_placeholder: 'Поиск: название, улица, спорт, 10 лет...',
            age_filter_all: 'Любой возраст',
            age_filter_5_7: '5–7 лет',
            age_filter_8_11: '8–11 лет',
            age_filter_12_16: '12–16 лет',
            catalog_all_categories: 'Все направления',
            catalog_showing: 'Показано :shown из :total',
            catalog_nothing_found: 'Ничего не найдено',
            catalog_show_more: 'Показать ещё :next (осталось :remaining)',
            catalog_show_all: 'Показать все (:total)',
            catalog_collapse: 'Свернуть до :size',
            catalog_empty_title: 'По выбранному фильтру центры не найдены',
            catalog_empty_sub: 'Сбросьте фильтр или задайте свободный запрос выше.',
            catalog_reset_btn: 'Показать все центры',
            catalog_disclaimer: 'Мы не выдумываем телефоны и адреса: все контакты собраны из открытых источников Худжанда. Если номер не опубликован, на карточке честно указано «Уточняется при записи».',
            loading_provider: 'Gemini AI · база Худжанда',
            loading_steps: [
                'Анализируем интересы, возраст и каталог Худжанда...',
                'Составляем неделю без перегрузки...',
                'Формируем чек-лист безопасности и контакты...',
            ],
            voice_loading_steps: [
                'Слушаем и расшифровываем речь (English / Русский / Тоҷикӣ)...',
                'Подбираем центры Худжанда и неделю без перегрузки...',
                'Формируем чек-лист безопасности и голосовой ответ...',
            ],
            loading_pill_1: '1. Интересы и центры Худжанда',
            loading_pill_2: '2. Неделя без перегрузки',
            loading_pill_3: '3. Чек-лист безопасности',
            error_heading: 'Не удалось получить подбор от Gemini AI',
            btn_retry: 'Попробовать снова',
            btn_open_history: 'История',
            print_header_sub: 'Команда Neuronit · Khujand Hack Day ’26',
            print_query_prefix: 'Запрос семьи:',
            age_prefix: 'Возраст:',
            saved_local: 'Сохранено в localStorage',
            demo_badge: 'Готовый демо-план',
            btn_copy_plan: 'Скопировать план для семьи',
            btn_copied: 'Скопировано!',
            btn_print_pdf: 'Распечатать / PDF',
            summary_heading: 'Итог подбора Gemini AI',
            btn_speak_gemini: 'Голос Gemini: Озвучить ответ',
            btn_speak_loading: 'Генерируем голос Gemini...',
            btn_stop: 'Стоп',
            auto_speak_label: 'Автоозвучка после голосового запроса',
            gemini_audio_badge: 'Голос Gemini',
            section_activities: 'Подходящие центры, кружки и секции в Худжанде',
            options_count: 'варианта',
            verified_badge: 'Худжанд',
            section_weekly: 'Недельный план без перегрузки',
            weekly_badge: 'С учётом школы и отдыха',
            section_safety: 'Вопросы тренеру перед оплатой',
            section_safety_sub: 'Чек-лист безопасности и прозрачных условий',
            section_prep: 'Подготовка к первому занятию',
            section_prep_sub: 'Что подготовить ребёнку и семье заранее',
            btn_view_full_catalog: 'Посмотреть весь каталог Худжанда (:count)',
            field_address: 'Адрес',
            field_schedule: 'График',
            field_phone: 'Телефон',
            field_age: 'Возраст',
            link_map: 'На карте ↗',
            link_site: 'Перейти на сайт',
            link_source: 'Источник ↗',
            phone_tbd: 'Уточняется при записи',
            budget_tbd: 'Уточняется',
            schedule_tbd: 'По расписанию группы',
            btn_plan_with_center: 'Составить план с Gemini AI',
            plan_with_center_prompt: 'Подбери сбалансированный недельный план в Худжанде с учётом центра «:name» (:category), без перегрузки после школы и с чек-листом вопросов перед записью',
            apikey_modal_title: 'Настройки Google Gemini API',
            apikey_modal_sub: 'Ключ хранится только в вашем браузере (localStorage)',
            apikey_help: 'Получите бесплатный ключ на aistudio.google.com. Ключ никуда не передаётся, кроме прямых запросов в Google Gemini API.',
            btn_clear_key: 'Удалить ключ',
            btn_save_key: 'Сохранить',
            about_title: 'О проекте и проблеме',
            about_sub: 'Khujand Hack Day ’26 · Команда Neuronit · Тема «Умный город»',
            about_badge: 'О проекте',
            about_desc_html: '<strong>«Навигатор кружков и секций в Худжанде»</strong> — веб-сервис по теме <strong>«Умный город»</strong> для хакатона <strong>Khujand Hack Day ’26</strong> (команда <strong>Neuronit</strong>), созданный с использованием <strong>Google Gemini API</strong>.',
            problem_title: 'Проблема — как решают сейчас',
            problem_desc: 'Хаотичный поиск по чатам, случайным сторис и запись «наобум» без учёта школьной смены, дороги и отдыха, что приводит к перегрузке ребёнка.',
            solution_title: 'Решение — наш подход',
            solution_desc_html: 'За <strong>1 минуту</strong> сервис превращает текстовый или голосовой запрос в проверенные кружки Худжанда, недельное расписание без перегрузки, 5 вопросов безопасности и чек-лист.',
            audience_title: 'Для кого создан сервис',
            audience_desc_html: 'Для родителей детей и подростков <strong>5–16 лет в Худжанде</strong>, которые хотят осознанно и безопасно выбрать кружки с учётом школьной смены и бюджета в сомони.',
            about_close_cta: 'Перейти к поиску',
            history_title: 'История запросов (localStorage)',
            history_sub: 'Откройте любой сохранённый или демо-план в 1 клик',
            history_filter_placeholder: 'Поиск по истории...',
            btn_clear_history: 'Очистить мою историю',
            history_empty_title: 'Ничего не найдено',
            history_empty_sub: 'Измените фильтр или выполните новый поиск с Gemini AI.',
            voice_modal_title: 'Слушаю ваш запрос...',
            voice_modal_sub: 'Говорите свободно на English, Русском или Тоҷикӣ',
            voice_modal_example: 'Например: «Дочь 7 лет, рисование и английский» или «Писарам 10 сола аст, робототехника ва футболро дӯст медорад»',
            voice_cancel: 'Отмена',
            voice_stop_send: 'Стоп и найти',
            footer_brand: 'Навигатор кружков и секций в Худжанде',
            footer_meta: 'Команда Neuronit · Khujand Hack Day ’26 («Умный город»)',
            lang_badge: { en: 'Language: English', ru: 'Язык: Русский', tg: 'Забон: Тоҷикӣ' },
            toast_key_saved: 'Ключ Gemini API сохранён в localStorage',
            toast_key_cleared: 'Ключ Gemini API удалён',
            toast_copied: 'План с контактами скопирован для Telegram / WhatsApp',
            toast_demo_loaded: 'Открыт готовый демо-план (без API-ключа)',
            toast_history_cleared: 'Личная история очищена (демо-планы сохранены)',
            toast_voice_recognized: 'Речь распознана через Gemini AI',
            toast_tts_fallback: 'Голос Gemini недоступен — озвучиваем голосом браузера',
            toast_tts_autoplay: 'Аудио Gemini готово — нажмите Play',
            toast_mic_denied: 'Доступ к микрофону запрещён в браузере.',
            toast_mic_unsupported: 'Ваш браузер не поддерживает запись с микрофона.',
            toast_voice_short: 'Запись получилась слишком короткой. Попробуйте ещё раз.',
            err_query_short: 'Пожалуйста, опишите возраст, интересы и расписание подробнее.',
            err_no_key: 'Ключ Gemini API ещё не задан. Нажмите «Указать API-ключ» или откройте готовый демо-план.',
            categories: {
                'Языки и образование': 'Языки и образование',
                'IT и программирование': 'IT и программирование',
                'Робототехника и STEM': 'Робототехника и STEM',
                'Клубы и развитие': 'Клубы и развитие',
                'Спорт и плавание': 'Спорт и плавание',
                'Спорт и секции': 'Спорт и секции',
                'Творчество и искусство': 'Творчество и искусство',
                'Экзамены и олимпиады': 'Экзамены и олимпиады',
                'Ментальная арифметика и память': 'Ментальная арифметика и память',
                'Музыка, танцы и театр': 'Музыка, танцы и театр',
                'Шахматы и настольные игры': 'Шахматы и настольные игры',
                'Природа, туризм и экология': 'Природа, туризм и экология',
                'Ремесла, шитьё и кулинария': 'Ремесла, шитьё и кулинария',
            },
        },
        tg: {
            meta_title: 'Роҳнамои маҳфил ва бахшҳо дар Хуҷанд — Gemini AI',
            brand_short: 'Роҳнамо · Хуҷанд',
            smart_city_badge: 'Шаҳри ҳушманд',
            hackday_badge: 'Khujand Hack Day ’26 · Neuronit · Шаҳри ҳушманд',
            nav_search: 'Ҷустуҷӯ',
            nav_catalog: 'Каталог',
            nav_about: 'Дар бораи лоиҳа',
            nav_history: 'Таърих',
            nav_api_key: 'Калиди API',
            hero_title_line1: 'Роҳнамои маҳфил ва бахшҳо',
            hero_title_highlight: 'дар Хуҷанд',
            hero_subtitle: 'Интихоби ҳушмандонаи марказҳои воқеии Хуҷанд, ҷадвали мутавозини ҳафтаина ва чек-листи бехатарӣ барои оилаҳо дар асоси',
            search_placeholder_home: 'Масалан: Писари 10-сола, робототехника ва футболро дӯст медорад, пас аз 15:00 озод аст...',
            search_placeholder_results: 'Дархост бо Тоҷикӣ, Русский ё English: синну сол, шавқ, вақт...',
            search_lang_hint: 'Дастгирии English · Русский · Тоҷикӣ · забон ба таври худкор муайян мешавад',
            search_lang_hint_short: 'English · Русский · Тоҷикӣ',
            btn_voice: 'Бо Gemini AI сӯҳбат кунед',
            btn_voice_short: 'Овоз',
            btn_search: 'Бо Gemini AI интихоб кунед',
            btn_search_short: 'Ёфтан',
            examples_heading: 'Намунаи тайёрро бо 1 клик санҷед',
            recent_local: 'Намунаҳо ва сабтшудаҳо:',
            jump_catalog: 'Дидани :count марказ ва бахшҳои санҷидашудаи Хуҷанд',
            api_key_banner_text: 'Барои интихоби зинда калиди Google Gemini API-ро ворид кунед ё каталоги 90 макон ва нақшаҳои намунавиро бе калид бинед.',
            btn_set_api_key: 'Ворид кардани калид',
            btn_try_demo_plan: 'Кушодани намуна (бе калид)',
            example_chips: [
                'Писари 10-сола, робототехника ва футболро дӯст медорад, пас аз 15:00 озод аст, буҷаи миёна',
                'Духтари 7-сола, расмкашӣ ва забони англисӣ, танҳо рӯзҳои истироҳат ва чоршанбе шом',
                'Навраси 14-сола, барномасозӣ ва шоҳмот, бе бори зиёдатӣ пеш аз мактаб',
                'Кӯдаки 6-сола, шиноварӣ ё гимнастика дар Хуҷанд, бахши бехатар барои навкор лозим аст',
            ],
            catalog_db_badge: 'Пойгоҳи JSON (khujand_places.json) · :count макон',
            catalog_title: 'Каталоги марказҳо, маҳфилҳо ва бахшҳои Хуҷанд',
            catalog_count_heading: '(:count вариант)',
            catalog_subtitle: 'Марказҳои таълимӣ, курсҳои забон, IT-академияҳо, робототехника, клубҳо, ҳавзҳои шиноварӣ, варзиш ва студияҳои Хуҷанд. Тамоми каталог ба Gemini AI фиристода мешавад.',
            catalog_search_placeholder: 'Ҷустуҷӯ: ном, кӯча, варзиш, 10 сола...',
            age_filter_all: 'Ҳама синну сол',
            age_filter_5_7: '5–7 сола',
            age_filter_8_11: '8–11 сола',
            age_filter_12_16: '12–16 сола',
            catalog_all_categories: 'Ҳамаи самтҳо',
            catalog_showing: 'Нишон дода шуд :shown аз :total',
            catalog_nothing_found: 'Ҳеҷ чиз ёфт нашуд',
            catalog_show_more: 'Боз :next-то нишон диҳед (:remaining боқӣ)',
            catalog_show_all: 'Ҳамаро нишон диҳед (:total)',
            catalog_collapse: 'То :size-то кӯтоҳ кардан',
            catalog_empty_title: 'Аз рӯи филтр марказ ёфт нашуд',
            catalog_empty_sub: 'Филтрро тоза кунед ё дар боло дархост нависед.',
            catalog_reset_btn: 'Нишон додани ҳамаи марказҳо',
            catalog_disclaimer: 'Мо рақамҳо ва суроғаҳоро бофта намебарорем: ҳамаи тамосҳо аз манбаъҳои кушодаи Хуҷанд ҷамъоварӣ шудаанд.',
            loading_provider: 'Gemini AI · пойгоҳи Хуҷанд',
            loading_steps: [
                'Шавқу рағбат, синну сол ва каталоги Хуҷандро таҳлил мекунем...',
                'Ҷадвали ҳафтаинаи бе бори зиёдатиро месозем...',
                'Чек-листи бехатарӣ ва тамосҳоро омода мекунем...',
            ],
            voice_loading_steps: [
                'Нуқтро гӯш мекунем ва матн месозем (Тоҷикӣ / Русский / English)...',
                'Марказҳои Хуҷанд ва нақшаи мутавозинро интихоб мекунем...',
                'Чек-листи бехатарӣ ва ҷавоби овозиро омода мекунем...',
            ],
            loading_pill_1: '1. Шавқ ва марказҳои Хуҷанд',
            loading_pill_2: '2. Ҳафта бе бори зиёдатӣ',
            loading_pill_3: '3. Чек-листи бехатарӣ',
            error_heading: 'Гирифтани нақша аз Gemini AI муяссар нашуд',
            btn_retry: 'Боз кӯшиш кунед',
            btn_open_history: 'Таърих',
            print_header_sub: 'Гурӯҳи Neuronit · Khujand Hack Day ’26',
            print_query_prefix: 'Дархости оила:',
            age_prefix: 'Синну сол:',
            saved_local: 'Дар localStorage сабт шуд',
            demo_badge: 'Нақшаи намунавӣ',
            btn_copy_plan: 'Нусхабардории нақша',
            btn_copied: 'Нусхабардорӣ шуд!',
            btn_print_pdf: 'Чоп / PDF',
            summary_heading: 'Хулосаи интихоби Gemini AI',
            btn_speak_gemini: 'Овози Gemini: Хониши ҷавоб',
            btn_speak_loading: 'Овози Gemini омода мешавад...',
            btn_stop: 'Ист',
            auto_speak_label: 'Худкор хондан пас аз дархости овозӣ',
            gemini_audio_badge: 'Овози Gemini',
            section_activities: 'Марказҳо, маҳфилҳо ва бахшҳои мувофиқ дар Хуҷанд',
            options_count: 'вариант',
            verified_badge: 'Хуҷанд',
            section_weekly: 'Нақшаи ҳафтаина бе бори зиёдатӣ',
            weekly_badge: 'Бо назардошти мактаб ва истироҳат',
            section_safety: '5 саволи муҳим пеш аз пардохт',
            section_safety_sub: 'Чек-листи бехатарӣ ва шароити шаффоф',
            section_prep: 'Омодагӣ ба машғулияти аввал',
            section_prep_sub: 'Чиро пешакӣ омода кардан лозим аст',
            btn_view_full_catalog: 'Дидани тамоми каталоги Хуҷанд (:count)',
            field_address: 'Суроға',
            field_schedule: 'Ҷадвал',
            field_phone: 'Телефон',
            field_age: 'Синну сол',
            link_map: 'Дар харита ↗',
            link_site: 'Гузаштан ба сомона',
            link_source: 'Манбаъ ↗',
            phone_tbd: 'Ҳангоми сабти ном дақиқ мешавад',
            budget_tbd: 'Дақиқ карда мешавад',
            schedule_tbd: 'Тибқи ҷадвали гурӯҳ',
            btn_plan_with_center: 'Сохтани нақша бо Gemini AI',
            plan_with_center_prompt: 'Бо назардошти маркази «:name» (:category) нақшаи мутавозини ҳафтаина дар Хуҷанд бисоз, бе бори зиёдатӣ пас аз мактаб',
            apikey_modal_title: 'Танзимоти Google Gemini API',
            apikey_modal_sub: 'Танҳо дар браузери шумо сабт мешавад (localStorage)',
            apikey_help: 'Калиди ройгонро аз aistudio.google.com гиред. Калид танҳо мустақиман ба Google Gemini API фиристода мешавад.',
            btn_clear_key: 'Тоза кардани калид',
            btn_save_key: 'Сабт кардан',
            about_title: 'Дар бораи лоиҳа ва мушкилот',
            about_sub: 'Khujand Hack Day ’26 · Гурӯҳи Neuronit · «Шаҳри ҳушманд»',
            about_badge: 'Дар бораи лоиҳа',
            about_desc_html: '<strong>«Роҳнамои маҳфил ва бахшҳо дар Хуҷанд»</strong> — хидмати веб дар мавзӯи <strong>«Шаҳри ҳушманд»</strong> барои <strong>Khujand Hack Day ’26</strong> (гурӯҳи <strong>Neuronit</strong>), дар асоси <strong>Google Gemini API</strong>.',
            problem_title: 'Мушкилот — имрӯз чӣ гуна аст',
            problem_desc: 'Ҷустуҷӯи бетартиб дар чатҳо ва сабти ном «ба таваккал» — бе назардошти басти мактаб, роҳ ва истироҳат.',
            solution_title: 'Ҳал — пешниҳоди мо',
            solution_desc_html: 'Дар <strong>1 дақиқа</strong> барнома дархости матнӣ ё овозиро ба марказҳои Хуҷанд, ҷадвали бе бори зиёдатӣ, 5 саволи бехатарӣ ва чек-лист табдил медиҳад.',
            audience_title: 'Барои кӣ сохта шудааст',
            audience_desc_html: 'Барои волидони кӯдакон ва наврасони <strong>5–16 сола дар Хуҷанд</strong> бо назардошти басти мактаб ва буҷа бо сомонӣ.',
            about_close_cta: 'Гузаштан ба ҷустуҷӯ',
            history_title: 'Таърихи дархостҳо (localStorage)',
            history_sub: 'Ҳар як нақшаи сабтшуда ё намунавиро бо 1 клик кушоед',
            history_filter_placeholder: 'Ҷустуҷӯ дар таърих...',
            btn_clear_history: 'Тоза кардани таърих',
            history_empty_title: 'Ҳеҷ чиз ёфт нашуд',
            history_empty_sub: 'Филтрро иваз кунед ё ҷустуҷӯи нав анҷом диҳед.',
            voice_modal_title: 'Дархости шуморо гӯш мекунам...',
            voice_modal_sub: 'Озодона бо Тоҷикӣ, Русский ё English сухан гӯед',
            voice_modal_example: 'Масалан: «Писарам 10 сола аст, робототехника ва футболро дӯст медорад»',
            voice_cancel: 'Бекор кардан',
            voice_stop_send: 'Ист ва ҷустуҷӯ',
            footer_brand: 'Роҳнамои маҳфил ва бахшҳо дар Хуҷанд',
            footer_meta: 'Гурӯҳи Neuronit · Khujand Hack Day ’26 («Шаҳри ҳушманд»)',
            lang_badge: { en: 'Language: English', ru: 'Язык: Русский', tg: 'Забон: Тоҷикӣ' },
            toast_key_saved: 'Калиди Gemini API дар localStorage сабт шуд',
            toast_key_cleared: 'Калиди Gemini API тоза шуд',
            toast_copied: 'Нақша бо тамосҳо нусхабардорӣ шуд',
            toast_demo_loaded: 'Нақшаи намунавӣ кушода шуд (бе калиди API)',
            toast_history_cleared: 'Таърихи шахсӣ тоза шуд (намунаҳо боқӣ монданд)',
            toast_voice_recognized: 'Нуқт тавассути Gemini AI шинохта шуд',
            toast_tts_fallback: 'Овози Gemini дастнорас — бо овози браузер мехонем',
            toast_tts_autoplay: 'Аудиои Gemini омода — Play-ро пахш кунед',
            toast_mic_denied: 'Дастрасӣ ба микрофон манъ шудааст.',
            toast_mic_unsupported: 'Браузер сабти микрофонро дастгирӣ намекунад.',
            toast_voice_short: 'Сабт хеле кӯтоҳ шуд. Боз кӯшиш кунед.',
            err_query_short: 'Лутфан синну сол, шавқ ва вақти кӯдакро муфассалтар нависед.',
            err_no_key: 'Калиди Gemini API ворид нашудааст. «Ворид кардани калид» ё «Кушодани намуна»-ро пахш кунед.',
            categories: {
                'Языки и образование': 'Забонҳо ва маориф',
                'IT и программирование': 'IT ва барномасозӣ',
                'Робототехника и STEM': 'Робототехника ва STEM',
                'Клубы и развитие': 'Клубҳо ва рушди шахсӣ',
                'Спорт и плавание': 'Варзиш ва шиноварӣ',
                'Спорт и секции': 'Варзиш ва бахшҳо',
                'Творчество и искусство': 'Эҷодиёт ва санъат',
                'Экзамены и олимпиады': 'Имтиҳонҳо ва олимпиадаҳо',
                'Ментальная арифметика и память': 'Арифметикаи зеҳнӣ ва хотира',
                'Музыка, танцы и театр': 'Мусиқӣ, рақс ва театр',
                'Шахматы и настольные игры': 'Шоҳмот ва бозиҳои рӯимизӣ',
                'Природа, туризм и экология': 'Табиат, сайёҳӣ ва экология',
                'Ремесла, шитьё и кулинария': 'Ҳунармандӣ, дӯзандагӣ ва ошпазӣ',
            },
        },
    };

    // Custom Bespoke SVG Illustrations per Direction
    const ILLUSTRATIONS = {
        robotics: { bg: 'from-blue-50 via-indigo-50/70 to-sky-50', badgeBg: 'bg-blue-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><circle cx="204" cy="24" r="36" fill="#DBEAFE" fill-opacity="0.7"/><rect x="86" y="24" width="68" height="48" rx="14" fill="#FFF" stroke="#1A73E8" stroke-width="2.5"/><line x1="120" y1="12" x2="120" y2="24" stroke="#1A73E8" stroke-width="2.5"/><circle cx="120" cy="10" r="4" fill="#EA4335"/><circle cx="105" cy="46" r="6" fill="#4285F4"/><circle cx="135" cy="46" r="6" fill="#34A853"/><rect x="106" y="59" width="28" height="4.5" rx="2.25" fill="#FBBC04"/><path d="M98 78H142L148 92H92L98 78Z" fill="#E8F0FE" stroke="#1A73E8" stroke-width="2"/></svg>` },
        it: { bg: 'from-indigo-50 via-blue-50/70 to-cyan-50', badgeBg: 'bg-indigo-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><rect x="64" y="16" width="112" height="66" rx="10" fill="#FFF" stroke="#4F46E5" stroke-width="2.5"/><path d="M64 30H176" stroke="#E0E7FF" stroke-width="2"/><circle cx="76" cy="23" r="2.5" fill="#EA4335"/><circle cx="85" cy="23" r="2.5" fill="#FBBC04"/><circle cx="94" cy="23" r="2.5" fill="#34A853"/><path d="M96 46L86 55L96 64M144 46L154 55L144 64" stroke="#1A73E8" stroke-width="3" stroke-linecap="round"/><path d="M126 42L114 68" stroke="#34A853" stroke-width="3" stroke-linecap="round"/></svg>` },
        languages: { bg: 'from-violet-50 via-purple-50/70 to-blue-50', badgeBg: 'bg-violet-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><rect x="54" y="18" width="76" height="46" rx="14" fill="#FFF" stroke="#7C3AED" stroke-width="2.5"/><text x="92" y="47" text-anchor="middle" fill="#7C3AED" font-weight="800" font-size="18">ABC</text><rect x="116" y="40" width="72" height="42" rx="14" fill="#EEF2FF" stroke="#1A73E8" stroke-width="2.5"/><text x="152" y="66" text-anchor="middle" fill="#1A73E8" font-weight="700" font-size="14">Hello!</text></svg>` },
        clubs: { bg: 'from-sky-50 via-blue-50/70 to-emerald-50', badgeBg: 'bg-sky-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><circle cx="120" cy="48" r="28" fill="#FFF" stroke="#0284C7" stroke-width="2.5"/><ellipse cx="120" cy="48" rx="12" ry="28" stroke="#38BDF8" stroke-width="2"/><line x1="92" y1="48" x2="148" y2="48" stroke="#38BDF8" stroke-width="2"/><circle cx="72" cy="36" r="8" fill="#FBBC04"/><circle cx="168" cy="64" r="9" fill="#34A853"/></svg>` },
        swimming: { bg: 'from-cyan-50 via-sky-50/70 to-teal-50', badgeBg: 'bg-cyan-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><circle cx="196" cy="24" r="20" fill="#FEF08A"/><circle cx="116" cy="36" r="10" fill="#0891B2"/><path d="M24 68C40 58 56 78 72 68C88 58 104 78 120 68C136 58 152 78 168 68C184 58 200 78 216 68" stroke="#06B6D4" stroke-width="3.5" stroke-linecap="round"/></svg>` },
        sport: { bg: 'from-emerald-50 via-green-50/70 to-lime-50', badgeBg: 'bg-emerald-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><circle cx="120" cy="52" r="28" fill="#FFF" stroke="#059669" stroke-width="2.5"/><polygon points="120,38 131,46 127,59 113,59 109,46" fill="#10B981"/><path d="M56 36H74M50 48H70M58 60H74" stroke="#34D399" stroke-width="3" stroke-linecap="round"/></svg>` },
        art: { bg: 'from-amber-50 via-orange-50/70 to-rose-50', badgeBg: 'bg-amber-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><path d="M118 20C88 20 68 38 68 58C68 74 82 86 100 86C108 86 112 81 112 75C112 71 115 68 120 68H132C150 68 164 56 164 42C164 29 144 20 118 20Z" fill="#FFF" stroke="#D97706" stroke-width="2.5"/><circle cx="94" cy="46" r="6" fill="#EA4335"/><circle cx="114" cy="36" r="6" fill="#FBBC04"/><circle cx="136" cy="40" r="6" fill="#34A853"/><circle cx="144" cy="54" r="5" fill="#4285F4"/></svg>` },
        chess: { bg: 'from-slate-50 via-purple-50/50 to-amber-50/60', badgeBg: 'bg-purple-700', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><rect x="52" y="68" width="136" height="18" rx="4" fill="#FFF" stroke="#6D28D9" stroke-width="2"/><path d="M104 68L108 42C102 38 102 28 112 22L120 18L128 24C135 30 134 40 128 45L136 68H104Z" fill="#FFF" stroke="#6D28D9" stroke-width="2.5"/></svg>` },
        exams: { bg: 'from-blue-50 via-indigo-50/60 to-amber-50/50', badgeBg: 'bg-blue-700', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><rect x="74" y="16" width="84" height="72" rx="10" fill="#FFF" stroke="#1D4ED8" stroke-width="2.5"/><path d="M90 36L96 42L108 30M90 54L96 60L108 48" stroke="#34A853" stroke-width="3" stroke-linecap="round"/><circle cx="164" cy="64" r="18" fill="#FEF3C7" stroke="#D97706" stroke-width="2.5"/><text x="164" y="69" text-anchor="middle" fill="#B45309" font-weight="800" font-size="13">A+</text></svg>` },
        memory: { bg: 'from-fuchsia-50 via-purple-50/60 to-sky-50/60', badgeBg: 'bg-purple-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><rect x="68" y="24" width="104" height="58" rx="12" fill="#FFF" stroke="#9333EA" stroke-width="2.5"/><circle cx="96" cy="42" r="6" fill="#4285F4"/><circle cx="114" cy="42" r="6" fill="#EA4335"/><circle cx="144" cy="42" r="6" fill="#FBBC04"/><circle cx="102" cy="62" r="6" fill="#34A853"/><circle cx="132" cy="62" r="6" fill="#9333EA"/></svg>` },
        music: { bg: 'from-rose-50 via-pink-50/70 to-amber-50/60', badgeBg: 'bg-rose-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><path d="M98 72V28L154 20V64" stroke="#E11D48" stroke-width="3.5" stroke-linecap="round"/><ellipse cx="88" cy="72" rx="11" ry="8" fill="#E11D48"/><ellipse cx="144" cy="64" rx="11" ry="8" fill="#1A73E8"/></svg>` },
        nature: { bg: 'from-emerald-50 via-teal-50/70 to-lime-50', badgeBg: 'bg-green-700', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><circle cx="192" cy="24" r="16" fill="#FDE047"/><path d="M24 88L78 36L124 88H24Z" fill="#DCFCE7" stroke="#15803D" stroke-width="2"/><path d="M96 88L148 30L208 88H96Z" fill="#BBF7D0" stroke="#15803D" stroke-width="2.5"/></svg>` },
        crafts: { bg: 'from-orange-50 via-amber-50/70 to-rose-50/60', badgeBg: 'bg-orange-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><circle cx="120" cy="52" r="28" fill="#FFF" stroke="#EA580C" stroke-width="2.5"/><path d="M108 52L120 40L132 52L120 64L108 52Z" fill="#FDE68A" stroke="#EA580C" stroke-width="2"/></svg>` },
        education: { bg: 'from-blue-50 via-slate-50 to-emerald-50/60', badgeBg: 'bg-blue-600', svg: `<svg viewBox="0 0 240 104" class="w-full h-full" fill="none"><path d="M64 42L120 20L176 42L120 64L64 42Z" fill="#FFF" stroke="#1A73E8" stroke-width="2.5"/><path d="M84 50V70C84 76 100 82 120 82C140 82 156 76 156 70V50" fill="#E8F0FE" stroke="#1A73E8" stroke-width="2.5"/></svg>` },
    };

    const state = {
        locale: 'en', // English default
        mode: 'home',
        places: [],
        sampleHistory: [],
        userHistory: [],
        currentRecord: null,
        lastQuery: '',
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

    function getSavedLocale() {
        try {
            const urlLang = new URLSearchParams(window.location.search).get('lang');
            if (urlLang && I18N[urlLang]) return urlLang;
            const saved = localStorage.getItem(STORAGE_KEY_LANG);
            if (saved && I18N[saved]) return saved;
        } catch {}
        return 'en';
    }

    function t(key, params = {}) {
        const dict = I18N[state.locale] || I18N.en;
        let val = dict[key] ?? I18N.en[key] ?? key;
        if (typeof val !== 'string') return val;
        Object.entries(params).forEach(([k, v]) => {
            val = val.replace(new RegExp(`:${k}`, 'g'), String(v));
        });
        return val;
    }

    function translateCategory(dbCat) {
        const map = (I18N[state.locale] || I18N.en).categories || {};
        return map[dbCat] || dbCat || '';
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function getIllustration(key) {
        return ILLUSTRATIONS[key] || ILLUSTRATIONS.education;
    }

    function guessIllustrationKey(text) {
        const lower = (text || '').toLowerCase();
        if (/робот|robot|lego|stem/.test(lower)) return 'robotics';
        if (/\bit\b|програм|program|python/.test(lower)) return 'it';
        if (/экзамен|exam|нцт|ielts/.test(lower)) return 'exams';
        if (/ментальн|mental|memory|памят/.test(lower)) return 'memory';
        if (/музык|music|танц|dance|театр|theater/.test(lower)) return 'music';
        if (/природ|nature|eco|эколог/.test(lower)) return 'nature';
        if (/шить|sew|craft|кулинар|culinar/.test(lower)) return 'crafts';
        if (/плав|swim|бассейн|pool/.test(lower)) return 'swimming';
        if (/шахм|chess|настольн|board/.test(lower)) return 'chess';
        if (/рисов|draw|art|творч/.test(lower)) return 'art';
        if (/язык|lang|англ|english/.test(lower)) return 'languages';
        if (/клуб|club|american/.test(lower)) return 'clubs';
        if (/футбол|football|sport|спорт|гимн/.test(lower)) return 'sport';
        return 'education';
    }

    function getCategoryColors(cat) {
        const lower = (cat || '').toLowerCase();
        if (/робот|robot|it|програм|exam|экзамен|олимпиад/.test(lower)) return 'bg-blue-50 text-blue-700 border-blue-200';
        if (/спорт|sport|футбол|плав|swim|природ|nature|эколог/.test(lower)) return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        if (/музык|music|танц|dance|театр|theater/.test(lower)) return 'bg-rose-50 text-rose-700 border-rose-200';
        if (/творч|art|рисов|ремесл|craft|шить|кулинар/.test(lower)) return 'bg-amber-50 text-amber-800 border-amber-200';
        if (/язык|lang|шахм|chess|настольн|ментальн|mental|клуб|club/.test(lower)) return 'bg-purple-50 text-purple-700 border-purple-200';
        return 'bg-gray-100 text-gray-700 border-gray-200';
    }

    function renderLogoBadge(logoUrl, initials, illKey) {
        const ill = getIllustration(illKey);
        const safe = escapeHtml(initials || 'KH');
        if (logoUrl) {
            return `<div class="relative h-11 w-11 shrink-0 rounded-xl bg-white border border-gray-200 shadow-sm flex items-center justify-center overflow-hidden">
                <img src="${escapeHtml(logoUrl)}" alt="${safe}" loading="lazy" class="h-7 w-7 object-contain" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <span style="display:none" class="h-full w-full items-center justify-center font-display text-xs font-extrabold text-white ${ill.badgeBg}">${safe}</span>
            </div>`;
        }
        return `<div class="relative h-11 w-11 shrink-0 rounded-xl border border-white/80 shadow-sm flex items-center justify-center font-display text-xs font-extrabold text-white ${ill.badgeBg}">${safe}</div>`;
    }

    // DOM refs
    const appShell = document.getElementById('app-shell');
    const topHeader = document.getElementById('top-header');
    const headerBrandTitle = document.getElementById('header-brand-title');
    const homeView = document.getElementById('home-view');
    const resultsView = document.getElementById('results-view');
    const resultsSearchDock = document.getElementById('results-search-dock');
    const homeInput = document.getElementById('home-query-input');
    const resultsInput = document.getElementById('results-query-input');
    const homeClearBtn = document.getElementById('home-clear-btn');
    const resultsClearBtn = document.getElementById('results-clear-btn');
    const homeErrorBox = document.getElementById('home-error-box');
    const apiKeyBanner = document.getElementById('api-key-banner');
    const apiKeyStatusDot = document.getElementById('apikey-status-dot');

    const catalogSection = document.getElementById('catalog-section');
    const catalogGrid = document.getElementById('catalog-grid');
    const catalogPills = document.getElementById('catalog-category-pills');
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
    const activitiesCountLabel = document.getElementById('activities-count-label');
    const activitiesGrid = document.getElementById('result-activities-grid');
    const weeklyPlanContainer = document.getElementById('result-weekly-plan');
    const safetyList = document.getElementById('result-safety-list');
    const prepList = document.getElementById('result-prep-list');
    const safetyProgress = document.getElementById('safety-progress');
    const prepProgress = document.getElementById('prep-progress');

    const geminiSpeakBtn = document.getElementById('gemini-speak-btn');
    const geminiSpeakLabel = document.getElementById('gemini-speak-label');
    const geminiStopAudioBtn = document.getElementById('gemini-stop-audio-btn');
    const geminiVoiceSelect = document.getElementById('gemini-voice-select');
    const autoSpeakToggle = document.getElementById('auto-speak-toggle');
    const geminiAudioWrap = document.getElementById('gemini-audio-wrap');
    const geminiAudioMeta = document.getElementById('gemini-audio-meta');
    const geminiAudioPlayer = document.getElementById('gemini-audio-player');

    const apiKeyModal = document.getElementById('apikey-modal');
    const apiKeyInput = document.getElementById('apikey-input');
    const modelSelect = document.getElementById('model-select');
    const aboutModal = document.getElementById('about-modal');
    const historyDrawer = document.getElementById('history-drawer');
    const historyList = document.getElementById('history-list');
    const historyFilterInput = document.getElementById('history-filter-input');
    const historyCountBadge = document.getElementById('history-count-badge');
    const voiceRecorderModal = document.getElementById('voice-recorder-modal');
    const voiceTimerEl = document.getElementById('voice-timer');

    const toastEl = document.getElementById('toast-notification');
    const toastText = document.getElementById('toast-text');
    let toastTimer = null;

    function showToast(msg) {
        toastText.textContent = msg;
        toastEl.classList.remove('hidden');
        toastEl.classList.add('flex');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toastEl.classList.add('hidden');
            toastEl.classList.remove('flex');
        }, 2800);
    }

    function autoResize(el) {
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 160) + 'px';
    }

    function syncClearButtons() {
        homeClearBtn?.classList.toggle('hidden', !homeInput.value.trim());
        resultsClearBtn?.classList.toggle('hidden', !resultsInput.value.trim());
    }

    function syncApiKeyIndicator() {
        const hasKey = Boolean(window.GeminiClient.getApiKey());
        if (apiKeyStatusDot) {
            apiKeyStatusDot.className = hasKey ? 'h-2 w-2 rounded-full bg-ggreen' : 'h-2 w-2 rounded-full bg-amber-400';
        }
        if (apiKeyBanner) {
            apiKeyBanner.classList.toggle('hidden', hasKey);
        }
    }

    // History management (localStorage + Demo plans)
    function loadUserHistory() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY_HISTORY);
            const parsed = JSON.parse(raw || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    }

    function saveUserHistory() {
        try {
            localStorage.setItem(STORAGE_KEY_HISTORY, JSON.stringify(state.userHistory.slice(0, 30)));
        } catch {}
    }

    function getAllHistory() {
        return [...state.userHistory, ...state.sampleHistory];
    }

    // Dynamic Localization (switches EN / RU / TJ smoothly without reload)
    function applyLocale(lang) {
        state.locale = I18N[lang] ? lang : 'en';
        try {
            localStorage.setItem(STORAGE_KEY_LANG, state.locale);
        } catch {}

        document.documentElement.lang = state.locale;
        document.title = t('meta_title');
        appShell.dataset.locale = state.locale;

        document.querySelectorAll('[data-i18n]').forEach((el) => {
            const key = el.dataset.i18n;
            const val = t(key);
            if (typeof val === 'string') el.textContent = val;
        });

        document.querySelectorAll('[data-i18n-html]').forEach((el) => {
            const key = el.dataset.i18nHtml;
            const val = t(key);
            if (typeof val === 'string') el.innerHTML = val;
        });

        document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
            const key = el.dataset.i18nPlaceholder;
            const val = t(key);
            if (typeof val === 'string') el.setAttribute('placeholder', val);
        });

        document.querySelectorAll('[data-switch-lang]').forEach((btn) => {
            const active = btn.dataset.switchLang === state.locale;
            btn.className = active
                ? 'lang-switch-btn rounded-full px-2.5 py-1 text-[11px] sm:text-xs font-semibold transition bg-white text-gblue shadow-xs border border-blue-100'
                : 'lang-switch-btn rounded-full px-2.5 py-1 text-[11px] sm:text-xs font-semibold transition text-gmuted hover:text-gink';
        });

        renderExampleChips();
        renderCatalogPills();
        renderCatalog();
        renderHistoryList();
        renderHomeRecentPills();
        updateCatalogCounters();

        if (state.currentRecord && state.mode === 'results') {
            renderRecord(state.currentRecord);
        }
    }

    function updateCatalogCounters() {
        const count = state.places.length;
        const navCount = document.getElementById('nav-catalog-count');
        const jumpLabel = document.getElementById('jump-catalog-label');
        const dbBadge = document.getElementById('catalog-db-badge-text');
        const countHeading = document.getElementById('catalog-count-heading');
        const resultsCatalogBtn = document.getElementById('results-view-catalog-label');

        if (navCount) navCount.textContent = String(count);
        if (jumpLabel) jumpLabel.textContent = t('jump_catalog', { count });
        if (dbBadge) dbBadge.textContent = t('catalog_db_badge', { count });
        if (countHeading) countHeading.textContent = t('catalog_count_heading', { count });
        if (resultsCatalogBtn) resultsCatalogBtn.textContent = t('btn_view_full_catalog', { count });
    }

    function renderExampleChips() {
        const grid = document.getElementById('example-chips-grid');
        if (!grid) return;
        const chips = (I18N[state.locale] || I18N.en).example_chips || [];
        grid.innerHTML = chips.map((q) => `
            <button type="button" data-example-query="${escapeHtml(q)}" class="example-chip google-chip group flex items-start gap-2.5 rounded-2xl border border-gray-200 bg-white px-4 py-3 text-left">
                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-gblue group-hover:bg-gblue group-hover:text-white transition">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </span>
                <span class="text-xs sm:text-sm text-gink leading-snug">${escapeHtml(q)}</span>
            </button>
        `).join('');
    }

    function renderCatalogPills() {
        if (!catalogPills) return;
        const counts = new Map();
        state.places.forEach((p) => counts.set(p.category, (counts.get(p.category) || 0) + 1));

        const pillsHtml = [
            `<button type="button" data-catalog-cat="all" class="catalog-cat-btn rounded-full border px-4 py-1.5 text-xs sm:text-sm font-medium transition ${state.activeCatalogCategory === 'all' ? 'border-gblue bg-gblue text-white' : 'border-gray-200 bg-white text-gink hover:border-blue-300'}">${escapeHtml(t('catalog_all_categories'))} (${state.places.length})</button>`,
        ];

        counts.forEach((cnt, dbCat) => {
            const selected = state.activeCatalogCategory === dbCat;
            pillsHtml.push(
                `<button type="button" data-catalog-cat="${escapeHtml(dbCat)}" class="catalog-cat-btn rounded-full border px-3.5 py-1.5 text-xs sm:text-sm font-medium transition ${selected ? 'border-gblue bg-gblue text-white' : 'border-gray-200 bg-white text-gink hover:border-blue-300 hover:bg-blue-50/50'}">${escapeHtml(translateCategory(dbCat))} <span class="opacity-70">(${cnt})</span></button>`
            );
        });

        catalogPills.innerHTML = pillsHtml.join('');
    }

    function parseAgeBounds(ageStr) {
        const nums = String(ageStr || '').match(/\d+/g);
        if (!nums || !nums.length) return [5, 16];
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
        const ageMatch = searchTerm.match(/^(\d{1,2})(?:\s*(?:лет|года|год|сола|yrs?|years?))?$/i);

        const filtered = state.places.filter((place) => {
            if (state.activeCatalogCategory !== 'all' && place.category !== state.activeCatalogCategory) return false;
            if (!matchesAgeBucket(place.age_range, state.activeCatalogAge)) return false;
            if (!searchTerm) return true;
            if (ageMatch) {
                const target = parseInt(ageMatch[1], 10);
                const [min, max] = parseAgeBounds(place.age_range);
                if (target >= min && target <= max) return true;
            }
            return (place.name || '').toLowerCase().includes(searchTerm)
                || (place.category || '').toLowerCase().includes(searchTerm)
                || translateCategory(place.category).toLowerCase().includes(searchTerm)
                || (place.description || '').toLowerCase().includes(searchTerm)
                || (place.address || '').toLowerCase().includes(searchTerm)
                || (place.age_range || '').toLowerCase().includes(searchTerm);
        });

        catalogEmpty?.classList.toggle('hidden', filtered.length > 0);
        const visible = filtered.slice(0, state.catalogVisibleLimit);
        const remaining = Math.max(0, filtered.length - visible.length);
        const isExpanded = visible.length > state.catalogPageSize;

        if (catalogStatusText) {
            catalogStatusText.textContent = filtered.length === 0
                ? t('catalog_nothing_found')
                : t('catalog_showing', { shown: visible.length, total: filtered.length });
        }
        if (catalogQuickToggleBtn) {
            catalogQuickToggleBtn.classList.toggle('hidden', filtered.length <= state.catalogPageSize);
            catalogQuickToggleBtn.textContent = remaining > 0
                ? t('catalog_show_all', { total: filtered.length })
                : t('catalog_collapse', { size: state.catalogPageSize });
        }
        catalogPaginationBar?.classList.toggle('hidden', filtered.length <= state.catalogPageSize);
        if (catalogLoadMoreBtn) {
            catalogLoadMoreBtn.classList.toggle('hidden', remaining === 0);
            catalogLoadMoreBtn.querySelector('span').textContent = t('catalog_show_more', {
                next: Math.min(state.catalogPageSize, remaining),
                remaining,
            });
        }
        if (catalogShowAllBtn) {
            catalogShowAllBtn.classList.toggle('hidden', remaining === 0);
            catalogShowAllBtn.querySelector('span').textContent = t('catalog_show_all', { total: filtered.length });
        }
        if (catalogCollapseBtn) {
            catalogCollapseBtn.classList.toggle('hidden', !isExpanded);
            catalogCollapseBtn.querySelector('span').textContent = t('catalog_collapse', { size: state.catalogPageSize });
        }

        catalogGrid.innerHTML = visible.map((place) => {
            const illKey = place.illustration_key || guessIllustrationKey(place.category + ' ' + place.name);
            const ill = getIllustration(illKey);
            const displayCat = translateCategory(place.category);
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
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold bg-white/90 ${catClass}">${escapeHtml(displayCat)}</span>
                                <span class="inline-flex items-center rounded-full bg-white/90 border border-gray-200 px-2.5 py-0.5 text-[11px] font-semibold text-gink shrink-0">${escapeHtml(t('field_age'))}: ${escapeHtml(place.age_range)}</span>
                            </div>
                        </div>
                        <div class="px-5 pt-4 pb-3">
                            <div class="flex items-start gap-3">
                                ${renderLogoBadge(place.logo_url, place.initials, illKey)}
                                <div class="min-w-0">
                                    <h3 class="font-display text-base font-bold text-gink leading-snug group-hover:text-gblue transition">${escapeHtml(place.name)}</h3>
                                    ${place.website ? `<a href="${escapeHtml(place.website)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs text-gblue hover:underline mt-0.5">${escapeHtml(place.logo_domain || t('link_site'))} ↗</a>` : ''}
                                </div>
                            </div>
                            <p class="mt-3 text-xs sm:text-sm text-gray-700 leading-relaxed">${escapeHtml(place.description)}</p>
                            <div class="mt-4 space-y-2 text-xs text-gray-700">
                                <div class="flex items-start gap-2">
                                    <span class="text-gred font-bold">📍</span>
                                    <div><span class="font-medium text-gmuted">${escapeHtml(t('field_address'))}:</span> ${escapeHtml(place.address)} <a href="${escapeHtml(place.map_url)}" target="_blank" rel="noopener noreferrer" class="ml-1 font-medium text-gblue hover:underline">${escapeHtml(t('link_map'))}</a></div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="text-gblue font-bold">🕒</span>
                                    <div><span class="font-medium text-gmuted">${escapeHtml(t('field_schedule'))}:</span> ${escapeHtml(place.schedule)}</div>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="text-ggreen font-bold">📞</span>
                                    <div><span class="font-medium text-gmuted">${escapeHtml(t('field_phone'))}:</span> ${phoneBlock}</div>
                                </div>
                            </div>
                            ${place.verification_note ? `<p class="mt-3 rounded-xl bg-amber-50/70 border border-amber-100 px-3 py-2 text-[11px] text-amber-900 leading-snug">${escapeHtml(place.verification_note)}</p>` : ''}
                        </div>
                    </div>
                    <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/60 flex items-center justify-between gap-2">
                        <button type="button" data-plan-with-place="${escapeHtml(place.name)}" data-place-cat="${escapeHtml(displayCat)}" class="plan-with-place-btn inline-flex items-center gap-1.5 text-xs font-semibold text-gblue hover:text-blue-800 transition">✨ ${escapeHtml(t('btn_plan_with_center'))}</button>
                        ${place.source_url ? `<a href="${escapeHtml(place.source_url)}" target="_blank" rel="noopener noreferrer" class="text-[11px] text-gmuted hover:underline">${escapeHtml(t('link_source'))}</a>` : ''}
                    </div>
                </article>
            `;
        }).join('');
    }

    function setMode(mode) {
        state.mode = mode;
        appShell.dataset.mode = mode;
        const isResults = mode === 'results';
        homeView.classList.toggle('hidden', isResults);
        resultsView.classList.toggle('hidden', !isResults);
        resultsSearchDock.classList.toggle('hidden', !isResults);
        topHeader.classList.toggle('border-gray-200', isResults);
        topHeader.classList.toggle('border-transparent', !isResults);
        if (isResults) {
            headerBrandTitle?.classList.remove('hidden');
            autoResize(resultsInput);
        } else {
            homeErrorBox.classList.add('hidden');
            autoResize(homeInput);
        }
    }

    function startLoading(query, steps) {
        stopAllAudio();
        state.lastQuery = query;
        homeInput.value = query;
        resultsInput.value = query;
        syncClearButtons();
        setMode('results');

        resultsErrorState.classList.add('hidden');
        resultsContent.classList.add('hidden');
        loadingState.classList.remove('hidden');

        const stepList = steps || t('loading_steps');
        let idx = 0;
        const paint = (i) => {
            loadingStepText.textContent = stepList[i] || stepList[0];
            document.querySelectorAll('.loader-pill').forEach((pill, pIdx) => {
                const dot = pill.querySelector('span:first-child');
                if (pIdx < i) {
                    pill.className = 'loader-pill flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50/70 px-3 py-2 text-xs font-medium text-emerald-700 transition';
                    if (dot) dot.className = 'h-2 w-2 rounded-full bg-emerald-500';
                } else if (pIdx === i) {
                    pill.className = 'loader-pill flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50/70 px-3 py-2 text-xs font-medium text-gblue transition';
                    if (dot) dot.className = 'h-2 w-2 rounded-full bg-gblue animate-pulse';
                } else {
                    pill.className = 'loader-pill flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-xs font-medium text-gmuted transition';
                    if (dot) dot.className = 'h-2 w-2 rounded-full bg-gray-300';
                }
            });
        };
        paint(0);
        clearInterval(state.loaderInterval);
        state.loaderInterval = setInterval(() => {
            idx = Math.min(idx + 1, stepList.length - 1);
            paint(idx);
        }, 2200);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function stopLoading() {
        clearInterval(state.loaderInterval);
        loadingState.classList.add('hidden');
    }

    function showResultsError(msg) {
        stopLoading();
        resultsContent.classList.add('hidden');
        resultsErrorMessage.textContent = msg;
        resultsErrorState.classList.remove('hidden');
    }

    function updateChecklistCounter(listEl, badgeEl) {
        const total = listEl.querySelectorAll('input[type="checkbox"]').length;
        const checked = listEl.querySelectorAll('input[type="checkbox"]:checked').length;
        badgeEl.textContent = `${checked} / ${total}`;
        badgeEl.className = total > 0 && checked === total
            ? 'no-print shrink-0 rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-800'
            : 'no-print shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[11px] font-semibold text-gmuted';
    }

    function renderRecord(record) {
        stopLoading();
        stopAllAudio();
        resultsErrorState.classList.add('hidden');
        state.currentRecord = record;
        state.lastQuery = record.user_query || '';

        homeInput.value = state.lastQuery;
        resultsInput.value = state.lastQuery;
        syncClearButtons();
        setMode('results');

        const plan = record.plan || {};
        if (record.child_age) {
            resultAgeBadge.textContent = `${t('age_prefix')} ${record.child_age}`;
            resultAgeBadge.classList.remove('hidden');
        } else {
            resultAgeBadge.classList.add('hidden');
        }

        resultSavedText.textContent = record.is_demo ? t('demo_badge') : t('saved_local');
        resultDateText.textContent = record.created_at_formatted || '';
        printQueryText.textContent = `${t('print_query_prefix')} «${record.user_query || ''}»`;

        const langCode = plan.detected_language || state.locale || 'en';
        const langMap = (I18N[state.locale] || I18N.en).lang_badge || {};
        resultLangBadge.textContent = langMap[langCode] || 'Language: English';
        resultLangBadge.classList.remove('hidden');

        geminiAudioWrap?.classList.add('hidden');
        resultSummary.textContent = plan.summary || '';

        const activities = Array.isArray(plan.recommended_activities) ? plan.recommended_activities : [];
        activitiesCountLabel.textContent = `${activities.length} ${t('options_count')}`;
        activitiesGrid.innerHTML = activities.map((act) => {
            const illKey = act.illustration_key || guessIllustrationKey((act.category || '') + ' ' + (act.title || ''));
            const ill = getIllustration(illKey);
            const displayCat = translateCategory(act.category);
            const catClass = getCategoryColors(act.category);
            const mapUrl = act.map_url || `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent((act.title || '') + ' Khujand')}`;
            const phoneHtml = act.phone_href
                ? `<a href="${escapeHtml(act.phone_href)}" class="font-semibold text-gblue hover:underline">${escapeHtml(act.phone)}</a>`
                : `<span class="text-gmuted italic">${escapeHtml(t('phone_tbd'))}</span>`;

            return `
                <article class="print-card flex flex-col justify-between rounded-2xl border border-gray-200 bg-white overflow-hidden">
                    <div>
                        <div class="relative h-24 bg-gradient-to-br ${ill.bg} px-4 pt-2.5 overflow-hidden border-b border-gray-100">
                            <div class="absolute inset-0 opacity-95">${ill.svg}</div>
                            <div class="relative z-10 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold bg-white/90 ${catClass}">${escapeHtml(displayCat)}</span>
                                <div class="flex items-center gap-1.5">
                                    ${act.is_verified_place ? `<span class="inline-flex items-center rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">✓ ${escapeHtml(t('verified_badge'))}</span>` : ''}
                                    <span class="inline-flex items-center rounded-full bg-white/90 border border-gray-200 px-2.5 py-0.5 text-[11px] font-semibold text-gink">${escapeHtml(act.estimated_budget_tjs || t('budget_tbd'))}</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start gap-3">
                                ${renderLogoBadge(act.logo_url, act.initials || (act.title || 'KH').slice(0, 2).toUpperCase(), illKey)}
                                <div class="min-w-0">
                                    <h3 class="font-display text-base font-bold text-gink leading-snug">${escapeHtml(act.title)}</h3>
                                    ${act.age_range ? `<span class="text-[11px] font-medium text-gmuted">${escapeHtml(t('age_prefix'))} ${escapeHtml(act.age_range)}</span>` : ''}
                                </div>
                            </div>
                            <p class="mt-3 text-sm text-gray-700 leading-relaxed">${escapeHtml(act.why_it_fits)}</p>
                            <div class="mt-4 pt-3 border-t border-gray-100 space-y-2 text-xs text-gray-700">
                                ${act.address ? `<div>📍 <span class="font-medium text-gmuted">${escapeHtml(t('field_address'))}:</span> ${escapeHtml(act.address)} <a href="${escapeHtml(mapUrl)}" target="_blank" rel="noopener noreferrer" class="no-print ml-1 font-medium text-gblue hover:underline">${escapeHtml(t('link_map'))}</a></div>` : ''}
                                <div>🕒 <span class="font-medium text-gmuted">${escapeHtml(t('field_schedule'))}:</span> ${escapeHtml(act.schedule_hint || t('schedule_tbd'))}</div>
                                <div>📞 <span class="font-medium text-gmuted">${escapeHtml(t('field_phone'))}:</span> ${phoneHtml}</div>
                            </div>
                            ${act.verification_note ? `<p class="mt-3 rounded-xl bg-gray-50 border border-gray-100 px-3 py-2 text-[11px] text-gmuted leading-snug">${escapeHtml(act.verification_note)}</p>` : ''}
                        </div>
                    </div>
                    ${act.website ? `<div class="no-print px-5 py-2.5 border-t border-gray-100 bg-gray-50/50 text-right"><a href="${escapeHtml(act.website)}" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-gblue hover:underline">${escapeHtml(t('link_site'))} ↗</a></div>` : ''}
                </article>
            `;
        }).join('');

        weeklyPlanContainer.innerHTML = (Array.isArray(plan.weekly_plan) ? plan.weekly_plan : []).map((slot) => {
            const isRest = /отдых|выходн|свободн|истироҳат|rest|free/i.test(slot.activity || '');
            return `
                <div class="p-4 sm:px-5 sm:py-4 flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-4 ${isRest ? 'bg-emerald-50/30' : 'bg-white'}">
                    <div class="sm:w-36 shrink-0">
                        <span class="font-display text-sm font-bold text-gink">${escapeHtml(slot.day)}</span>
                        <div class="text-xs font-medium text-gblue mt-0.5">${escapeHtml(slot.time_slot)}</div>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-gink">${escapeHtml(slot.activity)}</div>
                        ${slot.rest_note ? `<div class="mt-1 text-xs text-emerald-700">✓ ${escapeHtml(slot.rest_note)}</div>` : ''}
                    </div>
                </div>
            `;
        }).join('');

        safetyList.innerHTML = (Array.isArray(plan.safety_questions) ? plan.safety_questions : []).map((q, i) => `
            <li><label class="check-item flex items-start gap-3 rounded-xl border border-gray-100 bg-gray-50/60 hover:bg-blue-50/40 px-3.5 py-2.5 cursor-pointer transition">
                <input type="checkbox" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-gblue shrink-0">
                <span class="text-sm text-gink leading-snug"><strong class="text-gmuted mr-1">${i + 1}.</strong>${escapeHtml(q)}</span>
            </label></li>
        `).join('');
        updateChecklistCounter(safetyList, safetyProgress);

        prepList.innerHTML = (Array.isArray(plan.preparation_checklist) ? plan.preparation_checklist : []).map((item, i) => `
            <li><label class="check-item flex items-start gap-3 rounded-xl border border-gray-100 bg-gray-50/60 hover:bg-amber-50/40 px-3.5 py-2.5 cursor-pointer transition">
                <input type="checkbox" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-emerald-600 shrink-0">
                <span class="text-sm text-gink leading-snug"><strong class="text-gmuted mr-1">${i + 1}.</strong>${escapeHtml(item)}</span>
            </label></li>
        `).join('');
        updateChecklistCounter(prepList, prepProgress);

        resultsContent.classList.remove('hidden', 'animate-result-in');
        void resultsContent.offsetWidth;
        resultsContent.classList.add('animate-result-in');
    }

    function addPlanToHistory(userQuery, normalized) {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        const record = {
            id: `local-${Date.now()}`,
            is_demo: false,
            user_query: userQuery,
            child_age: normalized.child_age,
            created_at_formatted: `${pad(now.getDate())}.${pad(now.getMonth() + 1)}.${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}`,
            plan: normalized.plan,
        };
        state.userHistory = [record, ...state.userHistory.slice(0, 29)];
        saveUserHistory();
        renderHistoryList();
        renderHomeRecentPills();
        return record;
    }

    async function runSearch(rawQuery) {
        const query = (rawQuery || '').trim();
        if (query.length < 5) {
            const msg = t('err_query_short');
            if (state.mode === 'home') {
                homeErrorBox.textContent = msg;
                homeErrorBox.classList.remove('hidden');
            } else {
                showResultsError(msg);
            }
            return;
        }

        // If no API key yet, check if query matches a Demo Plan or show friendly prompt
        if (!window.GeminiClient.getApiKey()) {
            const matchingDemo = state.sampleHistory.find((d) => d.user_query.toLowerCase() === query.toLowerCase());
            if (matchingDemo) {
                renderRecord(matchingDemo);
                showToast(t('toast_demo_loaded'));
                return;
            }
            setMode('results');
            showResultsError(t('err_no_key'));
            return;
        }

        homeErrorBox.classList.add('hidden');
        startLoading(query, t('loading_steps'));

        try {
            const normalized = await window.GeminiClient.generatePlan(query, state.locale, state.places, {
                noKey: t('err_no_key'),
            });
            const record = addPlanToHistory(query, normalized);
            renderRecord(record);
        } catch (err) {
            showResultsError(err.message || t('error_heading'));
        }
    }

    // Voice Recording (MediaRecorder -> base64 -> GeminiClient.analyzeVoiceQuery)
    function blobToBase64(blob) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onloadend = () => {
                const res = String(reader.result || '');
                resolve(res.includes(',') ? res.split(',')[1] : res);
            };
            reader.onerror = reject;
            reader.readAsDataURL(blob);
        });
    }

    function releaseMic() {
        if (state.mediaStream) {
            state.mediaStream.getTracks().forEach((tr) => tr.stop());
            state.mediaStream = null;
        }
        clearInterval(state.recordingTimerInterval);
    }

    async function startVoiceRecording() {
        stopAllAudio();
        if (!window.GeminiClient.getApiKey()) {
            openApiKeyModal();
            showToast(t('err_no_key'));
            return;
        }
        if (!navigator.mediaDevices?.getUserMedia || typeof MediaRecorder === 'undefined') {
            showToast(t('toast_mic_unsupported'));
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            state.mediaStream = stream;
            state.audioChunks = [];
            state.shouldSendRecording = false;
            state.recordingSeconds = 0;

            const mimeCandidates = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/ogg'];
            const chosenMime = mimeCandidates.find((m) => MediaRecorder.isTypeSupported?.(m)) || '';
            const recorder = new MediaRecorder(stream, chosenMime ? { mimeType: chosenMime } : {});
            state.recordingMimeType = recorder.mimeType || chosenMime || 'audio/webm';
            state.mediaRecorder = recorder;

            recorder.ondataavailable = (e) => { if (e.data?.size > 0) state.audioChunks.push(e.data); };
            recorder.onstop = async () => {
                const shouldSend = state.shouldSendRecording;
                const mime = state.recordingMimeType;
                const chunks = state.audioChunks.slice();
                state.mediaRecorder = null;
                state.audioChunks = [];
                releaseMic();
                voiceRecorderModal.classList.add('hidden');
                voiceRecorderModal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');

                if (!shouldSend) return;
                const blob = new Blob(chunks, { type: mime });
                if (blob.size < 400) {
                    showToast(t('toast_voice_short'));
                    return;
                }

                startLoading('...', t('voice_loading_steps'));
                try {
                    const b64 = await blobToBase64(blob);
                    const normalized = await window.GeminiClient.analyzeVoiceQuery(b64, mime, state.locale, state.places);
                    const record = addPlanToHistory(normalized.transcribed_query, normalized);
                    renderRecord(record);
                    showToast(t('toast_voice_recognized'));
                    if (autoSpeakToggle?.checked) speakCurrentPlan();
                } catch (err) {
                    showResultsError(err.message || t('error_heading'));
                }
            };

            recorder.start(250);
            voiceTimerEl.textContent = '00:00';
            voiceRecorderModal.classList.remove('hidden');
            voiceRecorderModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');

            clearInterval(state.recordingTimerInterval);
            state.recordingTimerInterval = setInterval(() => {
                state.recordingSeconds += 1;
                const m = String(Math.floor(state.recordingSeconds / 60)).padStart(2, '0');
                const s = String(state.recordingSeconds % 60).padStart(2, '0');
                voiceTimerEl.textContent = `${m}:${s}`;
                if (state.recordingSeconds >= 45) stopVoiceRecording(true);
            }, 1000);
        } catch {
            releaseMic();
            showToast(t('toast_mic_denied'));
        }
    }

    function stopVoiceRecording(shouldSend) {
        state.shouldSendRecording = shouldSend;
        if (state.mediaRecorder && state.mediaRecorder.state !== 'inactive') {
            state.mediaRecorder.stop();
        } else {
            releaseMic();
            voiceRecorderModal.classList.add('hidden');
            voiceRecorderModal.classList.remove('flex');
        }
    }

    // Gemini TTS + Safe SpeechSynthesis Fallback
    function stopAllAudio() {
        if (geminiAudioPlayer) {
            geminiAudioPlayer.pause();
            geminiAudioPlayer.currentTime = 0;
        }
        if ('speechSynthesis' in window) window.speechSynthesis.cancel();
        geminiStopAudioBtn?.classList.add('hidden');
        state.isSpeakingLoading = false;
        if (geminiSpeakBtn) geminiSpeakBtn.disabled = false;
        if (geminiSpeakLabel) geminiSpeakLabel.textContent = t('btn_speak_gemini');
    }

    function fallbackBrowserSpeak(text, langCode) {
        if (!('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(text);
        const map = { en: 'en-US', ru: 'ru-RU', tg: 'tg-TJ' };
        u.lang = map[langCode] || map[state.locale] || 'en-US';
        u.onstart = () => geminiStopAudioBtn?.classList.remove('hidden');
        u.onend = () => geminiStopAudioBtn?.classList.add('hidden');
        showToast(t('toast_tts_fallback'));
        window.speechSynthesis.speak(u);
    }

    async function speakCurrentPlan() {
        if (!state.currentRecord || state.isSpeakingLoading) return;
        const plan = state.currentRecord.plan || {};
        const text = (plan.voice_summary || plan.summary || '').trim();
        const langCode = plan.detected_language || state.locale;
        const voice = geminiVoiceSelect?.value || 'Aoede';
        if (!text) return;

        stopAllAudio();
        const cacheKey = `${state.currentRecord.id}:${voice}`;
        if (state.audioCache.has(cacheKey)) {
            playAudioBlob(state.audioCache.get(cacheKey), voice);
            return;
        }

        if (!window.GeminiClient.getApiKey()) {
            fallbackBrowserSpeak(text, langCode);
            return;
        }

        state.isSpeakingLoading = true;
        geminiSpeakBtn.disabled = true;
        geminiSpeakLabel.textContent = t('btn_speak_loading');

        try {
            const res = await window.GeminiClient.synthesizeSpeech(text, voice);
            state.isSpeakingLoading = false;
            geminiSpeakBtn.disabled = false;
            geminiSpeakLabel.textContent = t('btn_speak_gemini');
            state.audioCache.set(cacheKey, res.blobUrl);
            playAudioBlob(res.blobUrl, res.voice);
        } catch {
            state.isSpeakingLoading = false;
            geminiSpeakBtn.disabled = false;
            geminiSpeakLabel.textContent = t('btn_speak_gemini');
            fallbackBrowserSpeak(text, langCode);
        }
    }

    function playAudioBlob(blobUrl, voice) {
        geminiAudioMeta.textContent = `${t('gemini_audio_badge')} (${voice})`;
        geminiAudioPlayer.src = blobUrl;
        geminiAudioWrap.classList.remove('hidden');
        geminiStopAudioBtn.classList.remove('hidden');
        geminiAudioPlayer.play()?.catch(() => {
            geminiStopAudioBtn.classList.add('hidden');
            showToast(t('toast_tts_autoplay'));
        });
    }

    // History Drawer & Recent Pills
    function renderHistoryList() {
        const all = getAllHistory();
        historyCountBadge.textContent = String(all.length);
        const filter = (historyFilterInput?.value || '').trim().toLowerCase();
        const filtered = all.filter((item) => !filter || (item.user_query || '').toLowerCase().includes(filter));

        if (!filtered.length) {
            historyList.innerHTML = `<div class="rounded-2xl border border-dashed border-gray-200 p-8 text-center"><p class="text-sm font-medium text-gink">${escapeHtml(t('history_empty_title'))}</p><p class="mt-1 text-xs text-gmuted">${escapeHtml(t('history_empty_sub'))}</p></div>`;
            return;
        }

        historyList.innerHTML = filtered.map((item) => `
            <button type="button" data-history-id="${escapeHtml(item.id)}" class="history-item-btn w-full text-left rounded-2xl border p-4 transition ${state.currentRecord?.id === item.id ? 'border-gblue bg-blue-50/50' : 'border-gray-200 bg-white hover:border-blue-300'}">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <div class="flex items-center gap-1.5">
                        ${item.is_demo ? `<span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">DEMO</span>` : ''}
                        ${item.child_age ? `<span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-gblue">${escapeHtml(item.child_age)}</span>` : ''}
                    </div>
                    <span class="text-[11px] text-gmuted">${escapeHtml(item.created_at_formatted || '')}</span>
                </div>
                <p class="text-sm font-semibold text-gink leading-snug line-clamp-2">${escapeHtml(item.user_query)}</p>
            </button>
        `).join('');
    }

    function renderHomeRecentPills() {
        const container = document.getElementById('home-recent-pills');
        if (!container) return;
        container.innerHTML = getAllHistory().slice(0, 3).map((item) => {
            const label = item.user_query.length > 42 ? item.user_query.slice(0, 42) + '…' : item.user_query;
            return `<button type="button" data-open-history-id="${escapeHtml(item.id)}" class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs text-gink hover:border-blue-300 hover:bg-blue-50/60 transition max-w-[260px] truncate">${item.is_demo ? '★ ' : ''}${escapeHtml(label)}</button>`;
        }).join('');
    }

    function openHistoryById(id) {
        const found = getAllHistory().find((x) => String(x.id) === String(id));
        if (!found) return;
        historyDrawer.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        renderRecord(found);
    }

    // Copy for Family
    async function copyPlan() {
        if (!state.currentRecord) return;
        const plan = state.currentRecord.plan || {};
        const lines = [
            `🧭 ${t('footer_brand').toUpperCase()}`,
            `${state.currentRecord.user_query}`,
            '',
            plan.summary || '',
            '',
            ...(plan.recommended_activities || []).map((a, i) => `${i + 1}. ${a.title} — ${a.address || ''}${a.phone ? ' | ' + a.phone : ''}`),
            '',
            ...(plan.weekly_plan || []).map((w) => `• ${w.day} (${w.time_slot}): ${w.activity}`),
            '',
            ...(plan.safety_questions || []).map((q, i) => `Q${i + 1}: ${q}`),
            '',
            ...(plan.preparation_checklist || []).map((c, i) => `✓ ${i + 1}. ${c}`),
        ];
        try {
            await navigator.clipboard.writeText(lines.join('\n'));
            const lbl = document.getElementById('copy-plan-label');
            lbl.textContent = t('btn_copied');
            showToast(t('toast_copied'));
            setTimeout(() => { lbl.textContent = t('btn_copy_plan'); }, 2200);
        } catch {}
    }

    // Modal helpers
    function openApiKeyModal() {
        apiKeyInput.value = window.GeminiClient.getApiKey();
        modelSelect.value = window.GeminiClient.getModel();
        apiKeyModal.classList.remove('hidden');
        apiKeyModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeApiKeyModal() {
        apiKeyModal.classList.add('hidden');
        apiKeyModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    // Wire events
    document.getElementById('home-search-form').addEventListener('submit', (e) => { e.preventDefault(); runSearch(homeInput.value); });
    document.getElementById('results-search-form').addEventListener('submit', (e) => { e.preventDefault(); runSearch(resultsInput.value); });

    [homeInput, resultsInput].forEach((inp) => {
        inp.addEventListener('input', () => { autoResize(inp); syncClearButtons(); });
        inp.addEventListener('keydown', (e) => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); runSearch(inp.value); } });
    });

    homeClearBtn.addEventListener('click', () => { homeInput.value = ''; syncClearButtons(); homeInput.focus(); });
    resultsClearBtn.addEventListener('click', () => { resultsInput.value = ''; syncClearButtons(); resultsInput.focus(); });

    document.getElementById('example-chips-grid').addEventListener('click', (e) => {
        const btn = e.target.closest('.example-chip');
        if (!btn) return;
        runSearch(btn.dataset.exampleQuery || '');
    });

    document.querySelectorAll('[data-switch-lang]').forEach((btn) => btn.addEventListener('click', () => applyLocale(btn.dataset.switchLang)));
    document.getElementById('brand-home-btn').addEventListener('click', () => { setMode('home'); window.scrollTo({ top: 0, behavior: 'smooth' }); });
    document.getElementById('nav-search-btn').addEventListener('click', () => { setMode('home'); window.scrollTo({ top: 0, behavior: 'smooth' }); });

    const scrollCatalog = () => {
        if (state.mode !== 'home') setMode('home');
        setTimeout(() => catalogSection?.scrollIntoView({ behavior: 'smooth', block: 'start' }), 40);
    };
    document.getElementById('nav-catalog-btn').addEventListener('click', scrollCatalog);
    document.querySelectorAll('[data-scroll-catalog]').forEach((b) => b.addEventListener('click', scrollCatalog));

    document.getElementById('nav-about-btn').addEventListener('click', () => { aboutModal.classList.remove('hidden'); aboutModal.classList.add('flex'); });
    document.querySelectorAll('[data-open-about]').forEach((b) => b.addEventListener('click', () => { aboutModal.classList.remove('hidden'); aboutModal.classList.add('flex'); }));
    document.querySelectorAll('[data-close-about]').forEach((b) => b.addEventListener('click', () => { aboutModal.classList.add('hidden'); aboutModal.classList.remove('flex'); }));

    document.getElementById('nav-history-btn').addEventListener('click', () => { renderHistoryList(); historyDrawer.classList.remove('hidden'); });
    document.querySelectorAll('[data-open-history]').forEach((b) => b.addEventListener('click', () => { renderHistoryList(); historyDrawer.classList.remove('hidden'); }));
    document.querySelectorAll('[data-close-history]').forEach((b) => b.addEventListener('click', () => historyDrawer.classList.add('hidden')));

    document.getElementById('nav-apikey-btn').addEventListener('click', openApiKeyModal);
    document.querySelectorAll('[data-open-apikey]').forEach((b) => b.addEventListener('click', openApiKeyModal));
    document.querySelectorAll('[data-close-apikey]').forEach((b) => b.addEventListener('click', closeApiKeyModal));

    document.getElementById('apikey-form').addEventListener('submit', (e) => {
        e.preventDefault();
        window.GeminiClient.setApiKey(apiKeyInput.value);
        window.GeminiClient.setModel(modelSelect.value);
        syncApiKeyIndicator();
        closeApiKeyModal();
        showToast(t('toast_key_saved'));
    });

    document.getElementById('apikey-clear-btn').addEventListener('click', () => {
        window.GeminiClient.setApiKey('');
        apiKeyInput.value = '';
        syncApiKeyIndicator();
        showToast(t('toast_key_cleared'));
    });

    document.getElementById('open-demo-plan-btn').addEventListener('click', () => {
        const demo = state.sampleHistory.find((d) => d.plan?.detected_language === state.locale) || state.sampleHistory[0];
        if (demo) {
            renderRecord(demo);
            showToast(t('toast_demo_loaded'));
        }
    });

    document.getElementById('retry-search-btn').addEventListener('click', () => runSearch(resultsInput.value || state.lastQuery));
    document.getElementById('copy-plan-btn').addEventListener('click', copyPlan);
    document.getElementById('print-plan-btn').addEventListener('click', () => window.print());

    document.querySelectorAll('[data-start-voice]').forEach((b) => b.addEventListener('click', startVoiceRecording));
    document.getElementById('voice-stop-send-btn').addEventListener('click', () => stopVoiceRecording(true));
    document.getElementById('voice-cancel-btn').addEventListener('click', () => stopVoiceRecording(false));

    geminiSpeakBtn.addEventListener('click', speakCurrentPlan);
    geminiStopAudioBtn.addEventListener('click', stopAllAudio);
    geminiVoiceSelect.addEventListener('change', () => window.GeminiClient.setVoice(geminiVoiceSelect.value));
    geminiAudioPlayer.addEventListener('ended', () => geminiStopAudioBtn.classList.add('hidden'));

    if (autoSpeakToggle) {
        const saved = localStorage.getItem(STORAGE_KEY_AUTOSPEAK);
        if (saved !== null) autoSpeakToggle.checked = saved === '1';
        autoSpeakToggle.addEventListener('change', () => localStorage.setItem(STORAGE_KEY_AUTOSPEAK, autoSpeakToggle.checked ? '1' : '0'));
    }

    catalogPills.addEventListener('click', (e) => {
        const btn = e.target.closest('.catalog-cat-btn');
        if (!btn) return;
        state.activeCatalogCategory = btn.dataset.catalogCat || 'all';
        state.catalogVisibleLimit = state.catalogPageSize;
        renderCatalogPills();
        renderCatalog();
    });

    catalogSearchInput.addEventListener('input', () => { state.catalogVisibleLimit = state.catalogPageSize; renderCatalog(); });
    catalogAgeFilter.addEventListener('change', () => { state.activeCatalogAge = catalogAgeFilter.value; state.catalogVisibleLimit = state.catalogPageSize; renderCatalog(); });
    catalogLoadMoreBtn.addEventListener('click', () => { state.catalogVisibleLimit += state.catalogPageSize; renderCatalog(); });
    catalogShowAllBtn.addEventListener('click', () => { state.catalogVisibleLimit = state.places.length; renderCatalog(); });
    catalogCollapseBtn.addEventListener('click', () => { state.catalogVisibleLimit = state.catalogPageSize; renderCatalog(); catalogSection.scrollIntoView({ behavior: 'smooth' }); });
    catalogQuickToggleBtn.addEventListener('click', () => {
        state.catalogVisibleLimit = state.catalogVisibleLimit < state.places.length ? state.places.length : state.catalogPageSize;
        renderCatalog();
    });
    document.getElementById('catalog-reset-btn').addEventListener('click', () => {
        state.activeCatalogCategory = 'all';
        state.activeCatalogAge = 'all';
        state.catalogVisibleLimit = state.catalogPageSize;
        catalogSearchInput.value = '';
        catalogAgeFilter.value = 'all';
        renderCatalogPills();
        renderCatalog();
    });

    catalogGrid.addEventListener('click', (e) => {
        const btn = e.target.closest('.plan-with-place-btn');
        if (!btn) return;
        runSearch(t('plan_with_center_prompt', { name: btn.dataset.planWithPlace, category: btn.dataset.placeCat }));
    });

    historyFilterInput.addEventListener('input', renderHistoryList);
    historyList.addEventListener('click', (e) => { const btn = e.target.closest('.history-item-btn'); if (btn) openHistoryById(btn.dataset.historyId); });
    document.getElementById('home-recent-pills').addEventListener('click', (e) => { const btn = e.target.closest('[data-open-history-id]'); if (btn) openHistoryById(btn.dataset.openHistoryId); });
    document.getElementById('clear-history-btn').addEventListener('click', () => {
        state.userHistory = [];
        saveUserHistory();
        renderHistoryList();
        renderHomeRecentPills();
        showToast(t('toast_history_cleared'));
    });

    safetyList.addEventListener('change', () => updateChecklistCounter(safetyList, safetyProgress));
    prepList.addEventListener('change', () => updateChecklistCounter(prepList, prepProgress));

    // Bootstrap static datasets (works both over HTTP/GitHub Pages via JSON fetch and directly via file:// via bundled_data.js)
    async function init() {
        state.locale = getSavedLocale();
        state.userHistory = loadUserHistory();
        geminiVoiceSelect.value = window.GeminiClient.getVoice();
        syncApiKeyIndicator();

        // Pre-populate from bundled_data.js so opening index.html directly via file:// always loads all 90 places & demo plans
        if (Array.isArray(window.KHUJAND_PLACES_DATA) && window.KHUJAND_PLACES_DATA.length > 0) {
            state.places = window.KHUJAND_PLACES_DATA;
        }
        if (Array.isArray(window.KHUJAND_SAMPLE_HISTORY) && window.KHUJAND_SAMPLE_HISTORY.length > 0) {
            state.sampleHistory = window.KHUJAND_SAMPLE_HISTORY;
        }

        // Over HTTP/HTTPS (GitHub Pages / local server), refresh from the standalone JSON files
        if (window.location.protocol !== 'file:') {
            try {
                const [placesRes, sampleRes] = await Promise.all([
                    fetch('./data/khujand_places.json'),
                    fetch('./data/sample_history.json'),
                ]);
                if (placesRes.ok) {
                    const placesJson = await placesRes.json();
                    if (Array.isArray(placesJson) && placesJson.length > 0) state.places = placesJson;
                }
                if (sampleRes.ok) {
                    const sampleJson = await sampleRes.json();
                    if (Array.isArray(sampleJson) && sampleJson.length > 0) state.sampleHistory = sampleJson;
                }
            } catch (err) {
                console.warn('Using bundled dataset fallback:', err);
            }
        }

        applyLocale(state.locale);
    }

    init();
})();
