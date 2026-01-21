<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class TermsController extends Controller
{
    public function index(Request $request)
    {
        $settings = Setting::find(1);

        // Check if language parameter is passed
        $language = $request->get('lang', 'en');

        // Get the appropriate terms based on language
        if ($language === 'de') {
            $termsContent = $settings->term_and_condition_german ?? $settings->term_and_condition;
        } else {
            $termsContent = $settings->term_and_condition;
        }

        return view('auth.terms-and-conditions', compact('termsContent', 'language'));
    }

    public function privacyPolicy(Request $request)
    {
        $settings = Setting::find(1);

        // Check if language parameter is passed
        $language = $request->get('lang', 'en');

        // Get the appropriate terms based on language
        if ($language === 'de') {
            $privacyPolicyContent = $settings->privacy_policy_german ?? $settings->privacy_policy;
        } else {
            $privacyPolicyContent = $settings->privacy_policy;
        }

        return view('auth.privacy-policy', compact('privacyPolicyContent', 'language'));
    }

    public function paymentPolicy(Request $request)
    {
        $settings = Setting::find(1);

        // Check if language parameter is passed
        $language = $request->get('lang', 'en');

        // Get the appropriate payment policy based on language
        if ($language === 'de') {
            $paymentPolicyContent = $settings->payment_policy_german ?? $settings->payment_policy;
        } else {
            $paymentPolicyContent = $settings->payment_policy;
        }

        return view('auth.payment-policy', compact('paymentPolicyContent', 'language'));
    }
}
