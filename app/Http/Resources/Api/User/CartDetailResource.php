<?php

namespace App\Http\Resources\Api\User;

use App\Http\Resources\Api\Auth\ProductCollection;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartDetailResource extends JsonResource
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
            'product' => new ProductCollection($this->product),
            'quantity' => $this->quantity,
            'price' => $this->price,
            'total_price' => $this->quantity * $this->price,
            'created_at' => Carbon::parse($this->created_at)->format('d-m-Y H:i A'),
        ];
    }
}
