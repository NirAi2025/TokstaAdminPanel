<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AutoTranslateMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Get the target language from the session
        $targetLocale = session('locale', config('app.locale'));
        // Log::add('Default locale: ' . config('app.locale'), 'Target locale: ' . $targetLocale); // <--- ADD THIS

        // 2. If the target language is the default app language, do nothing.
        if ($targetLocale === config('app.locale')) {
            return $next($request);
        }

        // 3. Let the request go through and get the original response
        $response = $next($request);

        // Handle JSON responses
        if ($response instanceof \Illuminate\Http\JsonResponse) {
            return $this->translateJson($request, $response, $targetLocale);
        }

        // 4. Only translate successful HTML responses
        if (
            ! $response->isSuccessful() ||
            strpos($response->headers->get('Content-Type'), 'text/html') === false
        ) {
            return $response;
        }

        // 5. Get the original HTML content
        $originalContent = $response->getContent();
        if (empty($originalContent)) {
            return $response;
        }

        // 6. CACHING: Check if we have a cached version for this page and language
        // The cache key is a combination of the language and a hash of the URL
        // 6. CACHING REMOVED (User Request): Check if we have a cached version for this page and language
        // The cache key is a combination of the language and a hash of the URL
        /*
        $cacheKey = 'translation.'.$targetLocale.'.'.md5($request->fullUrl());

        if (Cache::has($cacheKey)) {
            $response->setContent(Cache::get($cacheKey));

            return $response;
        }
        */

        // 7. Translate content using helper
        $translatedText = translateContent($originalContent, $targetLocale);

        // 8. Cache successful translation (URL-based cache)
        if ($translatedText !== $originalContent) {
           // Cache::put($cacheKey, $translatedText, now()->addDay());
            $response->setContent($translatedText);
        }

        return $response;
    }

    private function translateJson(Request $request, $response, $targetLocale)
    {
        $data = $response->getData(true);

        // 1. Recursive walk for standard keys
        array_walk_recursive($data, function (&$value, $key) use ($targetLocale) {
            // Define keys that should be translated
            $translatableKeys = ['message', 'msg', 'error', 'note', 'description', 'title', 'content'];
            
            if (is_string($value) && in_array($key, $translatableKeys)) {
                $value = translateContent($value, $targetLocale);
            }
        });

        // 2. Explicit handling for Laravel Validation Errors
        // Structure is usually: ['errors' => ['field' => ['message1', ...]]]
        if (isset($data['errors']) && is_array($data['errors'])) {
            foreach ($data['errors'] as $field => $messages) {
                if (is_array($messages)) {
                    foreach ($messages as $idx => $msg) {
                        if (is_string($msg)) {
                            $data['errors'][$field][$idx] = translateContent($msg, $targetLocale);
                        }
                    }
                } elseif (is_string($messages)) {
                    $data['errors'][$field] = translateContent($messages, $targetLocale);
                }
            }
        }

        $response->setData($data);
        return $response;
    }
}
