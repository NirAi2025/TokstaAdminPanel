<?php

namespace App\Http\Resources\Api\User;

use App\Http\Resources\Api\Auth\CategoryCollection;
use App\Traits\CommonFunction;
use App\Traits\NotificationTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileCollection extends JsonResource
{
    use CommonFunction;
    use NotificationTrait;

    /**
     * Transform the resource collection into an array.
     *
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'address' => $this->address,
            'bio' => $this->bio,
            'profile_name' => $this->profile_name,
            'user_type' => $this->user_type == 1 ? 'Admin' : 'Customer',
            'is_verified' => $this->is_verified,
            'profile_image' => $this->image_path,
            'product_image' => $this->product_image_path,
            'post_image' => $this->post_image_path,
            'street' => $this->street,
            'zipcode' => $this->zipcode,
            'privacy' => $this->privacy,
            'since' => Carbon::parse($this->created_at)->diffForhumans(),
            'my_followers' => $this->followers->map(function ($item) {
                return [
                    'uuid' => $item->uuid,
                    'name' => $item->name,
                    'profile_image' => $item->image_path,
                ];
            })->toArray(),
            'my_followings' => $this->followings->map(function ($item) {
                return [
                    'uuid' => $item->uuid,
                    'name' => $item->name,
                    'profile_image' => $item->image_path,
                ];
            })->toArray(),
            'posts' => MyPostResource::collection($this->posts),
            'stories' => StoryResource::collection($this->stories),
            'permanent_stories' => PermanentStoryResource::collection($this->permanent_stories),
            'reels' => MyReelResource::collection($this->reels),
            'links' => LinkResource::collection($this->links),
            'categories' => CategoryCollection::collection($this->categories),
        ];
    }
}
