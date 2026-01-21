<?php
namespace App\Services;

use App\Models\Coupon;

class CouponService
{
    public function getAllCoupons()
    {
        return Coupon::latest()->get();
    }
    public function getCoupons()
    {
        return Coupon::where('is_active', 1)->latest()->get();
    }
    public function add($data)
    {
        return Coupon::create($data);
    }
    public function find($id)
    {
        return Coupon::find($id);
    }
    public function edit($id, $data)
    {
        $isUpdated = $this->find($id)->update($data);
        return $isUpdated;
    }
    // public function applyCoupon($data)
    // {
    //     // $courseId = uuidtoid($data->course_uuid, 'courses');
    //     // $isCourse = Course::find($courseId);
    //     $batchId  = uuidtoid($data->batch_uuid, 'batches');
    //     $isBatch  = Batch::find($batchId);
    //     $isCoupon = Coupon::where('code', $data->coupon_code)->first();
    //     $price    = null;
    //     if ($isCoupon->is_active == 0 || $isCoupon->start_date > date('Y-m-d')) {
    //         return ['status' => false, 'message' => 'coupon is not active yet'];
    //     }
    //     if (! empty($isCoupon->end_date) && $isCoupon->end_date < date('Y-m-d')) {
    //         return ['status' => false, 'message' => 'coupon is expired at ' . $isCoupon->end_date];
    //     }
    //     if ($isCoupon->discount_type == 1) {
    //         if (($isBatch->offer_price ?? $isBatch->price) >= $isCoupon->min_purchase_price) {
    //             $price = ($isBatch->offer_price ?? $isBatch->price) - $isCoupon->discount;
    //             return ['status' => true, 'message' => 'Coupon applied successfully', 'original_price' => ($isBatch->offer_price ?? $isBatch->price), 'price' => $price, 'discount' => $isCoupon->discount, 'discount_amount' => (($isBatch->offer_price ?? $isBatch->price) - $price), 'discount_type' => 'flat'];
    //         }
    //         return ['status' => false, 'message' => 'price must be grater than ' . $isCoupon->min_purchase_price];
    //     }
    //     if ($isCoupon->discount_type == 2) {
    //         if (($isBatch->offer_price ?? $isBatch->price) >= $isCoupon->min_purchase_price) {
    //             $maxDiscount = $isCoupon->upto_price ?? null;
    //             $price       = ($isBatch->offer_price ?? $isBatch->price) - ($isCoupon->discount > $maxDiscount ? (($isBatch->offer_price ?? $isBatch->price) * $isCoupon->discount) / 100 : $maxDiscount);
    //             return ['status' => true, 'message' => 'Coupon applied successfully', 'original_price' => ($isBatch->offer_price ?? $isBatch->price), 'price' => $price, 'discount' => $isCoupon->discount, 'discount_amount' => (($isBatch->offer_price ?? $isBatch->price) - $price), 'discount_type' => 'percent'];
    //         }
    //         return ['status' => false, 'message' => 'price must be grater than ' . $isCoupon->min_purchase_price];
    //     }
    //     return ['status' => false, 'message' => 'Invalid '];
    // }

}
