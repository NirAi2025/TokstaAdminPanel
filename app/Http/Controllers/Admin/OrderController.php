<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use App\Traits\CommonFunction;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BaseController;
use Stripe\Stripe;

class OrderController extends BaseController
{
    use CommonFunction;
    use UploadAble;
    public function index(Request $request)
    {
        $details = Order::latest()->paginate(10);
        return view('admin.order.index', compact('details'));
    }
    public function details($uuid = null)
    {
        $order = Order::with('orderDetails.product', 'user', 'payment')->where('uuid', $uuid)->first();
        return view('admin.order.details', compact('order'));
    }
    public function downloadInvoice(Request $request)
    {
        $order = Order::with('orderDetails.product', 'user', 'payment')->where('uuid', $request->uuid)->first();
        
        $html = view('admin.order.invoice', compact('order'))->render();
        
        $targetLocale = session('locale', config('app.locale'));
        if ($targetLocale !== config('app.locale')) {
            $html = translateContent($html, $targetLocale);
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadHtml($html);
        return $pdf->download('invoice-' . ($order->payment->generated_order_id ?? 'invoice') . '.pdf');
    }
    public function updateStatus(Request $request, $uuid)
    {
        $request->validate([
            'status' => 'required|digits_between:1,5',
        ]);
        DB::beginTransaction();
        try {
            $order = Order::where('uuid', $uuid)->first();
            if (!$order) {
                return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
            }
            $order->order_status = $request->status;
            $order->save();
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Order status updated successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }
    public function updateReturnStatus(Request $request, $uuid)
    {
        $request->validate([
            'status' => 'required|digits_between:1,2,3',
        ]);
        DB::beginTransaction();
        try {
            $order = Order::where('uuid', $uuid)->first();
            if (!$order) {
                return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
            }
            $order->return_status = $request->status;
            $order->save();
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Order status updated successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function orderReturn(Request $request)
    {
        $details = Order::whereIn('order_status', [3,5])->where('return_status', '!=', NULL)->latest()->get();
        return view('admin.order.return', compact('details'));
    }

    public function orderRefund(Request $request, $uuid = null)
    {
        try {
            $order = Order::where('uuid', $uuid)->first();
            if (!$order || !$order->payment) {
                return response()->json(['success' => false, 'message' => 'Order or payment not found.'], 404);
            }

            Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
            $paymentIntentId = $order->payment->intent_id;

            $refund = \Stripe\Refund::create([
                'payment_intent' => $paymentIntentId,
            ]);

            if ($refund->status != 'succeeded') {
                return response()->json(['success' => false, 'message' => 'Refund process failed.'], 500);
            } else {
                // Update payment status to refunded
                $order->payment->refund_token = json_encode($refund);
                $order->payment->status = 5; // 5: Refunded
                $order->payment->save();
            }

            $order->order_status = 5; // 5: Returned
            $order->save();

            return response()->json(['success' => true, 'message' => 'Refund process successful.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
