<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED_LOCALES = ['en', 'ru', 'tg'];
    public const DEFAULT_LOCALE = 'en';
    public const COOKIE_NAME = 'khujand_lang';

    public function handle(Request $request, Closure $next): Response
    {
        $explicitQueryLang = $request->query('lang');
        $explicitBodyLang = $request->input('lang');
        $explicitHeaderLang = $request->header('X-App-Locale');

        $locale = self::DEFAULT_LOCALE;
        $shouldPersist = false;

        if (is_string($explicitQueryLang) && in_array(strtolower($explicitQueryLang), self::SUPPORTED_LOCALES, true)) {
            $locale = strtolower($explicitQueryLang);
            $shouldPersist = true;
        } elseif (is_string($explicitBodyLang) && in_array(strtolower($explicitBodyLang), self::SUPPORTED_LOCALES, true)) {
            $locale = strtolower($explicitBodyLang);
        } elseif (is_string($explicitHeaderLang) && in_array(strtolower($explicitHeaderLang), self::SUPPORTED_LOCALES, true)) {
            $locale = strtolower($explicitHeaderLang);
        } elseif ($request->hasSession() && in_array($request->session()->get('app_locale'), self::SUPPORTED_LOCALES, true)) {
            $locale = (string) $request->session()->get('app_locale');
        } elseif (in_array($request->cookie(self::COOKIE_NAME), self::SUPPORTED_LOCALES, true)) {
            $locale = (string) $request->cookie(self::COOKIE_NAME);
        }

        app()->setLocale($locale);

        if ($shouldPersist && $request->hasSession()) {
            $request->session()->put('app_locale', $locale);
        }

        $response = $next($request);

        if ($shouldPersist) {
            $response->headers->setCookie(
                cookie(self::COOKIE_NAME, $locale, 60 * 24 * 365, '/', null, false, false)
            );
        }

        return $response;
    }
}
