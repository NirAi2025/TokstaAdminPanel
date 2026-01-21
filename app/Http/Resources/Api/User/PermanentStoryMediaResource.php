<?php

namespace App\Http\Resources\Api\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermanentStoryMediaResource extends JsonResource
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
            'file' => $this->file ? $this->image_path : '',
            'type' => $this->file && preg_match('/\.(mp4|mov|avi|wmv|flv|mkv)$/i', $this->file) ? 'video' : 'image',
        ];
    }
}
