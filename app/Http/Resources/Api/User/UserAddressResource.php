<?php

namespace App\Http\Resources\Api\User;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserAddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'street' => $this->street ?? '',
            'landmark' => $this->landmark ?? '',
            'zipcode' => $this->zipcode ?? '',
            'city' => $this->city ? getCityById($this->city) : '',
            'state' => $this->state ? getStateById($this->state) : '',
            'country' => $this->country ? getCountryById($this->country) : '',
            'is_primary' => $this->is_primary == 1 ? 'Primary' : 'Not Primary',
            'since' => Carbon::parse($this->created_at)->diffForhumans(),
        ];
    }
}
