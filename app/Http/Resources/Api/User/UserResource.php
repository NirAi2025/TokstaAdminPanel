<?php

namespace App\Http\Resources\Api\User;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name ?? '',
            'email' => $this->email ?? '',
            'mobile_number' => $this->mobile_number ?? '',
            'user_type' => $this->user_type == 1 ? 'Admin' : 'Customer',
            'is_verified' => $this->is_verified,
            'profile_image' => $this->image_path,
            "login_type" => $this->login_type,
            'since' => Carbon::parse($this->created_at)->diffForhumans(),
            'token' => $this->createToken('Login Successfully')->accessToken,
        ];
    }
}
