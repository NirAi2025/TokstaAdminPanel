<?php

namespace App\Http\Resources\Api\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'instagram' => $this->instagram,
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'linkedin' => $this->linkedin,
            'contact_email' => $this->contact_email,
            'contact_number' => $this->contact_number,
            'vat' => $this->vat,
            'shipping' => $this->shipping,
            'platform_fee' => $this->platform_fee,
            'addition_charges' => $this->addition_charges,
            'term_and_condition' => $this->term_and_condition,
            'privacy_policy' => $this->privacy_policy,
            'about_us' => $this->about_us,
            'term_and_condition_german' => $this->term_and_condition_german,
            'privacy_policy_german' => $this->privacy_policy_german,
            'about_us_german' => $this->about_us_german,
            'payment_policy' => $this->payment_policy,
            'payment_policy_german' => $this->payment_policy_german,
        ];
    }
}
