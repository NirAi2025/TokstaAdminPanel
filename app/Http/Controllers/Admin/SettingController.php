<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Setting;
use App\Traits\CommonFunction;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends BaseController
{
    use CommonFunction;
    use UploadAble;

    public function index(Request $request)
    {
        if ($request->post()) {
            $message = 'Settings Updated Successfully';

            DB::beginTransaction();
            try {
                $postData = [];

                if (! empty($request->instagram)) {
                    $postData['instagram'] = $request->instagram;
                }
                if (! empty($request->facebook)) {
                    $postData['facebook'] = $request->facebook;
                }
                if (! empty($request->twitter)) {
                    $postData['twitter'] = $request->twitter;
                }
                if (! empty($request->linkedin)) {
                    $postData['linkedin'] = $request->linkedin;
                }
                if (! empty($request->contact_email)) {
                    $postData['contact_email'] = $request->contact_email;
                }
                if (! empty($request->contact_number)) {
                    $postData['contact_number'] = $request->contact_number;
                }
                if (! empty($request->term_and_condition)) {
                    $postData['term_and_condition'] = $request->term_and_condition;
                }
                if (! empty($request->privacy_policy)) {
                    $postData['privacy_policy'] = $request->privacy_policy;
                }
                if (! empty($request->about_us)) {
                    $postData['about_us'] = $request->about_us;
                }
                if (! empty($request->vat)) {
                    $postData['vat'] = $request->vat;
                }
                if (! empty($request->shipping)) {
                    $postData['shipping'] = $request->shipping;
                }
                if (! empty($request->platform_fee)) {
                    $postData['platform_fee'] = $request->platform_fee;
                }
                if (! empty($request->addition_charges)) {
                    $postData['addition_charges'] = $request->addition_charges;
                }
                if (! empty($request->term_and_condition_german)) {
                    $postData['term_and_condition_german'] = $request->term_and_condition_german;
                }
                if (! empty($request->privacy_policy_german)) {
                    $postData['privacy_policy_german'] = $request->privacy_policy_german;
                }
                if (! empty($request->about_us_german)) {
                    $postData['about_us_german'] = $request->about_us_german;
                }
                if (! empty($request->payment_policy)) {
                    $postData['payment_policy'] = $request->payment_policy;
                }
                if (! empty($request->payment_policy_german)) {
                    $postData['payment_policy_german'] = $request->payment_policy_german;
                }

                $details = Setting::updateOrCreate(['id' => 1], $postData);
                DB::Commit();
            } catch (\Throwable $th) {
                DB::rollback();
                $status = false;
                $code = 500;
                $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
                $message = config('constants.CATCH_ERROR_MSG');

                return $this->responseJson($status, $code, $message, $response);
            }
            $data = ['status' => true, 'message' => $message, 'data' => $details ?? null, 'url' => route('admin.setting.update')];

            return response($data);
        }
        $details = Setting::find(1);

        return view('admin.setting.index', compact('details'));
    }
}
