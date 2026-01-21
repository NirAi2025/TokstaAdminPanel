<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Reel;
use App\Models\User;
use App\Models\Product;
use App\Traits\UploadAble;
use App\Models\FeedWithPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\BaseController;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class AdminController extends BaseController
{
    use UploadAble;
    public function dashboard()
    {
        $query = User::where('user_type', 3);
        $userCount = $query->count();
        $todayRegisteredUserCount = $query->whereDate('created_at', Carbon::today())->count();

        $productQuery = Product::query();
        $productCount = $productQuery->count();
        $todayAddedProductCount = $productQuery->whereDate('created_at', Carbon::today())->count();

        $postQuery = FeedWithPost::query();
        $postCount = $postQuery->count();
        $todayAddedPostCount = $postQuery->whereDate('created_at', Carbon::today())->count();

        $reelsQuery = Reel::query();
        $reelCount = $reelsQuery->count();
        $todayAddedReelCount = $reelsQuery->whereDate('created_at', Carbon::today())->count();

        $details = [
            'userCount' => $userCount,
            'todayRegisteredUserCount' => $todayRegisteredUserCount,
            'productCount' => $productCount,
            'todayAddedProductCount' => $todayAddedProductCount,
            'postCount' => $postCount,
            'todayAddedPostCount' => $todayAddedPostCount,
            'reelCount' => $reelCount,
            'todayAddedReelCount' => $todayAddedReelCount,
        ];

        $payment = Payment::where('status', 2)->get();

        // Get last 12 months
        $months = collect(range(0, 11))->map(function ($i) {
            return Carbon::now()->subMonths($i)->format('Y-m');
        })->reverse();

        // Aggregate payments by month
        $monthlyRevenue = Payment::where('status', 2)
            ->where('created_at', '>=', Carbon::now()->subMonths(12)->startOfMonth())
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw("SUM(amount) as total")
            )
            ->groupBy('month')
            ->pluck('total', 'month');

        // Prepare chart data (fill missing months with 0)
        $chartData = $months->map(function ($month) use ($monthlyRevenue) {
            return [
                'month' => $month,
                'total' => (float) ($monthlyRevenue[$month] ?? 0)
            ];
        })->values();

        $totalRevenue = Payment::where('status', 2)->sum('amount');
        $todayRevenue = Payment::where('status', 2)
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');

        $totalOrderCount = Payment::where('status', 2)->count();
        $todayOrderCount = Payment::where('status', 2)
            ->whereDate('created_at', Carbon::today())
            ->count();

        $details['totalRevenue'] = $totalRevenue;
        $details['todayRevenue'] = $todayRevenue;
        $details['totalOrderCount'] = $totalOrderCount;
        $details['todayOrderCount'] = $todayOrderCount;

        return view('admin.dashboard', compact('details','chartData'));
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'admin_name' => 'required|string',
            'admin_email' => 'required|email',
            'admin_mobile_number' => 'required|digits:10|numeric',
            'admin_phone_code' => 'nullable|numeric',
        ]);
        if ($request->post()) {
            // dd($request->all());
            $postData = [
                "name" => $request->admin_name,
                'username' => $this->createUserName($request->admin_name),
                "mobile_number" => $request->admin_mobile_number,
                "email" => $request->admin_email,
                "phone_code" => $request->admin_phone_code ?? 43,
            ];
            if (!empty($request->admin_profile_image)) {
                $image = $request->admin_profile_image;
                $type = $image->getClientOriginalExtension();
                $fileName = uniqid() . '.' . $type;
                $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PROFILE_IMAGE_UPLOAD_PATH'), $fileName, 'public');
                if ($isFileUploaded) {
                    $postData['profile_image'] = $fileName;
                }
            }
            $data = User::updateOrCreate(['id' => Auth::user()->id], $postData);
        }
        $message = "Updated Successfully";
        $data = ['status' => true, 'message' => $message, 'data' => $postData];
        return response($data);
    }

    public function passwordUpdate(Request $request)
    {
        if ($request->post()) {
            $request->validate([
                'old_password' => 'required|min:8',
                'new_password' => 'required|min:8',
                'confirm_password' => 'required|min:8|same:new_password',
            ]);
            $old_pass = Auth::user()->password;
            if (empty($request->old_password)) {
                $hash_old_pass = '';
            } else {
                $hash_old_pass = $request->old_password;
            }
            $check = Hash::check($hash_old_pass, $old_pass);

            if (empty($request->old_password)) {
                $message = "Provide Old Password";
                $data = ['status' => false, 'message' => $message, 'data' => ''];
            } else if ($check !== true) {
                $message = "Provided Old Password is Wrong";
                $data = ['status' => false, 'message' => $message, 'data' => ''];
            } else if (empty($request->new_password)) {
                $message = "Provide New Password";
                $data = ['status' => false, 'message' => $message, 'data' => ''];
            } else if (empty($request->confirm_password)) {
                $message = "Provide Confirm Password";
                $data = ['status' => false, 'message' => $message, 'data' => ''];
            } else if ($request->confirm_password !== $request->new_password) {
                $message = "New Password & Confirm Password Have to be Same";
                $data = ['status' => false, 'message' => $message, 'data' => ''];
            } else {
                $postData = [
                    "password" => Hash::make($request->confirm_password),
                ];
                $data = User::updateOrCreate(['id' => Auth::user()->id], $postData);
                $message = "Admin Password Updated Successfully";
                $data = ['status' => true, 'message' => $message, 'data' => $postData];
            }
        }
        return response($data);
    }
}
