<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Setting;
use App\Models\UserPlan;
use App\Traits\UploadAble;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Traits\CommonFunction;
use App\Traits\NotificationTrait;
use App\Traits\PushNotificationTrait;
use App\Http\Controllers\BaseController;
use App\Models\Payment;

class PaymentController extends BaseController
{
    use NotificationTrait;
    use PushNotificationTrait;
    use CommonFunction;
    use UploadAble;
    public function index(Request $request)
    {
        $query = Payment::where('user_id', '!=', null)->latest();
        if ($request->search) {
            $query->whereHas('user', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
                $query->orWhere('mobile_number', $request->search);
                $query->orWhere('email', $request->search);
            });
        }
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();
        // dd($request->daterange);
        if ($request->daterange) {
            $dateRange = explode(' - ', $request->daterange);
            $startDate = Carbon::parse($dateRange[0]);
            $endDate = Carbon::parse($dateRange[1]);
            // dd($startDate->format('Y-m-d'), $endDate->format('Y-m-d'));
            $query->whereDate('created_at', '>=', $startDate->format('Y-m-d'));
            $query->whereDate('created_at', '<=', $endDate->format('Y-m-d'));
        } else {
            $query->whereDate('created_at', '>=', $startDate->format('Y-m-d'));
            $query->whereDate('created_at', '<=', $endDate->format('Y-m-d'));
        }
        $startDate = Carbon::parse($startDate)->format('m/d/Y');
        $endDate = Carbon::parse($endDate)->format('m/d/Y');
        $details = $query->paginate($request->pagination ?? 25);
        // $details = $query->toRawSql();
        // dd($details);
        return view('admin.payment.index', compact('details', 'startDate', 'endDate'));
    }
    public function details(Request $request)
    {
        $detail = Payment::where('uuid', $request->uuid)->first();
        return view('admin.payment.details', compact('detail'));
    }
}
