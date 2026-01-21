@extends('layout.app')

@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Return Order List</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">Return Order</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <div class="card">
                        <div class="card-body pt-0">
                            <table class="table align-middle table-row-dashed fs-6 gy-5 dataTable" id="kt_customers_table">
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th>Sl No</th>
                                        <th>Customer Name</th>
                                        <th>Products</th>
                                        <th>Total Amount</th>
                                        <th>Payment</th>
                                        <th>Address</th>
                                        <th>Return Status</th>
                                        <th>Order Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    @foreach ($details as $order)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $order->user->name ?? '' }}</td>
                                            <td>
                                                @if ($order->orderDetails->count())
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach ($order->orderDetails as $detail)
                                                            <li class="mb-1">
                                                                <span
                                                                    class="fw-bold">{{ $detail->product->title ?? 'N/A' }}</span>
                                                                <span
                                                                    class="badge bg-primary ms-2">{{ $detail->quantity }}</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <span class="text-muted">No Products</span>
                                                @endif
                                            </td>
                                            <td>{{ getCurrency() }}{{ calculateTotalAmountOrder($order) }}</td>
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
                                                {{ $statuses[$order->payment?->status] ?? 'Not Paid' }}<br>
                                                Using: {{ $order->payment_method ?? 'COD' }}</td>
                                            <td>
                                                @php
                                                    $address = json_decode($order->addresses, true);
                                                @endphp
                                                @if ($address)
                                                    <div class="border rounded p-2 bg-light">
                                                        <div class="mb-1">
                                                            <span class="fw-bold">Street:</span>
                                                            {{ $address['street'] ?? '-' }}
                                                        </div>
                                                        <div class="mb-1">
                                                            <span class="fw-bold">Landmark:</span>
                                                            {{ $address['landmark'] ?? '-' }}
                                                        </div>
                                                        <div class="mb-1">
                                                            <span class="fw-bold">City:</span>
                                                            {{ $address['city'][0]['name'] ?? '-' }}
                                                        </div>
                                                        <div class="mb-1">
                                                            <span class="fw-bold">State:</span>
                                                            {{ $address['state'][0]['name'] ?? '-' }}
                                                        </div>
                                                        <div class="mb-1">
                                                            <span class="fw-bold">Country:</span>
                                                            {{ $address['country'][0]['name'] ?? '-' }}
                                                        </div>
                                                        <div>
                                                            <span class="fw-bold">Zipcode:</span>
                                                            {{ $address['zipcode'] ?? '-' }}
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">No Address</span>
                                                @endif
                                            </td>
                                            <td>
                                                <select name="status" class="form-select form-select-sm"
                                                    onchange="updateOrderStatus(this, '{{ $order->uuid }}')">
                                                    @php
                                                        $orderStatuses = [
                                                            1 => 'Return Requested',
                                                            2 => 'Return Approved',
                                                            3 => 'Return Rejected',
                                                        ];
                                                    @endphp
                                                    @foreach ($orderStatuses as $key => $label)
                                                        <option value="{{ $key }}"
                                                            {{ $order->return_status == $key ? 'selected' : '' }}>
                                                            {{ $label }}</option>
                                                    @endforeach

                                                </select>
                                                @if ($order->return_status == 2)
                                                    @if (empty($order->payment->refund_token))
                                                        <button type="button" class="btn btn-primary btn-sm mt-4"
                                                            onclick="refundOrder('{{ $order->uuid }}')">Refund
                                                            Amount</button>
                                                    @else
                                                        <span class="badge badge-success mt-4">Refunded</span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('jS F Y') }}</td>
                                            <td class="text-end">
                                                <a href="javascript:void(0)"
                                                    class="btn btn-sm btn-light btn-active-light-primary"
                                                    data-kt-menu-trigger="click"
                                                    data-kt-menu-placement="bottom-end">Actions</a>
                                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                                                    data-kt-menu="true">
                                                    <div class="menu-item px-3">
                                                        <a class="menu-link px-3"
                                                            href="{{ route('admin.order.details', $order->uuid) }}">View</a>
                                                    </div>
                                                    {{-- <div class="menu-item px-3">
                                                        <a href="javascript:void(0)" data-table="news"
                                                            data-uuid="{{ $order->uuid }}"
                                                            class="menu-link px-3 custom-data-table deleteData"
                                                            data-kt-customer-table-filter="delete_row">Delete</a>
                                                    </div> --}}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            function updateOrderStatus(select, uuid) {
                const status = select.value;
                fetch(`/admin/order/update-return-status/${uuid}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            status
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            toastr.success('Order status updated successfully.');
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            toastr.error('Failed to update order status.');
                        }
                    })
                    .catch(() => {
                        toastr.error('An error occurred while updating status.');
                    });
            }

            function refundOrder(uuid) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you want to refund this order?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, refund it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/admin/order/refund/${uuid}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    toastr.success('Order refunded successfully.');
                                    setTimeout(() => {
                                        location.reload();
                                    }, 1500);
                                } else {
                                    toastr.error(data.message || 'Failed to refund order.');
                                }
                            })
                            .catch(() => {
                                toastr.error('An error occurred while processing the refund.');
                            });
                    }
                });
            }
        </script>
    @endpush
@endsection
