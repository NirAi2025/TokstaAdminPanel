@extends('layout.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white" style="min-height: 45px;">
                    <h3 class="mb-0 pt-4 page-heading">Payment Details</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-3">
                        <dt class="col-sm-4">Order ID</dt>
                        <dd class="col-sm-8">{{ $detail->generated_order_id }}</dd>

                        <dt class="col-sm-4">User</dt>
                        <dd class="col-sm-8">
                            @if($detail->user)
                                <strong>Name:</strong> {{ $detail->user->name ?? '-' }}<br>
                                @if ($detail->user && $detail->user->mobile_number)
                                    <strong>Mobile:</strong> {{ $detail->user->mobile_number }}<br>
                                @endif
                                <strong>Email:</strong> {{ $detail->user->email ?? '-' }}
                            @endif
                        </dd>

                        <dt class="col-sm-4">Amount</dt>
                        <dd class="col-sm-8">{{ getCurrency() }}{{ number_format($detail->amount, 2) }}</dd>

                        <dt class="col-sm-4">Payment Method</dt>
                        <dd class="col-sm-8 text-capitalize">{{ $detail->payment_method ?? '-' }}</dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">
                            @php
                                $statuses = [
                                    1 => ['Pending', 'warning'],
                                    2 => ['Paid', 'success'],
                                    3 => ['Failed', 'danger'],
                                    4 => ['Cancelled', 'secondary'],
                                    5 => ['Refunded', 'info'],
                                    6 => ['Cash on Delivery', 'primary'],
                                ];
                                $status = $statuses[$detail->status] ?? ['Unknown', 'dark'];
                            @endphp
                            <span class="badge bg-{{ $status[1] }}">{{ $status[0] }}</span>
                        </dd>

                        <dt class="col-sm-4">Intent ID</dt>
                        <dd class="col-sm-8">{{ $detail->intent_id ?? '-' }}</dd>

                        <dt class="col-sm-4">Created At</dt>
                        <dd class="col-sm-8">{{ \Carbon\Carbon::parse($detail->created_at)->format('jS M Y h:i a') ?? 'N/A' }}</dd>

                        <dt class="col-sm-4">Updated At</dt>
                        <dd class="col-sm-8">{{ \Carbon\Carbon::parse($detail->updated_at)->format('jS M Y h:i a') ?? 'N/A' }}</dd>
                    </dl>
                    <hr>
                    <h5 class="fw-bold mb-3">Order Token (JSON)</h5>
                    <div class="bg-light border rounded p-3 mb-3" style="font-size: 0.95em; max-height: 300px; overflow:auto;">
                        <pre class="mb-0">{{ json_encode(json_decode($detail->order_token), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                    </div>
                </div>
            </div>
            <div class="text-end">
                <a href="{{ route('admin.order.download.invoice', $detail->order->uuid) }}" class="btn btn-danger btn-sm">
                    Download Payment Invoice
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
