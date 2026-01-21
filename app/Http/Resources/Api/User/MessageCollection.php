<?php

namespace App\Http\Resources\Api\User;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageCollection extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sender_id' => $this->sender_id,
            'receiver_id' => $this->receiver_id,
            'message' => $this->message,
            'file_path' => $this->file_path,
            'file_type' => $this->file_type,
            'url' => $this->url,
            'uuid' => $this->uuid,
            'type' => $this->type,
            'is_read' => $this->is_read,
            'created_at' => Carbon::parse($this->created_at)->toIso8601String(),
            'updated_at' => Carbon::parse($this->updated_at)->toIso8601String(),
            'file_url' => $this->file_url,
            'sender_uuid' => $this->sender?->uuid,
            'sender_image' => $this->sender?->image_path,
            'sender_name' => $this->sender?->name,
            'receiver_image' => $this->receiver?->image_path,
            'receiver_name' => $this->receiver?->name,
        ];
    }
}
