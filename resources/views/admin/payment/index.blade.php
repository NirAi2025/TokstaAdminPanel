@extends('layout.app')
@section('content')
    <style>
    </style>
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Payment List</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">Payment List</li>
                        </ul>
                    </div>
                    <div class="d-flex align-items-center gap-2 gap-lg-3">
                        <div class="d-flex justify-content-end" data-kt-customer-table-toolbar="base">
                            <form action="{{ route('admin.payment.list') }}" method="GET" id="searchFrm">
                                <div class="input-group">
                                    &nbsp;&nbsp;
                                    <label for="pagination" style="margin: 11px;">Pagination :</label>
                                    <select name="pagination" id="pagination" class="form-control">
                                        <option value="25" {{ Request::get('pagination') == 25 ? 'selected' : '' }}>25
                                        </option>
                                        <option value="50" {{ Request::get('pagination') == 50 ? 'selected' : '' }}>50
                                        </option>
                                        <option value="75" {{ Request::get('pagination') == 75 ? 'selected' : '' }}>75
                                        </option>
                                        <option value="100" {{ Request::get('pagination') == 100 ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                    <input style="min-width: 250px;" type="text" class="form-control"
                                        placeholder="Search User" aria-label="Search User" aria-describedby="button-search"
                                        id="search" name="search" value="{{ Request::get('search') ?? '' }}">
                                    <input style="min-width: 200px;" type="text" class="form-control" id="daterange"
                                        name="daterange" value="{{ $startDate }} - {{ $endDate }}" />
                                    <button class="btn btn-primary searchBtn" type="submit"
                                        id="button-search">Search</button>
                                </div>
                            </form>
                            &nbsp;&nbsp;
                            <button type="button" class="btn btn-info goTo"
                                data-action="{{ route('admin.payment.list') }}">Reset</button>
                        </div>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <div class="card">
                        <div class="table-responsive card-body pt-0">
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th>Sl No</th>
                                        <th>Student</th>
                                        <th>Transaction Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th class="text-end min-w-70px" style="width: 270px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    @forelse ($details as $detail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $detail->user?->name ?? 'N/A' }}<br>
                                                @if ($detail->user?->mobile_number)
                                                    <i class="fa-solid fa-phone"></i> :
                                                    +{{ $detail->user?->phone_code ?? '91' }}
                                                    {{ $detail->user?->mobile_number }}
                                                @endif
                                                <i class="fa-solid fa-envelope"></i> :
                                                {{ $detail->user?->email ?? 'N/A' }}
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($detail->created_at)->format('jS M Y h:i a') ?? 'N/A' }}
                                            </td>
                                            <td>{{ getCurrency() }}{{ $detail->amount ?? 'N/A' }}</td>
                                            <td>
                                                @switch($detail->status)
                                                    @case(2)
                                                        Paid
                                                    @break

                                                    @case(3)
                                                        Failed
                                                    @break

                                                    @case(4)
                                                        Cancelled
                                                    @break

                                                    @case(5)
                                                        Refunded
                                                    @break

                                                    @default
                                                        Pending
                                                @endswitch
                                            </td>
                                            <td>
                                                <a target="_blank"
                                                    href="{{ route('admin.order.details', $detail->order->uuid) }}"
                                                    class="btn btn-sm btn-light btn-active-info">Order Details <i
                                                        class="fa-solid fa-arrow-right"></i></a>
                                                <a target="_blank"
                                                    href="{{ route('admin.payment.details', $detail->uuid) }}"
                                                    class="btn btn-sm btn-light btn-active-primary">View Details <i
                                                        class="fa-solid fa-arrow-right"></i></a>
                                            </td>
                                        </tr>
                                        @empty
                                        @endforelse
                                    </tbody>
                                </table>
                                {!! $details->links('pagination::bootstrap-5') !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @push('script')
        <script>
            $(document).on("click", ".searchBtn", function() {
                if ($('#search').val() == '' || $('#daterange').val() == '') {
                    toastr.info("Searching...");
                } else {
                    $('#searchFrm').submit();
                }
            });
            $(document).on("change", "#pagination", function() {
                $('#searchFrm').submit();
            });
            $('input[name="daterange"]').daterangepicker({
                opens: 'left'
            }, function(start, end, label) {
                console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end
                    .format('YYYY-MM-DD'));
            });
        </script>
    @endpush
