<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\CouponService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BaseController;

class CouponController extends BaseController
{
    protected $couponService;
    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }
    public function list(Request $request)
    {
        $details = $this->couponService->getAllCoupons();
        return view('admin.coupon.list', compact('details'));
    }
    public function add(Request $request)
    {
        if ($request->post()) {
            $request->validate([
                'code'               => 'required|unique:coupons,code',
                'start_date'         => 'required|date',
                'end_date'           => 'nullable|date',
                'discount_type'      => 'required|in:1,2',
                'discount'           => 'required|numeric',
                'upto_price'         => 'nullable|numeric',
                'min_purchase_price' => 'nullable|numeric',
            ]);
            $message = "Coupon created successfully";
            DB::beginTransaction();
            try {
                $details = $this->couponService->add($request->all());
                DB::Commit();
            } catch (\Throwable $th) {
                DB::rollback();
                $status   = false;
                $code     = 500;
                $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
                $message  = config('constants.CATCH_ERROR_MSG');
                return $this->responseJson($status, $code, $message, $response);
            }
            $data = ['status' => true, 'message' => $message, 'data' => [], 'url' => route('admin.coupon.list')];
            return response($data);
        }
        return view('admin.coupon.add');
    }
    public function edit(Request $request, $uuid)
    {
        $id       = uuidtoid($uuid, 'coupons');
        $details = $this->couponService->find($id);
        if ($request->post()) {
            $request->validate([
                'code'               => 'required|unique:coupons,code,' . $id,
                'start_date'         => 'required|date',
                'end_date'           => 'nullable|date',
                'discount_type'      => 'required|in:1,2',
                'discount'           => 'required|numeric',
                'upto_price'         => 'nullable|numeric',
                'min_purchase_price' => 'nullable|numeric',
            ]);
            $message = "Coupon updated successfully";
            DB::beginTransaction();
            try {
                $details = $this->couponService->edit($id, $request->all());
                DB::Commit();
            } catch (\Throwable $th) {
                DB::rollback();
                $status   = false;
                $code     = 500;
                $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
                $message  = config('constants.CATCH_ERROR_MSG');
                return $this->responseJson($status, $code, $message, $response);
            }
            $data = ['status' => true, 'message' => $message, 'data' => [], 'url' => route('admin.coupon.list')];
            return response($data);
        }
        return view('admin.coupon.edit', compact('details'));
    }
}
