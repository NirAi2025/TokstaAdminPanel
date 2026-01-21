<?php

use App\Models\Notification;
use App\Models\Role;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

if (! function_exists('isSluggable')) {
    function isSluggable($value)
    {
        return Str::slug($value);
    }
}

if (! function_exists('pageLimit')) {
    function pageLimit($limit = null)
    {
        if (is_null($limit)) {
            $limitCount = 10;
        } else {
            $limitCount = $limit;
        }

        return $limitCount;
    }
}

if (! function_exists('sidebarOpen')) {
    function sidebarOpen($routes = [])
    {
        $currRoute = Route::currentRouteName();
        $open = false;
        foreach ($routes as $route) {
            if (str_contains($route, '*')) {
                if (str_contains($currRoute, substr($route, 0, strpos($route, '*')))) {
                    $open = true;
                    break;
                }
            } else {
                if ($currRoute === $route) {
                    $open = true;
                    break;
                }
            }
        }

        return $open ? 'show' : '';
    }
}

if (! function_exists('sidebarActive')) {
    function sidebarActive($routes = [])
    {
        $currRoute = Route::currentRouteName();
        $open = false;
        foreach ($routes as $route) {
            if (str_contains($route, '*')) {
                if (str_contains($currRoute, substr($route, 0, strpos($route, '*')))) {
                    $open = true;
                    break;
                }
            } else {
                if ($currRoute === $route) {
                    $open = true;
                    break;
                }
            }
        }

        return $open ? 'active' : '';
    }
}

if (! function_exists('get_content')) {
    function get_content($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        ob_start();
        curl_exec($ch);
        curl_close($ch);
        $string = ob_get_contents();
        ob_end_clean();

        return $string;
    }
}

if (! function_exists('isMobileDevice')) {
    function isMobileDevice()
    {
        return preg_match(
            "/(android|avantgo|blackberry|bolt|boost|cricket|docomo
                            |fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i",
            $_SERVER['HTTP_USER_AGENT']
        );
    }
}

if (! function_exists('getStatusName')) {
    function getStatusName($status)
    {
        $returnData = 'In Active';
        if ($status == 1) {
            $returnData = 'Active';
        } elseif ($status == 3) {
            $returnData = 'Deleted';
        } elseif ($status == 4) {
            $returnData = 'Drafted';
        }

        return $returnData;
    }
}

if (! function_exists('getDayNumber')) {
    function getDayNumber($dayName)
    {
        $days = ['sunday' => 1, 'monday' => 2, 'tuesday' => 3, 'wednesday' => 4, 'thursday' => 5, 'friday' => 6, 'saturday' => 7];
        $currentDay = $days[$dayName];

        return $currentDay;
    }
}

if (! function_exists('uuidtoid')) {
    function uuidtoid($uuid, $table)
    {
        $dbDetails = DB::table($table)
            ->select('id')
            ->where('uuid', $uuid)->first();

        if ($dbDetails) {
            return $dbDetails->id;
        } else {
            abort(404);
        }
    }
}
if (! function_exists('idtouuid')) {
    function idtouuid($id, $table)
    {
        $dbDetails = DB::table($table)
            ->select('uuid')
            ->where('id', $id)->first();

        if ($dbDetails) {
            return $dbDetails->uuid;
        } else {
            abort(404);
        }
    }
}

if (! function_exists('safe_b64encode')) {
    function safe_b64encode($string)
    {
        $pretoken = '';
        $posttoken = '';

        $codealphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $codealphabet .= 'abcdefghijklmnopqrstuvwxyz';
        $codealphabet .= '0123456789';
        $max = strlen($codealphabet); // edited

        for ($i = 0; $i < 3; $i++) {
            $pretoken .= $codealphabet[rand(0, $max - 1)];
        }

        for ($i = 0; $i < 3; $i++) {
            $posttoken .= $codealphabet[rand(0, $max - 1)];
        }

        $string = $pretoken.$string.$posttoken;
        $data = base64_encode($string);
        $data = str_replace(['+', '/', '='], ['-', '_', ''], $data);

        return $data;
    }
}

if (! function_exists('safe_b64decode')) {
    function safe_b64decode($string)
    {
        $data = str_replace(['-', '_'], ['+', '/'], $string);
        $mod4 = strlen($data) % 4;
        if ($mod4) {
            $data .= substr('====', $mod4);
        }

        $data = base64_decode($data);
        $data = substr($data, 3);
        $data = substr($data, 0, -3);

        return $data;
    }
}

if (! function_exists('human_date')) {
    function human_date($date)
    {
        $now = Carbon::now();
        $date = Carbon::parse($date);

        return $date->diffForHumans($now);
    }
}

if (! function_exists('getCurrency')) {
    function getCurrency()
    {
        return '€ ';
    }
}

if (! function_exists('generateOtp')) {
    function generateOtp($digit = 4)
    {
        $generator = '1357902468';
        $result = '';
        for ($i = 1; $i <= $digit; $i++) {
            $result .= substr($generator, (rand() % (strlen($generator))), 1);
        }

        return $result;
    }
}

if (! function_exists('getRoles')) {
    function getRoles()
    {
        $data = Role::where('is_active', 1)->whereNotIn('slug', ['super-admin'])->get();

        return $data;
    }
}

if (! function_exists('countUnReadNotificationSuperAdmin')) {
    function countUnReadNotificationSuperAdmin()
    {
        $allNotificationCount = Notification::where(['is_read' => 0, 'for' => 1])->count();
        if ($allNotificationCount) {
            return $allNotificationCount;
        } else {
            return 0;
        }
    }
}
if (! function_exists('listUnReadNotificationSuperAdmin')) {
    function listUnReadNotificationSuperAdmin()
    {
        $allNotification = Notification::where(['for' => 1, 'is_read' => 0])->latest()->get();
        if ($allNotification) {
            return $allNotification;
        } else {
            return [];
        }
    }
}

if (! function_exists('getCountries')) {
    function getCountries()
    {
        $getCountries = file_get_contents(public_path('assets/json/countries.json'));
        $allCountries = json_decode($getCountries, true);

        return $allCountries['countries'];
    }
}

if (! function_exists('getStates')) {
    function getStates($countryId = null)
    {
        $getStates = file_get_contents(public_path('assets/json/states.json'));
        $allStates = json_decode($getStates, true);
        $states = $allStates['states'];

        if ($countryId !== null) {
            $states = array_filter($states, fn ($state) => isset($state['country_id']) && $state['country_id'] == $countryId);
            // Re-index array if needed
            $states = array_values($states);
        }

        return $states;
    }
}

if (! function_exists('getCities')) {
    function getCities($stateId = null)
    {
        $getCities = file_get_contents(public_path('assets/json/cities.json'));
        $allCities = json_decode($getCities, true);
        $cities = $allCities['cities'];

        if ($stateId !== null) {
            $cities = array_filter($cities, fn ($city) => isset($city['state_id']) && $city['state_id'] == $stateId);
            // Re-index array if needed
            $cities = array_values($cities);
        }

        return $cities;
    }
}

if (! function_exists('getCountryById')) {
    function getCountryById($id)
    {
        $getCountries = file_get_contents(public_path('assets/json/countries.json'));
        $allCountries = json_decode($getCountries, true);
        $countries = $allCountries['countries'];
        $country = array_filter($countries, fn ($country) => isset($country['id']) && $country['id'] == $id);
        $country = array_values($country);

        return $country;
    }
}

if (! function_exists('getStateById')) {
    function getStateById($id)
    {
        $getStates = file_get_contents(public_path('assets/json/states.json'));
        $allStates = json_decode($getStates, true);
        $states = $allStates['states'];
        $state = array_filter($states, fn ($state) => isset($state['id']) && $state['id'] == $id);
        $state = array_values($state);

        return $state;
    }
}

if (! function_exists('getCityById')) {
    function getCityById($id)
    {
        $getCities = file_get_contents(public_path('assets/json/cities.json'));
        $allCities = json_decode($getCities, true);
        $cities = $allCities['cities'];
        $city = array_filter($cities, fn ($city) => isset($city['id']) && $city['id'] == $id);
        $city = array_values($city);

        return $city;
    }
}
if (! function_exists('calculateTotalAmount')) {
    function calculateTotalAmount($cart)
    {
        $totalVat = 0;
        $totalShipping = 0;
        $totalPlatformFee = 0;
        $totalAdditionCharges = 0;
        $totalShipping = $cart->shipping_cost;
        $totalAdditionCharges = $cart->addition_charges;
        foreach ($cart->cartDetails as $detail) {
            $totalVat += ($detail->price * $detail->quantity * $cart->vat) / 100; // Percentage
            $totalPlatformFee += ($detail->price * $detail->quantity * $cart->platform_fee) / 100; // Percentage
        }
        $grandTotal = $cart->cartDetails->sum(fn ($detail) => $detail->price * $detail->quantity);
        $grandTotal += $totalVat + $totalShipping + $totalPlatformFee + $totalAdditionCharges;

        return $grandTotal;
    }
}
if (! function_exists('calculateTotalAmountOrder')) {
    function calculateTotalAmountOrder($order)
    {
        $totalVat = 0;
        $totalShipping = 0;
        $totalPlatformFee = 0;
        $totalAdditionCharges = 0;
        $discountAmount = 0;
        $totalShipping = $order->shipping_cost ?? 0;
        $totalAdditionCharges = $order->addition_charges ?? 0;
        foreach ($order->orderDetails as $detail) {
            $totalVat += ($detail->price * $detail->quantity * $order->vat) / 100; // Percentage
            $totalPlatformFee += ($detail->price * $detail->quantity * $order->platform_fee) / 100; // Percentage
        }
        $grandTotal = $order->orderDetails->sum(fn ($detail) => $detail->price * $detail->quantity);

        // coupon discount deduction (apply only on product subtotal, not on VAT/shipping/etc.)
        $subtotal = $grandTotal; // product total before taxes/charges

        // Prefer a related coupon model if available, otherwise fall back to cart-stored coupon fields
        if (! empty($order->coupon)) {
            $coupon = $order->coupon;

            $meetsMinPurchase = empty($coupon->min_purchase_price) || $subtotal >= (float) $coupon->min_purchase_price;

            if ($meetsMinPurchase && ! empty($coupon->discount)) {
                if ($coupon->discount_type == 1) { // flat
                    $discountAmount = min((float) $coupon->discount, $subtotal);
                } else { // percentage
                    $discountAmount = ($subtotal * (float) $coupon->discount) / 100;
                    if (! empty($coupon->upto_price) && $discountAmount > (float) $coupon->upto_price) {
                        $discountAmount = (float) $coupon->upto_price;
                    }
                }
                $grandTotal -= $discountAmount;
            }
        } else {
            // backward-compatible behavior using cart's coupon_* fields
            if (! empty($order->coupon_discount)) {
                if ($order->coupon_discount_type == 1) { // flat
                    $grandTotal -= $order->coupon_discount;
                } elseif ($order->coupon_discount_type == 2) { // percentage
                    $discountAmount = ($subtotal * $order->coupon_discount) / 100;
                    if (! empty($order->coupon_discount_upto) && $discountAmount > $order->coupon_discount_upto) {
                        $discountAmount = $order->coupon_discount_upto;
                    }
                    $grandTotal -= $discountAmount;
                }
            }
        }

        $grandTotal += $totalVat + $totalShipping + $totalPlatformFee + $totalAdditionCharges;

        return $grandTotal;
    }
}

if (! function_exists('translateContent')) {
    function translateContent($content, $targetLocale)
    {
        // 1. If target locale is same as app locale, return original
        if ($targetLocale === config('app.locale')) {
            return $content;
        }

        // 2. Check for empty content
        if (trim($content) === '') {
            return $content;
        }

        // 3. Create a cache key based on content hash and locale
        $cacheKey = 'translation_content_'.$targetLocale.'_'.md5($content);

        // 4. Return cached version if available
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // 5. Get API Key
        $apiKey = config('services.google.translate_api_key');
        if (! $apiKey) {
            Log::error('Google Translate API key is not set.');
            return $content;
        }

        // 6. Use DOMDocument to safely parsing and translate text nodes
        try {
            // Check if content looks like HTML
            if ($content !== strip_tags($content)) {
                $dom = new \DOMDocument();
                
                // Suppress validation errors for HTML5 tags
                libxml_use_internal_errors(true);
                
                // Hack to force UTF-8 encoding
                $dom->loadHTML('<?xml encoding="utf-8" ?>' . $content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
                
                libxml_clear_errors();

                $xpath = new \DOMXPath($dom);
                
                // Select all text nodes that are NOT inside script, style, or other non-translatable tags
                // We exclude: script, style, code, pre, noscript
                $nodes = $xpath->query('//text()[not(ancestor::script) and not(ancestor::style) and not(ancestor::code) and not(ancestor::pre) and not(ancestor::noscript)]');

                $textNodesToTranslate = [];
                $originalTexts = [];

                foreach ($nodes as $node) {
                    $text = trim($node->nodeValue);
                    if (!empty($text)) {
                        $textNodesToTranslate[] = $node;
                        $originalTexts[] = $text;
                    }
                }

                if (empty($originalTexts)) {
                    return $content;
                }

                // Batch translate
                $translatedTexts = [];
                $batchSize = 50; // Google API limit is usually around 128 segments or size limit
                $chunks = array_chunk($originalTexts, $batchSize);
                
                foreach ($chunks as $chunk) {
                    $response = Http::post('https://translation.googleapis.com/language/translate/v2?key='.$apiKey, [
                        'q' => $chunk,
                        'target' => $targetLocale,
                        'source' => config('app.locale'),
                        'format' => 'text', // We are translating raw text nodes, so format is text
                    ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        if (isset($data['data']['translations'])) {
                            foreach ($data['data']['translations'] as $translation) {
                                // decode html entities because Google API returns them even in text mode sometimes or we might need to put them back into DOM
                                // DOMNode value expects unescaped string, it handles escaping.
                                $translatedTexts[] = html_entity_decode($translation['translatedText'], ENT_QUOTES | ENT_XML1, 'UTF-8');
                            }
                        } else {
                            // Fallback to original if response structure is wrong
                            foreach ($chunk as $text) {
                                $translatedTexts[] = $text;
                            }
                            Log::error('Google Translate API unexpected response format.');
                        }
                    } else {
                        Log::error('Google Translate API failed: ' . $response->body());
                        // Fallback to original
                        foreach ($chunk as $text) {
                            $translatedTexts[] = $text;
                        }
                    }
                }

                // Update DOM nodes
                $translationIndex = 0;
                foreach ($textNodesToTranslate as $node) {
                    if (isset($translatedTexts[$translationIndex])) {
                        $node->nodeValue = $translatedTexts[$translationIndex];
                    }
                    $translationIndex++;
                }

                // Save HTML
                $translatedContent = $dom->saveHTML();
                
                // Remove the XML encoding hack if present
                // $dom->saveHTML() might wrap things. Since we used NOIMPLIED, it shouldn't add html/body tags if they weren't there.
                // But the <?xml ... > might be there? No, saveHTML() usually doesn't output it if loaded that way with fragments, 
                // but let's be safe.
                // Actually saveHTML() without params saves the whole document.
                
                // Clean up the XML declaration if it appears
                $translatedContent = str_replace('<?xml encoding="utf-8" ?>', '', $translatedContent);
            } else {
                // Plain text path
                $response = Http::post('https://translation.googleapis.com/language/translate/v2?key='.$apiKey, [
                    'q' => $content,
                    'target' => $targetLocale,
                    'source' => config('app.locale'),
                    'format' => 'text',
                ]);
                
                if ($response->successful()) {
                    $data = $response->json();
                    $translatedContent = $data['data']['translations'][0]['translatedText'] ?? $content;
                } else {
                    $translatedContent = $content; 
                }
            }

            // Cache successful translation
            if ($translatedContent !== $content) {
                Cache::put($cacheKey, $translatedContent, now()->addDay());
            }

            return $translatedContent;

        } catch (\Exception $e) {
            Log::error('Exception during translation: '.$e->getMessage());
            return $content;
        }
    }
}
// Removed splitHtmlSafe as it is no longer needed
