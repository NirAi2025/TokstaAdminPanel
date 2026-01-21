@extends('layout.app')

@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Order List</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">Order</li>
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
                                        <th>Proof</th>
                                        <th>Address</th>
                                        <th>Status</th>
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
                                                @if ($order->payment_proof)
                                                    <a href="javascript:void(0)"
                                                        onclick="showPaymentProof('{{ asset('storage/' . $order->payment_proof) }}')"
                                                        class="text-primary text-hover-primary">View</a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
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
                                                            0 => 'Order Pending',
                                                            1 => 'Order Placed',
                                                            2 => 'Order Shipped',
                                                            3 => 'Order Delivered',
                                                            4 => 'Order Cancelled',
                                                            // 5 => 'Order Returned',
                                                        ];
                                                    @endphp
                                                    @foreach ($orderStatuses as $key => $label)
                                                        <option value="{{ $key }}"
                                                            {{ $order->order_status == $key ? 'selected' : '' }}>
                                                            {{ $label }}</option>
                                                    @endforeach
                                                </select>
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
                                                    <div class="menu-item px-3">
                                                        <a href="javascript:void(0)" data-table="news"
                                                            data-uuid="{{ $order->uuid }}"
                                                            class="menu-link px-3 custom-data-table deleteData"
                                                            data-kt-customer-table-filter="delete_row">Delete</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-md-12">
                                    {{ $details->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Proof Modal -->
    <div class="modal fade" id="paymentProofModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Payment Proof</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-0" style="overflow: hidden; background: #f5f5f5;">
                    <div id="imageContainer" style="overflow: auto; max-height: 80vh; cursor: zoom-in;">
                        <img id="paymentProofImage" src="" alt="Payment Proof"
                            style="width: 100%; transition: transform 0.3s ease;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script>
            let isZoomed = false;

            function showPaymentProof(src) {
                const modalElement = document.getElementById('paymentProofModal');
                const modal = new bootstrap.Modal(modalElement);
                const img = document.getElementById('paymentProofImage');
                const container = document.getElementById('imageContainer');

                img.src = src;
                img.style.transform = 'scale(1)';
                container.style.cursor = 'zoom-in';
                isZoomed = false;

                modal.show();
            }

            document.getElementById('imageContainer').addEventListener('click', function() {
                const img = document.getElementById('paymentProofImage');
                const container = document.getElementById('imageContainer');

                if (isZoomed) {
                    img.style.transform = 'scale(1)';
                    container.style.cursor = 'zoom-in';
                    isZoomed = false;
                } else {
                    img.style.transform = 'scale(2.5)';
                    container.style.cursor = 'zoom-out';
                    isZoomed = true;
                }
            });

            function updateOrderStatus(select, uuid) {
                const status = select.value;
                fetch(`/admin/order/update-status/${uuid}`, {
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
                            toastr.success(data.message);
                        } else {
                            toastr.error(data.message); // Use server message which is translated
                        }
                    })
                    .catch(() => {
                        toastr.error(
                            '{{ translateContent('An error occurred while updating status.', session('locale', config('app.locale'))) }}'
                        );
                    });
            }
        </script>
    @endpush
@endsection
