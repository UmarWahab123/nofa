<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class PersistLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $locale = $request->cookie('locale') ?? "en";
        $url_locale = $request->segment(1);

        if (in_array($url_locale, config('app.locales'))) {
            $locale = $url_locale;
        }

        App::setLocale($locale);
        URL::defaults(['locale' => $locale]);
        cookie()->queue('locale', $locale, 60 * 24 * 30);

        return $next($request);
    }
}
