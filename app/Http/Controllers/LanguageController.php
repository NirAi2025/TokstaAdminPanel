<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function switch(Request $request, $locale)
    {
        // Define a list of available locales
        $availableLocales = ['en', 'es', 'fr', 'de']; // English, Spanish, French, German

        if (in_array($locale, $availableLocales)) {
            // Store the selected locale in the session
            session()->put('locale', $locale);
        }

        return redirect()->back();
    }
}