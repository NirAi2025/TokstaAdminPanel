<?php

namespace App\Http\Resources\Api\User;

use App\Http\Resources\Api\Auth\ProductCollection;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailResource extends JsonResource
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
            'order_status' => [
                'status' => $this->order_status,
                'status_name' => match ($this->order_status) {
                    1 => 'Order Placed',
                    2 => 'Order Shipped',
                    3 => 'Order Delivered',
                    4 => 'Order Cancelled',
                    // 5 => 'Order Returned',
                    default => 'Unknown',
                },
            ],
            'created_at' => Carbon::parse($this->created_at)->format('d-m-Y H:i A'),
        ];
    }
}
