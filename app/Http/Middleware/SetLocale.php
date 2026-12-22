<?php

namespace App\Http\Middleware;

use App\Support\LocalizedUrl;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $language = $request->route('language');

        if (! is_string($language) || ! in_array($language, LocalizedUrl::languages(), true)) {
            $language = $request->hasSession()
                ? $request->session()->get('locale', config('app.locale'))
                : config('app.locale');
        }

        if (! in_array($language, LocalizedUrl::languages(), true)) {
            $language = config('app.fallback_locale', 'en');
        }

        App::setLocale($language);
        URL::defaults(['language' => $language]);

        if (is_string($request->route('language')) && $request->hasSession()) {
            $request->session()->put('locale', $language);
        }

        // The language is part of the address, not a controller argument.
        $request->route()?->forgetParameter('language');

        return $next($request);
    }
}
