@extends('layout.app')
@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Coupon {{ !empty($details) ? 'Edit' : 'Add' }}</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.coupon.list') }}" class="text-muted text-hover-primary">Coupon</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <div class="card">
                        <div class="card-body pt-6">
                            <div class="container">
                                <form id="editForm" action="{{ route('admin.coupon.edit', $details->uuid) }}" method="POST"
                                    class="formSubmit">
                                    <div class="row pt-2">
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="title" class="label-style">Code<span
                                                                class="asterisk_sign">*</span></label>
                                                        <input type="text" name="code" id="code"
                                                            class="form-control" placeholder="Enter coupon code" value="{{ $details->code ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="start_date" class="label-style">Start Date<span
                                                                class="asterisk_sign">*</span></label>
                                                        <input type="date" class="form-control" name="start_date"
                                                            id="start_date" value="{{ $details->start_date ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="end_date" class="label-style">End Date</label>
                                                        <input type="date" class="form-control" name="end_date"
                                                            id="end_date" value="{{ $details->end_date ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="discount_type" class="label-style">Discount Type<span
                                                                class="asterisk_sign">*</span></label>
                                                        <select name="discount_type" id="discount_type" class="form-select">
                                                            <option value="1" @selected($details->discount_type == 1)>Flat</option>
                                                            <option value="2" @selected($details->discount_type == 2)>Percentage</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="discount" class="label-style">Discount<span
                                                                class="asterisk_sign">*</span></label>
                                                        <input type="text" class="form-control" name="discount"
                                                            id="discount" placeholder="Enter discount"
                                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                            maxlength="5" value="{{ $details->discount ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="upto_price" class="label-style">Upto Price</label>
                                                        <input type="text" class="form-control" name="upto_price"
                                                            id="upto_price" placeholder="Enter upto price" value="{{ $details->upto_price ?? '' }}" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                            maxlength="5">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="min_purchase_price" class="label-style">Min Purchase
                                                            Price</label>
                                                        <input type="text" class="form-control"
                                                            name="min_purchase_price" id="min_purchase_price"
                                                            placeholder="Min purchase price" value="{{ $details->min_purchase_price ?? '' }}" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                            maxlength="5">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="button add-btn-div-save-style">
                                        <button type="submit" id="submitBtn" class="btn btn-dark">
                                            <span class="indicator-label">{{ !empty($details) ? 'Update' : 'Save' }}</span>
                                            <span class="indicator-progress">Please wait...
                                                <span
                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
    @endpush
@endsection
