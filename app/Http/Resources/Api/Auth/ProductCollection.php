<?php

namespace App\Http\Resources\Api\Auth;

use App\Http\Resources\Api\User\UserResourceThirdParty;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCollection extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'sku' => $this->sku,
            'code' => $this->code,
            'short_desc' => $this->short_desc,
            'additional_desc' => $this->additional_desc,
            'description' => $this->description,
            'slug' => $this->slug,
            'mrp' => $this->mrp,
            'price' => $this->price,
            'user' => new UserResourceThirdParty($this->user),
            'category' => new CategoryCollection($this->category),
            'parentCategory' => new CategoryCollection($this->parentCategory),
            'added_time' => Carbon::parse($this->created_at)->format('F j, Y, g:i a'),
            'images' => ProductImageCollection::collection($this->images),
        ];
    }
}
