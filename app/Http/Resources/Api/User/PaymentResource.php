<?php

namespace App\Http\Resources\Api\User;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'order_id' => $this->order_id,
            'generated_order_id' => $this->generated_order_id,
            'intent_id' => $this->intent_id,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'amount' => $this->amount,
            'order_token' => $this->order_token ? json_decode($this->order_token) : null,
            'payment_token' => $this->payment_token ? json_decode($this->payment_token) : null,
            'created_at' => Carbon::parse($this->created_at)->format('d-m-Y H:i A'),
        ];
    }
}
