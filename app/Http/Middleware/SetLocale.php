<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['es', 'en'];
    public const DEFAULT    = 'es';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale', self::DEFAULT);

        if (!in_array($locale, self::SUPPORTED)) {
            $locale = self::DEFAULT;
        }

        App::setLocale($locale);

        $response = $next($request);

        // Persistir preferencia 30 días para que la ruta raíz la respete
        $response->cookie('locale_pref', $locale, 60 * 24 * 30);

        return $response;
    }
}
