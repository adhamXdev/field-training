<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class ClearwavePanelLanguage
{
    public function handle(Request $clearwaveRequest, Closure $next): Response
    {
        $panelLanguage = $clearwaveRequest->session()
            ->get('clearwave_panel_language', 'en');

        if (! in_array($panelLanguage, ['ar', 'en'], true)) {
            $panelLanguage = 'en';
        }

        App::setLocale($panelLanguage);

        return $next($clearwaveRequest);
    }
}
