<?php

namespace App\Http\Resources\Api\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MyReelResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'file' => ReelMediaResource::collection($this->medias),
            'created_at' => $this->created_at,
            'author' => [
                'uuid' => $this->user?->uuid,
                'name' => $this->user?->name,
                'profile_image' => $this->user?->image_path,
            ],
            // 'likes' => [],
            'comments' => CommentResource::collection($this->comments),
            'comment_count' => $this->comments->count()
        ];
    }
}
