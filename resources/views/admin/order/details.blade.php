@extends('layout.app')

@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Order Details</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">News</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <div class="card mb-5 shadow-sm">
                        <div class="card-header bg-primary text-white" style="min-height: 45px;">
                            <h3 class="mb-0 pt-4">Order #{{ $order->payment->generated_order_id ?? 'N/A' }}</h3>

                            <div class="end-0 position-absolute me-5 mt-4 text-dark">
                                <b>Order Date: </b>{{ \Carbon\Carbon::parse($order->created_at)->format('jS F Y') }}
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5 class="fw-bold">Customer Name</h5>
                                    <p class="mb-0">{{ $order->user->name ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="fw-bold">Total Amount</h5>
                                    <p class="mb-0">{{ getCurrency() }}{{ calculateTotalAmountOrder($order) }}</p>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5 class="fw-bold">Payment Status</h5>
                                    @php
                                        $statuses = [
                                            1 => 'Pending',
                                            2 => 'Paid',
                                            3 => 'Failed',
                                            4 => 'Cancelled',
                                            5 => 'Refunded',
                                            6 => 'Cash on Delivery',
                                        ];
                                    @endphp
                                    <span
                                        class="badge 
                                            @if ($order->payment?->status == 2) bg-success
                                            @elseif($order->payment?->status == 1) bg-warning
                                            @else bg-danger @endif">
                                        {{ $statuses[$order->payment?->status] ?? 'Not Paid' }}
                                    </span>
                                    <div class="mt-1">Method: <span
                                            class="fw-semibold">{{ $order->payment_method ?? 'COD' }}</span></div>
                                </div>

                                <div class="col-md-6">
                                    <h5 class="fw-bold">Shipping Address</h5>
                                    @php
                                        $address = json_decode($order->addresses, true);
                                    @endphp
                                    @if ($address)
                                        <div class="border rounded p-3 bg-light">
                                            <div><span class="fw-bold">Street:</span> {{ $address['street'] ?? '-' }}</div>
                                            <div><span class="fw-bold">Landmark:</span> {{ $address['landmark'] ?? '-' }}
                                            </div>
                                            <div><span class="fw-bold">City:</span>
                                                {{ $address['city'][0]['name'] ?? '-' }}
                                            </div>
                                            <div><span class="fw-bold">State:</span>
                                                {{ $address['state'][0]['name'] ?? '-' }}</div>
                                            <div><span class="fw-bold">Country:</span>
                                                {{ $address['country'][0]['name'] ?? '-' }}</div>
                                            <div><span class="fw-bold">Zipcode:</span> {{ $address['zipcode'] ?? '-' }}
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">No Address</span>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-4">
                                <h5 class="fw-bold">Products</h5>
                                @if ($order->orderDetails->count())
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product Name</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Total Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->orderDetails as $detail)
                                                <tr>
                                                    <td>{{ $detail->product->title ?? 'N/A' }}</td>
                                                    <td>{{ getCurrency() }}{{ number_format($detail->price, 2) }}</td>
                                                    <td>{{ $detail->quantity ?? 1 }}</td>
                                                    <td>{{ getCurrency() }}{{ number_format($detail->price * $detail->quantity, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <!-- Price Breakdown -->
                                            @php
                                                $subtotal = $order->orderDetails->sum(
                                                    fn($detail) => $detail->price * $detail->quantity,
                                                );
                                                $vat = 0;
                                                $platformFee = 0;
                                                $discountAmount = 0;
                                                foreach ($order->orderDetails as $detail) {
                                                    $vat += ($detail->price * $detail->quantity * $order->vat) / 100;
                                                    $platformFee +=
                                                        ($detail->price * $detail->quantity * $order->platform_fee) /
                                                        100;
                                                }
                                                $shipping = $order->shipping_cost ?? 0;
                                                $additionCharges = $order->addition_charges ?? 0;

                                                $grandTotal = $subtotal;

                                                // Prefer a related coupon model if available, otherwise fall back to cart-stored coupon fields
                                                if (!empty($order->coupon)) {
                                                    $coupon = $order->coupon;

                                                    $meetsMinPurchase =
                                                        empty($coupon->min_purchase_price) ||
                                                        $subtotal >= (float) $coupon->min_purchase_price;

                                                    if ($meetsMinPurchase && !empty($coupon->discount)) {
                                                        if ($coupon->discount_type == 1) {
                                                            // flat
                                                            $discountAmount = min((float) $coupon->discount, $subtotal);
                                                        } else {
                                                            // percentage
                                                            $discountAmount =
                                                                ($subtotal * (float) $coupon->discount) / 100;
                                                            if (
                                                                !empty($coupon->upto_price) &&
                                                                $discountAmount > (float) $coupon->upto_price
                                                            ) {
                                                                $discountAmount = (float) $coupon->upto_price;
                                                            }
                                                        }
                                                        $grandTotal -= $discountAmount;
                                                    }
                                                } else {
                                                    // backward-compatible behavior using cart's coupon_* fields
                                                    if (!empty($order->coupon_discount)) {
                                                        if ($order->coupon_discount_type == 1) {
                                                            // flat
                                                            $grandTotal -= $order->coupon_discount;
                                                        } elseif ($order->coupon_discount_type == 2) {
                                                            // percentage
                                                            $discountAmount =
                                                                ($subtotal * $order->coupon_discount) / 100;
                                                            if (
                                                                !empty($order->coupon_discount_upto) &&
                                                                $discountAmount > $order->coupon_discount_upto
                                                            ) {
                                                                $discountAmount = $order->coupon_discount_upto;
                                                            }
                                                            $grandTotal -= $discountAmount;
                                                        }
                                                    }
                                                }


                                                $grandTotal =
                                                    $subtotal + $vat + $platformFee + $shipping + $additionCharges - $discountAmount;

                                            @endphp
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Subtotal</td>
                                                <td>{{ getCurrency() }}{{ number_format($subtotal, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Discount</td>
                                                <td>-
                                                    {{ getCurrency() }}{{ number_format($discountAmount, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">VAT ({{ $order->vat }}%)</td>
                                                <td>{{ getCurrency() }}{{ number_format($vat, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Platform Fee
                                                    ({{ $order->platform_fee }}%)</td>
                                                <td>{{ getCurrency() }}{{ number_format($platformFee, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Shipping</td>
                                                <td>{{ getCurrency() }}{{ number_format($shipping, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Additional Charges</td>
                                                <td>{{ getCurrency() }}{{ number_format($additionCharges, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fw-bold">Grand Total</td>
                                                <td class="fw-bold">{{ getCurrency() }}{{ number_format($grandTotal, 2) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                @else
                                    <span class="text-muted">No Products</span>
                                @endif
                            </div>
                            <div class="text-end">
                                <a href="{{ route('admin.order.download.invoice', $order->uuid) }}"
                                    class="btn btn-danger btn-sm" id="download-invoice-btn">
                                    Download Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script></script>
    @endpush
@endsection
