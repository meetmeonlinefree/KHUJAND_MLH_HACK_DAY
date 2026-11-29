# Khujand Activities & Clubs Navigator

> **Khujand Hack Day ’26** · November 29, 2026 · American Space Khujand  
> **Track / Topic:** 02 — Smart City (Social & Family Services)  
> **Team:** Neuronit  
> **Special Category:** Best Use of the Google Gemini API

<p>
  <a href="https://docs.google.com/presentation/d/1Eo3xKMqAAM4g5sb7coFD-vh8NMtjfpwVk1ycUEf3KeE/edit?usp=sharing" target="_blank">
    <img src="https://img.shields.io/badge/Presentation-Google_Slides-FBBC04?style=for-the-badge&logo=googleslides&logoColor=202124" alt="Presentation 👉🏿 Google Slides" />
  </a>
  &nbsp;
  <a href="https://meetmeonlinefree.github.io/KHUJAND_MLH_HACK_DAY" target="_blank">
    <img src="https://img.shields.io/badge/Project_Demo-Live_GitHub_Pages-1A73E8?style=for-the-badge&logo=githubpages&logoColor=white" alt="Project Demo" />
  </a>
</p>

- **Presentation** 👉🏿 [Google Slides](https://docs.google.com/presentation/d/1Eo3xKMqAAM4g5sb7coFD-vh8NMtjfpwVk1ycUEf3KeE/edit?usp=sharing)
- **Project Demo** 👉🏿 [https://meetmeonlinefree.github.io/KHUJAND_MLH_HACK_DAY](https://meetmeonlinefree.github.io/KHUJAND_MLH_HACK_DAY)

A **PHP / Laravel + MySQL** web application powered by the **Google Gemini API** in a minimalist Google Search-inspired interface. In under 1 minute, it helps parents of children and teens aged 5–16 in Khujand (Tajikistan) discover real local clubs, sports sections, and learning centers, generate a balanced weekly schedule without overload, and prepare safely for the first class.

![Khujand Activities & Clubs Navigator — Home Search Screen](docs/screenshots/01-home-search.png)

---

## 1. About the Project

### The Problem
Parents in Khujand typically search for extracurricular activities through scattered messaging chats, temporary social media stories, and word of mouth. Enrolling by guesswork — without accounting for 1st/2nd school shifts, commute across the Syr Darya river, family budget in Somoni (TJS), and rest — often results in child burnout, scheduling conflicts, and unexpected costs.

### Our Solution
**Khujand Activities & Clubs Navigator** converts a parent's free-form text or voice request (in **English**, **Russian**, or **Tajik**) into an actionable family plan grounded in real Khujand institutions:
1. **3–4 Relevant Khujand Centers & Clubs** matched from our verified MySQL catalog (`khujand_places`) with addresses, Google Maps links, schedules, and clickable phone numbers.
2. **A Balanced Weekly Plan Without Overload** tailored around Khujand school shifts, homework, and mandatory rest days.
3. **5 Safety Questions Before Paying** covering coach qualifications, group size, trial classes, safety conditions, and hidden fees.
4. **First-Day Preparation Checklist** with 5 practical steps for the child and parents.

![About & Problem Modal](docs/screenshots/03-about-modal.png)

---

## 2. Key Features & Screenshots

### Google Search-Style UX & Instant AI Results
- Clean centered search hero with auto-expanding input, **4 one-click example chips**, and smooth transition to structured search results.
- Built-in **Copy Plan for Family** (formatted for Telegram/WhatsApp with verified addresses and phone numbers) and **Print / PDF** (`window.print()` with clean A4 print styles).

![Gemini AI Overview, Gemini Voice Player & Recommended Khujand Centers](docs/screenshots/04-gemini-results-overview.png)

### Balanced Weekly Schedule & Interactive Checklists
- Clear day-by-day schedule highlighting active sessions, homework buffers, and recovery/rest days.
- Interactive checkable **5 Safety Questions Before Paying** and **First-Day Preparation Checklist** with live progress counters.

![Balanced Weekly Plan Without Overload](docs/screenshots/05-weekly-plan.png)

![5 Safety Questions Before Paying & First-Day Preparation Checklist](docs/screenshots/06-safety-and-checklist.png)

### Verified Khujand Catalog (90 Places, 13 Categories) & MySQL History
- **90 real & grounded Khujand entries** stored in MySQL (`khujand_places`) across **13 categories**: Languages & Education, IT & Programming, Robotics & STEM, Exams & Olympiads (NCT / IELTS), Mental Math & Memory, Clubs & Personal Growth, Sports & Swimming, Sports & Athletics, Arts & Creativity, Music/Dance/Theater, Chess & Board Games, Nature/Outdoors/Eco, and Crafts/Sewing/Culinary.
- Each card features a bespoke **SVG direction illustration**, **center logo** (with automatic monogram fallback so images never break), age range, address + Google Maps link, schedule, clickable `tel:` phone number (or honest *"Check upon enrollment"* note), and a 1-click **"Build plan with Gemini AI"** button.
- Fast filtering by category, age bracket (`5–7`, `8–11`, `12–16`), live search, and lightweight pagination (**Show 12 more / Show all / Collapse**).
- Every successful text or voice query is saved in MySQL (`search_queries`) and can be reopened in 1 click from **History (MySQL)**.

![Khujand Centers, Clubs & Sports Catalog (90 options)](docs/screenshots/02-khujand-catalog.png)

### Trilingual Interface (`en`, `ru`, `tg`) & Gemini Voice I/O
- **English (`en`)** is the default primary language, with a 3-way switcher in the top bar (**English / Русский / Тоҷикӣ**) persisted across Laravel sessions, cookies, and `localStorage`.
- **Voice Input (`MediaRecorder` -> `POST /search-voice`)**: Speak naturally in Tajik, Russian, or English; Gemini transcribes and responds strictly in the spoken language.
- **Gemini Voice Output (`POST /speak`)**: Listen to the personalized summary read aloud by Gemini TTS (`Aoede`, `Puck`, `Kore` voices) via an HTML5 `<audio>` player, with an auto-speak toggle and graceful browser `window.speechSynthesis` fallback.

---

## 3. How We Use Google Gemini API (Best Use of the Google Gemini API)

All Gemini integrations are encapsulated in `App\Services\GeminiNavigatorService` (`app/Services/GeminiNavigatorService.php`) and configured via `.env` (`GEMINI_API_KEY`, `GEMINI_MODEL=gemini-2.5-flash`, `GEMINI_TTS_MODEL=gemini-2.5-flash-preview-tts`, `GEMINI_TTS_VOICE=Aoede`):

1. **Catalog-Grounded Structured JSON Generation (`generatePlan`)**
   - Calls `https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent` via Laravel's `Http` facade with `responseMimeType: "application/json"` and a strict `responseSchema`.
   - Injects all **90 verified Khujand places** (`khujand_places`) and **12 local category benchmarks** (`local_categories`) from MySQL into the system prompt so Gemini recommends real Khujand venues with exact `place_id` hydration rather than hallucinating addresses or phone numbers.
2. **Overload-Free Scheduling & Family Safety Checklists**
   - Uses Khujand school shift constraints (1st shift 08:00–13:00, 2nd shift 13:30–18:00) and city geography to produce realistic weekly plans, 5 tailored safety questions, and a 5-step preparation checklist.
3. **Multilingual Understanding & Automatic Language Matching (`en`, `ru`, `tg`)**
   - Synchronizes with the active UI locale (`en` default) while automatically respecting the user's written or spoken language (`English`, `Russian`, or `Tajik`) and returning `detected_language` + localized `voice_summary`.
4. **Multimodal Voice Recognition (`analyzeVoiceQuery` -> `POST /search-voice`)**
   - Streams browser-recorded audio (`MediaRecorder` Blob) directly to Gemini via `inlineData` (`mimeType` + base64 `data`). In a single multimodal call, Gemini transcribes speech (`transcribed_query`) across Tajik, Russian, and English and generates the complete structured plan.
5. **Gemini Native Audio / TTS (`synthesizeSpeech` -> `POST /speak`)**
   - Calls Gemini TTS with `responseModalities: ["AUDIO"]` and `speechConfig` (`prebuiltVoiceConfig`). Raw `audio/L16` PCM streams (24 kHz) are automatically wrapped with a standard 44-byte RIFF/WAVE header (`audio/wav`) on the backend for reliable cross-browser HTML5 `<audio>` playback.
   - Built-in automatic model fallback and friendly localized error handling ensure zero crashes during live demos.

> **Data Accuracy Disclaimer:**  
> All Khujand catalog contacts were collected from official websites and open public directories without fabricating phone numbers or street addresses. Parents are advised to confirm exact group timetables, fees, and spot availability directly with the center before enrollment.

---

## 4. Tech Stack, Architecture & Hackathon Compliance

### Tech Stack
- **Backend:** PHP 8.1+, Laravel 10 (`Http` facade, Eloquent ORM, `lang/{en,ru,tg}` localization)
- **Database:** MySQL 8 (Laragon local environment)
- **Frontend:** Blade templates, Tailwind CSS (CDN), Vanilla JavaScript, HTML5 `MediaRecorder` & `<audio>` (zero build-step overhead)
- **AI & Audio:** Google Gemini API (Structured JSON, Multimodal Audio Input, Gemini TTS)

### Project Structure & Routes
| Component | Path | Purpose |
|---|---|---|
| Web Routes | `routes/web.php` | `GET /`, `POST /search`, `POST /search-voice`, `POST /speak`, `GET /places`, `GET /history`, `GET /history/{searchQuery}`, `POST /locale`, `GET /locale/{lang}` |
| Controller | `app/Http/Controllers/NavigatorController.php` | Search, voice upload, Gemini TTS, catalog JSON, MySQL history, and locale switching |
| Gemini Service | `app/Services/GeminiNavigatorService.php` | Structured text planning, multimodal voice analysis, Gemini TTS + PCM-to-WAV packaging, and MySQL place hydration |
| Locale Middleware | `app/Http/Middleware/SetLocale.php` | Enforces `en` default and persists `en` / `ru` / `tg` via session, cookie, query, and AJAX headers |
| Models | `app/Models/SearchQuery.php`, `KhujandPlace.php`, `LocalCategory.php` | Saved search history, 90 Khujand places, and local category reference |
| Migrations | `database/migrations/2026_03_01_000001..000003_*.php` | `search_queries`, `local_categories`, and `khujand_places` schemas |
| Seeders | `database/seeders/LocalCategorySeeder.php`, `KhujandPlaceSeeder.php`, `KhujandAdditionalPlacesSeeder.php` | Seeds 12 local categories and 90 unique Khujand centers/sections |
| Translations | `lang/en/ui.php`, `lang/ru/ui.php`, `lang/tg/ui.php` | Complete English, Russian, and Tajik UI & error dictionaries |
| Views | `resources/views/layouts/app.blade.php`, `resources/views/navigator/index.blade.php`, `partials/*` | Google Search UI, illustrated catalog, About modal, and History drawer |
| Feature Tests | `tests/Feature/NavigatorTest.php` | 8 automated feature tests (80 assertions) covering locales, catalog, MySQL, search, voice upload, and WAV TTS |

### Khujand Hack Day ’26 Compliance
All project code, database schemas, seed data, and UI templates were built during **Khujand Hack Day ’26** (starting at **10:00 on November 29, 2026**). AI coding assistants (including **Google Antigravity** and **Google Gemini**), open-source libraries (Laravel, Tailwind CSS), and external APIs were used in full accordance with the hackathon rules.

---

## 5. Local Setup Guide (Laragon on Windows)

### Step 1. Start Laragon & Prepare MySQL
1. Open **Laragon** (PHP 8.1+, MySQL 8, Apache/Nginx) and click **Start All**.
2. Place the project in `C:\laragon\www\khujand-navigator`.
3. Create the MySQL database `khujand_navigator` (via Laragon `Database` -> HeidiSQL / phpMyAdmin or `CREATE DATABASE khujand_navigator;`).

### Step 2. Install Dependencies & Configure `.env`
Open Laragon Terminal (`Menu -> Terminal`):
```bash
cd C:\laragon\www\khujand-navigator
composer install
```

If `.env` does not exist yet:
```bash
copy .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL credentials and Google Gemini API key:
```env
APP_NAME="Khujand Activities & Clubs Navigator"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=khujand_navigator
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY=your_google_ai_studio_api_key
GEMINI_MODEL=gemini-2.5-flash
GEMINI_TTS_MODEL=gemini-2.5-flash-preview-tts
GEMINI_TTS_VOICE=Aoede
```

### Step 3. Run Migrations & Seeders
Create all tables and populate all **90 Khujand places** and **12 local categories**:
```bash
php artisan migrate --seed
```

### Step 4. Run Locally
- **Option 1 (Recommended — enables browser microphone immediately without SSL setup):**
  ```bash
  php artisan serve
  ```
  Open **[http://127.0.0.1:8000](http://127.0.0.1:8000)** in Chrome or Edge.
- **Option 2 (Laragon Virtual Host):**
  Open **[http://khujand-navigator.test](http://khujand-navigator.test)** *(for microphone access on `.test`, enable SSL in Laragon via `Menu -> Apache/Nginx -> SSL -> Enabled` and use `https://khujand-navigator.test`)*.

### Step 5. Run Feature Tests (Optional)
```bash
php artisan test --filter=NavigatorTest
```

---

*Built with care by **Team Neuronit** at **Khujand Hack Day ’26** for families in Khujand.*
