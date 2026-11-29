<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.meta_title'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        gblue: '#1A73E8',
                        gred: '#EA4335',
                        gyellow: '#FBBC04',
                        ggreen: '#34A853',
                        gink: '#202124',
                        gmuted: '#5F6368',
                        gborder: '#DFE1E5',
                    },
                },
            },
        };
    </script>

    <style>
        body {
            color: #202124;
            background-color: #ffffff;
            -webkit-font-smoothing: antialiased;
        }

        .google-search-box {
            border: 1px solid #dfe1e5;
            box-shadow: 0 1px 4px rgba(32, 33, 36, 0.08);
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .google-search-box:hover,
        .google-search-box:focus-within {
            border-color: rgba(26, 115, 232, 0.35);
            box-shadow: 0 2px 10px rgba(32, 33, 36, 0.16);
        }

        .google-chip {
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
        }

        .google-chip:hover {
            background-color: #f8f9fa;
            border-color: #d2e3fc;
            box-shadow: 0 1px 3px rgba(26, 115, 232, 0.14);
            transform: translateY(-1px);
        }

        /* Google-style animated top loading bar */
        .google-progress-track {
            position: relative;
            overflow: hidden;
            height: 4px;
            border-radius: 9999px;
            background: #e8f0fe;
        }

        .google-progress-bar {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 42%;
            border-radius: 9999px;
            background: linear-gradient(90deg, #4285F4 0%, #EA4335 33%, #FBBC05 66%, #34A853 100%);
            animation: googleSlide 1.5s ease-in-out infinite;
        }

        @keyframes googleSlide {
            0% { left: -45%; }
            50% { left: 45%; }
            100% { left: 105%; }
        }

        /* Fade-in animation for results */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-result-in {
            animation: fadeSlideUp 0.3s ease-out forwards;
        }

        /* Animated voice waveform bars during MediaRecorder capture */
        @keyframes voiceBarPulse {
            0%, 100% { transform: scaleY(0.35); }
            50% { transform: scaleY(1); }
        }

        .voice-bar {
            transform-origin: center;
            animation: voiceBarPulse 0.9s ease-in-out infinite;
        }

        /* Checklist strikethrough state */
        .check-item input:checked + span {
            color: #5f6368;
            text-decoration: line-through;
        }

        /* Clean print / PDF styles */
        .print-only {
            display: none;
        }

        @media print {
            @page {
                size: A4;
                margin: 14mm 14mm 16mm 14mm;
            }

            body {
                background: #ffffff !important;
                color: #111827 !important;
                font-size: 11pt !important;
            }

            .no-print {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            .print-card {
                box-shadow: none !important;
                border: 1px solid #d1d5db !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .print-section {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            #results-wrapper {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .check-item input:checked + span {
                text-decoration: none !important;
                color: #111827 !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-white text-gink">
    @yield('content')
    @stack('scripts')
</body>
</html>
