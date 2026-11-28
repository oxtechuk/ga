<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switchLang(Request $request, $lang)
    {
        $lang = strtolower(rtrim(trim($lang), '/'));
        if (!in_array($lang, ['en', 'ar'])) {
            $lang = 'ar';
        }

        // Set session
        Session::put('applocale', $lang);
        Session::put('locale', $lang);
        App::setLocale($lang);

        // Determine destination avoiding infinite redirect loop
        $previousUrl = url()->previous();
        $currentUrl = $request->fullUrl();

        if (empty($previousUrl) || $previousUrl === $currentUrl || str_contains($previousUrl, '/lang/')) {
            $targetUrl = route('store.home');
        } else {
            $targetUrl = $previousUrl;
        }

        // Set 1-year cookie for maximum persistence across sessions / hosting environments
        $cookie = cookie('applocale', $lang, 60 * 24 * 365, '/', null, null, false);
        $cookie2 = cookie('locale', $lang, 60 * 24 * 365, '/', null, null, false);

        return redirect($targetUrl)
            ->withCookie($cookie)
            ->withCookie($cookie2);
    }
}

