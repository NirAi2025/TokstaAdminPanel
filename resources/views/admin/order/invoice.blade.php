<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->payment->generated_order_id ?? 'N/A' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .info-table,
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 6px 10px;
        }

        .product-table th,
        .product-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .product-table th {
            background: #f5f5f5;
        }

        .text-end {
            text-align: right;
        }

        .fw-bold {
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 13px;
        }

        .bg-success {
            background: #28a745;
            color: #fff;
        }

        .bg-warning {
            background: #ffc107;
            color: #222;
        }

        .bg-danger {
            background: #dc3545;
            color: #fff;
        }

        .border {
            border: 1px solid #eee;
        }

        .rounded {
            border-radius: 5px;
        }

        .bg-light {
            background: #f9f9f9;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .mt-1 {
            margin-top: 8px;
        }

        .text-muted {
            color: #888;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">Invoice</div>
        <div>Order #{{ $order->payment->generated_order_id ?? 'N/A' }}</div>
        <div>Date: {{ \Carbon\Carbon::parse($order->created_at)->format('jS F Y') }}</div>
    </div>

    <div class="section">
        <table class="info-table">
            <tr>
                <td class="fw-bold">Customer Name:</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td class="fw-bold">Total Amount:</td>
                <td>{{ getCurrency() }}{{ calculateTotalAmountOrder($order) }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Payment Status:</td>
                <td>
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
                </td>
                <td class="fw-bold">Payment Method:</td>
                <td>{{ $order->payment_method ?? 'COD' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Shipping Address</div>
        @php
            $address = json_decode($order->addresses, true);
        @endphp
        @if ($address)
            <div class="border rounded p-3 bg-light">
                <div><span class="fw-bold">Street:</span> {{ $address['street'] ?? '-' }}</div>
                <div><span class="fw-bold">Landmark:</span> {{ $address['landmark'] ?? '-' }}</div>
                <div><span class="fw-bold">City:</span> {{ $address['city'][0]['name'] ?? '-' }}</div>
                <div><span class="fw-bold">State:</span> {{ $address['state'][0]['name'] ?? '-' }}</div>
                <div><span class="fw-bold">Country:</span> {{ $address['country'][0]['name'] ?? '-' }}</div>
                <div><span class="fw-bold">Zipcode:</span> {{ $address['zipcode'] ?? '-' }}</div>
            </div>
        @else
            <span class="text-muted">No Address</span>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Products</div>
        @if ($order->orderDetails->count())
            <table class="product-table">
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
                            <td>{{ getCurrency() }}{{ number_format($detail->price * $detail->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                    @php
                        $subtotal = $order->orderDetails->sum(fn($detail) => $detail->price * $detail->quantity);
                        $vat = 0;
                        $platformFee = 0;
                        $discountAmount = 0;
                        foreach ($order->orderDetails as $detail) {
                            $vat += ($detail->price * $detail->quantity * $order->vat) / 100;
                            $platformFee += ($detail->price * $detail->quantity * $order->platform_fee) / 100;
                        }
                        $shipping = $order->shipping_cost ?? 0;
                        $additionCharges = $order->addition_charges ?? 0;

                        $grandTotal = $subtotal;

                        // Prefer a related coupon model if available, otherwise fall back to cart-stored coupon fields
                        if (!empty($order->coupon)) {
                            $coupon = $order->coupon;

                            $meetsMinPurchase =
                                empty($coupon->min_purchase_price) || $subtotal >= (float) $coupon->min_purchase_price;

                            if ($meetsMinPurchase && !empty($coupon->discount)) {
                                if ($coupon->discount_type == 1) {
                                    // flat
                                    $discountAmount = min((float) $coupon->discount, $subtotal);
                                } else {
                                    // percentage
                                    $discountAmount = ($subtotal * (float) $coupon->discount) / 100;
                                    if (!empty($coupon->upto_price) && $discountAmount > (float) $coupon->upto_price) {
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
                                    $discountAmount = ($subtotal * $order->coupon_discount) / 100;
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

                        $grandTotal = $subtotal + $vat + $platformFee + $shipping + $additionCharges - $discountAmount;
                    @endphp
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Subtotal</td>
                        <td>{{ getCurrency() }}{{ number_format($subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Discount</td>
                        <td>- {{ getCurrency() }}{{ number_format($discountAmount ?? 0, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">VAT ({{ $order->vat }}%)</td>
                        <td>{{ getCurrency() }}{{ number_format($vat, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Platform Fee ({{ $order->platform_fee }}%)</td>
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
                        <td class="fw-bold">{{ getCurrency() }}{{ number_format($grandTotal, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        @else
            <span class="text-muted">No Products</span>
        @endif
    </div>
</body>

</html>
