<?php

namespace App\Http\Resources\Api\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MyPostResource extends JsonResource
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
            'file' => MyPostMediaResource::collection($this->medias),
            'created_at' => $this->created_at,
            'author' => [
                'uuid' => $this->user?->uuid,
                'name' => $this->user?->name,
                'profile_image' => $this->user?->image_path,
            ],
            'my_like' => $this->likes()->where('user_id', auth()->id())->exists(),
            'total_likes' => $this->likes()->count(),
            'total_comments' => $this->comments()->count(),
            'comments' => CommentResource::collection($this->comments()->latest()->get())
        ];
    }
}
