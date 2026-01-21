<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use App\Traits\CommonFunction;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BaseController;

class UserController extends BaseController
{
    use CommonFunction;
    use UploadAble;
    public function index(Request $request)
    {
        $details = User::where('user_type', 3)->latest()->paginate(10);
        return view('admin.user.index', compact('details'));
    }

    public function getStates($country_id)
    {
        $states = [];
        $states = getStates($country_id);
        return response()->json($states);
    }
    public function getCities($stateId)
    {
        $states = [];
        $states = getCities($stateId);
        return response()->json($states);
    }
    public function add(Request $request)
    {
        $user = array();
        if ($request->post()) {
            $id = $request->id ?? NULL;
            if (!empty($id)) {
                $request->validate([
                    'name' => 'required|string',
                    'email' => 'required|string|unique:users,email,' . $id,
                    'mobile_number' => 'nullable|numeric|unique:users,mobile_number,' . $id,
                ]);
                $message = "User Updated Successfully";
            } else {
                $request->validate([
                    'name' => 'required|string',
                    'email' => 'required|string|unique:users,email',
                    'mobile_number' => 'nullable|numeric|digits:10|unique:users,mobile_number',
                ]);
                $message = "User Created Successfully";
            }

            DB::beginTransaction();
            try {
                $postData = [
                    "name" => $request->name,
                    'username' => $request->username,
                    "phone_code" => $request->phone_code,
                    "mobile_number" => $request->mobile_number,
                    "email" => $request->email,
                    "country_id" => $request->country_id ?? null,
                    "state_id" => $request->state_id ?? null,
                    "city_id" => $request->city_id ?? null,
                    'user_type' => 3,
                    'is_approve' => 1,
                    'is_verified' => 1,
                    "street" => $request->street,
                    "zipcode" => $request->zipcode,
                    "profile_name" => $request->profile_name,
                ];

                if($request->password){
                    $postData['password'] = bcrypt($request->password);
                    $postData['original_password'] = $request->password;
                }

                if (!empty($request->file)) {
                    $image = $request->file;
                    $fileName = uniqid() . '.' . $image->getClientOriginalExtension();
                    $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PROFILE_IMAGE_UPLOAD_PATH'), $fileName, 'public');
                    if ($isFileUploaded) {
                        $postData['profile_image'] = $fileName;
                    }
                }
                $user = User::updateOrCreate(['id' => $id], $postData);
                DB::Commit();
            } catch (\Throwable $th) {
                DB::rollback();
                $status = false;
                $code = 500;
                $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
                $message = config('constants.CATCH_ERROR_MSG');
                return $this->responseJson($status, $code, $message, $response);
            }

            $data = ['status' => true, 'message' => $message, 'data' => $user, 'url' => route('admin.user.list')];
            return response($data);
        }

        $details = array();
        if (!empty($request->uuid)) {
            $uuid = uuidtoid($request->uuid, 'users');
            $details = User::find($uuid);
        }
        return view('admin.user.add', compact('details'));
    }
}
