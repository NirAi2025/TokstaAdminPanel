<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Auth\BannerCollection;
use App\Http\Resources\Api\Auth\BlogCollection;
use App\Http\Resources\Api\Auth\CategoryCollection;
use App\Http\Resources\Api\Auth\CmsCollection;
use App\Http\Resources\Api\Auth\FeatureCollection;
use App\Http\Resources\Api\Auth\SettingCollection;
use App\Http\Resources\Api\User\UserResource;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Cms;
use App\Models\Feature;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserOtp;
use App\Traits\CommonFunction;
use App\Traits\SmsTrait;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseController
{
    use CommonFunction;
    use SmsTrait;
    use UploadAble;

    public function verification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|in:email,phone',
            'email' => 'required_if:type,email|email|unique:users,email',
            'phone' => 'required_if:type,phone|regex:/^([0-9\s\-\+\(\)]*)$/|unique:users,mobile_number|digits_between:7,15',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            // Verification Logic Here
            $otp = rand(1000, 9999);
            if ($request->type == 'email') {
                $subject = 'Verification OTP';
                $htmlBody = "<p>Hello,</p>
                             <p>Your verification OTP is: <strong>{$otp}</strong></p>
                             <p>Thank you.</p>";

                // Send OTP email (HTML)
                try {
                    Mail::html($htmlBody, function ($message) use ($request, $subject) {
                        $message->to($request->input('email'))
                            ->subject($subject);
                    });
                } catch (\Throwable $th) {

                }

                $response = ['otp' => $otp];
                $message = 'OTP sent to email successfully !!';
            } else {
                // Send OTP to Phone
                $response = ['otp' => $otp];
                $message = 'OTP sent to phone successfully !!';
            }
            DB::Commit();
            $status = true;
            $code = 200;

            return $this->responseJson($status, $code, $message, $response);
        } catch (\Throwable $th) {
            DB::rollback();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function signUpWithEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'user_name' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'file' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'fcm_token' => 'sometimes|string',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'name' => $request->name,
                'username' => $request->user_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'original_password' => $request->password,
                'user_type' => 3,
                'fcm_token' => $request->fcm_token,
            ];
            if (! empty($request->file)) {
                $image = $request->file;
                $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PROFILE_IMAGE_UPLOAD_PATH'), $fileName, 'public');
                if ($isFileUploaded) {
                    $postData['profile_image'] = $fileName;
                }
            }
            $details = User::create($postData);
            DB::Commit();
            $status = true;
            $code = 200;
            $response = new UserResource($details);
            $message = 'SignUp Successfully !!';

            return $this->responseJson($status, $code, $message, $response);
        } catch (\Throwable $th) {
            DB::rollback();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function signUpWithPhone(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country_code' => 'required|string',
            'mobile_number' => 'required|numeric|unique:users,mobile_number',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'phone_code' => $request->country_code,
                'otp' => rand(1000, 9999),
            ];
            $details = UserOtp::updateOrCreate([
                'mobile_number' => $request->mobile_number,
            ], $postData);
            DB::Commit();
            $status = true;
            $code = 200;
            $response = ['otp' => $details->otp];
            $message = 'OTP Send Successfully !!';

            return $this->responseJson($status, $code, $message, $response);
        } catch (\Throwable $th) {
            DB::rollback();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function signUpUpdateData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'user_name' => 'required|string|unique:users,username',
            'country_code' => 'required|string',
            'mobile_number' => 'required|numeric|unique:users,mobile_number',
            'file' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'fcm_token' => 'sometimes|string',
            'otp' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'name' => $request->name,
                'username' => $request->user_name,
                'phone_code' => $request->country_code,
                'mobile_number' => $request->mobile_number,
                'password' => Hash::make($request->mobile_number),
                'original_password' => $request->mobile_number,
                'user_type' => 3,
                'fcm_token' => $request->fcm_token,
            ];
            if (! empty($request->file)) {
                $image = $request->file;
                $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PROFILE_IMAGE_UPLOAD_PATH'), $fileName, 'public');
                if ($isFileUploaded) {
                    $postData['profile_image'] = $fileName;
                }
            }
            $isOtpVerified = UserOtp::where('mobile_number', $request->mobile_number)->where('otp', $request->otp)->first();
            if (empty($isOtpVerified)) {
                $status = false;
                $code = 422;
                $response = [];
                $message = 'Invalid OTP !!';

                return $this->responseJson($status, $code, $message, $response);
            }
            $details = User::create($postData);
            DB::Commit();
            $status = true;
            $code = 200;
            $response = new UserResource($details);
            $message = 'SignUp Successfully !!';

            return $this->responseJson($status, $code, $message, $response);
        } catch (\Throwable $th) {
            DB::rollback();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function loginWithEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            $userData = [
                'email' => $request->email,
                'password' => $request->password,
            ];
            if (auth()->attempt($userData)) {
                $user = auth()->user();
                if (! auth()->user()->is_active) {
                    auth()->logout();

                    return $this->responseJson(false, 200, 'Oh nein! Ihr Konto wurde deaktiviert. Bitte kontaktieren Sie den Administrator.', []);
                }
                if (! auth()->user()->is_approve) {
                    auth()->logout();

                    return $this->responseJson(false, 200, 'Oh nein! Ihr Konto wartet noch auf Genehmigung. Bitte kontaktieren Sie den Administrator.', []);
                }
                if (auth()->user()->is_blocked) {
                    auth()->logout();

                    return $this->responseJson(false, 200, 'Oh nein! Ihr Konto wurde gesperrt. Bitte kontaktieren Sie den Administrator.', []);
                }
                DB::commit();
                $status = true;
                $code = 200;
                $response = new UserResource($user);
                $message = 'Login Successfully !!';

                return $this->responseJson($status, $code, $message, $response);
            }

            return $this->responseJson(false, 200, 'Invalid Credentials !!', []);
        } catch (\Throwable $th) {
            DB::rollback();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function loginVerification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile_number' => 'required|numeric|min:10',
            'verification_code' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            $user = User::where(['mobile_number' => $request->mobile_number, 'verification_code' => $request->verification_code])->first();
            if ($user) {
                $user->update([
                    'is_verified' => 1,
                    'fcm_token' => $request->fcm_token,
                    'device_type' => $request->device_type ?? 1,
                    'verification_code' => null,
                ]);
                DB::Commit();
                $token = $user->createToken('Login Successfully')->accessToken;

                if ($token) {
                    $status = true;
                    $code = 200;
                    $response = ['token' => $token];
                    $message = 'Otp Verify Successfully';
                } else {
                    $status = false;
                    $code = 500;
                    $response = [];
                    $message = 'Something went wrong';
                }
            } else {
                $status = false;
                $code = 422;
                $response = [];
                $message = 'Otp doesn\'t match';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            $userDetails = User::where('email', $request->email)->where('id', '!=', 1)->first();
            if (! $userDetails) {
                $status = false;
                $code = 422;
                $response = [];
                $message = 'Invalid Email Address !!';
            } else {
                $otp = generateOTP(4);
                $userDetails->update([
                    'verification_code' => $otp,
                ]);

                $subject = 'Forgot Password OTP';
                $htmlBody = "<p>Hello,</p>
                             <p>You are receiving this email because we received a password reset request for your account.</p>
                             <p>Your OTP is: <strong>{$otp}</strong></p>
                             <p>If you did not request a password reset, no further action is required.</p>
                             <p>Thank you.</p>";

                try {
                    Mail::html($htmlBody, function ($message) use ($request, $subject) {
                        $message->to($request->email)
                            ->subject($subject);
                    });
                } catch (\Throwable $th) {
                    dd($th->getMessage());
                }

                DB::commit();
                $status = true;
                $code = 200;
                $response = ['otp' => $otp];
                $message = 'OTP Sent Successfully !!';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'verification_code' => 'required|numeric',
            'new_password' => 'required|min:6|string',
            'confirm_password' => 'required|same:new_password',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            $userDetails = User::where('email', $request->email)->where('id', '!=', 1)->first();
            if (! $userDetails) {
                $status = false;
                $code = 422;
                $response = [];
                $message = 'Invalid Email Address !!';
            } else {
                if ($request->verification_code != $userDetails->verification_code) {
                    $status = false;
                    $code = 422;
                    $response = [];
                    $message = 'Invalid OTP !!';
                } else {
                    $otpUpdate = User::find($userDetails->id)->update(['password' => Hash::make($request->new_password)]);
                    if ($otpUpdate) {
                        DB::Commit();
                        $status = true;
                        $code = 200;
                        $response = [];
                        $message = 'Password Reset Successfully';
                    } else {
                        $status = false;
                        $code = 422;
                        $response = [];
                        $message = 'Something went wrong';
                    }
                }
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'new_password' => 'required|min:6|string',
            'confirm_password' => 'required|same:new_password',
            'mobile_number' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }

        DB::beginTransaction();
        try {
            if ($request->mobile_number) {
                $condition = ['mobile_number' => $request->mobile_number];
                $userFound = User::where($condition)->first();
            }
            if ($userFound) {
                $otpUpdate = User::find($userFound->id)->update(['password' => Hash::make($request->new_password)]);
                if ($otpUpdate) {
                    DB::Commit();
                    $status = true;
                    $code = 200;
                    $response = [];
                    $message = 'Password Created Successfully';
                } else {
                    $status = false;
                    $code = 422;
                    $response = [];
                    $message = 'Something went wrong';
                }
            } else {
                $status = false;
                $code = 500;
                $response = [];
                $message = 'User not found';
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function bannerList()
    {
        try {
            $banner = Banner::where('is_active', 1)->get();
            if (! empty($banner) && count($banner) > 0) {
                $status = true;
                $code = 200;
                $response = BannerCollection::collection($banner);
                $message = 'Banner List Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function blogList()
    {
        try {
            $blog = Blog::where('is_active', 1)->get();
            if (! empty($blog) && count($blog) > 0) {
                $status = true;
                $code = 200;
                $response = BlogCollection::collection($blog);
                $message = 'Blog List Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function categoryList(Request $request)
    {
        try {
            $categoryId = $request->category_id ?? null;
            if ($categoryId) {
                $id = uuidtoid($request->category_id, 'categories');
                $category = Category::where(['is_active' => 1, 'parent_id' => $id])->get();
            } else {
                $category = Category::where(['is_active' => 1, 'parent_id' => null])->get();
            }
            if (! empty($category) && count($category) > 0) {
                $status = true;
                $code = 200;
                $response = CategoryCollection::collection($category);
                $message = 'Category List Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function setting()
    {
        try {
            $setting = Setting::find(1);
            if (! empty($setting)) {
                $status = true;
                $code = 200;
                $response = new SettingCollection($setting);
                $message = 'Setting Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function feature()
    {
        try {
            $feature = Feature::where('is_active', 1)->get();
            if (! empty($feature)) {
                $status = true;
                $code = 200;
                $response = FeatureCollection::collection($feature);
                $message = 'Feature Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function cms()
    {
        try {
            $cms = Cms::where('is_active', 1)->get();
            if (! empty($cms)) {
                $status = true;
                $code = 200;
                $response = CmsCollection::collection($cms);
                $message = 'Cms Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function countries()
    {
        try {
            $countries = getCountries();
            if (! empty($countries)) {
                $status = true;
                $code = 200;
                $response = $countries;
                $message = 'Countries Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function states(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'country_id' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        try {
            $countryId = $request->country_id ?? null;
            $states = getStates($countryId);
            if (! empty($states)) {
                $status = true;
                $code = 200;
                $response = $states;
                $message = 'States Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function cities(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'state_id' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        try {
            $stateId = $request->state_id ?? null;
            $cities = getCities($stateId);
            if (! empty($cities)) {
                $status = true;
                $code = 200;
                $response = $cities;
                $message = 'Cities Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function socialLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'name' => 'sometimes|string',
            'fcm_token' => 'sometimes|string',
            'device_type' => 'sometimes|numeric',
            'login_type' => 'required|string|in:google,facebook,apple',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        DB::beginTransaction();
        try {
            $user = User::where('email', $request->email)->first();
            $created = false;

            if ($user) {
                // existing user - check status
                if (! $user->is_active) {
                    DB::rollBack();

                    return $this->responseJson(false, 200, 'Oh no! Your Account has been deactivated. Please contact admin', []);
                }
                if (! $user->is_approve) {
                    DB::rollBack();

                    return $this->responseJson(false, 200, 'Oh no! Your Account has been pending for approval. Please contact admin', []);
                }
                if ($user->is_blocked) {
                    DB::rollBack();

                    return $this->responseJson(false, 200, 'Oh no! Your Account has been blocked. Please contact admin', []);
                }

                $updateData = [
                    'name' => $request->name,
                    'fcm_token' => $request->fcm_token ?? $user->fcm_token,
                    'device_type' => $request->device_type ?? $user->device_type,
                    'is_verified' => 1,
                ];
                $user->update($updateData);
            } else {
                // create new user
                $postData = [
                    'name' => $request->name,
                    'username' => 'user_'.uniqid(),
                    'email' => $request->email,
                    'password' => Hash::make('12345678'),
                    'original_password' => '12345678',
                    'user_type' => 3,
                    'is_verified' => 1,
                    'fcm_token' => $request->fcm_token,
                    'device_type' => $request->device_type ?? 1,
                    'login_type' => $request->login_type,
                ];
                $user = User::create($postData);
                $created = true;
            }

            DB::commit();

            $token = $user->createToken('Login Successfully')->accessToken;
            $response = [
                'token' => $token,
                'user' => new UserResource($user),
            ];
            $message = $created ? 'SignUp Successfully !!' : 'Login Successfully !!';

            return $this->responseJson(true, 200, $message, $response);
        } catch (\Throwable $th) {
            DB::rollBack();
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];

            return $this->responseJson(false, 500, config('constants.CATCH_ERROR_MSG'), $response);
        }
    }

    public function categoryListWhichHaveProducts(Request $request)
    {
        try {
            $categories = Category::whereHas('products', function ($query) {
                $query->where('is_active', 1);
            })->where('is_active', 1)->get();
            if (! empty($categories)) {
                $status = true;
                $code = 200;
                $response = CategoryCollection::collection($categories);
                $message = 'Categories Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }
}
