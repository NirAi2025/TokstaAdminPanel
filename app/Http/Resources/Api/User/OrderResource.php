<?php

namespace App\Http\Resources\Api\User;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $totalVat = 0;
        $totalShipping = 0;
        $totalPlatformFee = 0;
        $totalAdditionCharges = 0;
        $discountAmount = 0;
        $totalShipping = $this->shipping_cost;
        $totalAdditionCharges = $this->addition_charges;
        foreach ($this->orderDetails as $detail) {
            $totalVat += ($detail->price * $detail->quantity * $this->vat) / 100; // Percentage
            $totalPlatformFee += ($detail->price * $detail->quantity * $this->platform_fee) / 100; // Percentage
        }
        $grandTotal = $this->orderDetails->sum(function ($detail) {
            return $detail->price * $detail->quantity;
        });

        // coupon discount deduction (apply only on product subtotal, not on VAT/shipping/etc.)
        $subtotal = $grandTotal; // product total before taxes/charges
        $now = Carbon::now();

        // Prefer a related coupon model if available, otherwise fall back to cart-stored coupon fields
        if (! empty($this->coupon)) {
            $coupon = $this->coupon;
            $start = ! empty($coupon->start_date) ? Carbon::parse($coupon->start_date) : null;
            $end = ! empty($coupon->end_date) ? Carbon::parse($coupon->end_date) : null;

            $inDateRange = true;
            if ($start && $now->lt($start)) {
                $inDateRange = false;
            }
            if ($end && $now->gt($end)) {
                $inDateRange = false;
            }

            $meetsMinPurchase = empty($coupon->min_purchase_price) || $subtotal >= (float) $coupon->min_purchase_price;

            if ($inDateRange && $meetsMinPurchase && ! empty($coupon->discount)) {
                if ($coupon->discount_type == 1) { // flat
                    $discountAmount = min((float) $coupon->discount, $subtotal);
                } else { // percentage
                    $discountAmount = ($subtotal * (float) $coupon->discount) / 100;
                    if (! empty($coupon->upto_price) && $discountAmount > (float) $coupon->upto_price) {
                        $discountAmount = (float) $coupon->upto_price;
                    }
                }
                $grandTotal -= $discountAmount;
            }
        } else {
            // backward-compatible behavior using cart's coupon_* fields
            if (! empty($this->coupon_discount)) {
                if ($this->coupon_discount_type == 1) { // flat
                    $grandTotal -= $this->coupon_discount;
                } elseif ($this->coupon_discount_type == 2) { // percentage
                    $discountAmount = ($subtotal * $this->coupon_discount) / 100;
                    if (! empty($this->coupon_discount_upto) && $discountAmount > $this->coupon_discount_upto) {
                        $discountAmount = $this->coupon_discount_upto;
                    }
                    $grandTotal -= $discountAmount;
                }
            }
        }

        $grandTotal += $totalVat + $totalShipping + $totalPlatformFee + $totalAdditionCharges;

        return [
            'uuid' => $this->uuid,
            'coupon_code' => $this->coupon_code,
            'coupon_discount_type' => $this->coupon_discount_type,
            'coupon_discount' => $this->coupon_discount,
            'coupon_discount_upto' => $this->coupon_discount_upto,
            'vat' => $this->vat,
            'shipping_cost' => $this->shipping_cost,
            'platform_fee' => $this->platform_fee,
            'addition_charges' => $this->addition_charges,
            'discount_amount' => $discountAmount,
            'addresses' => json_decode($this->addresses, true), // $this->addresses,
            'total_vat' => $totalVat,
            'total_shipping' => $totalShipping,
            'total_platform_fee' => $totalPlatformFee,
            'total_addition_charges' => $totalAdditionCharges,
            'grand_total' => $grandTotal, // $grandTotal,
            'order_details' => OrderDetailResource::collection($this->orderDetails),
            'order_status' => $this->payment->status,
            'status' => $this->order_status,
            'return_status' => $this->return_status,
            'payment_method' => $this->payment_method,
            'payment' => new PaymentResource($this->payment),
            'invoice_url' => route('admin.order.download.invoice', $this->uuid),
            'created_at' => Carbon::parse($this->created_at)->format('d-m-Y H:i A'),
        ];
    }
}
