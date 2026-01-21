@extends('layout.app')
@section('content')
    @php
        $attributes = $attributeCombination['attributes'];
        $combinations = $attributeCombination['combinations'];
    @endphp
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Product Inventory
                        </h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.product.list') }}"
                                    class="text-muted text-hover-primary">Product</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <div class="card">
                        <div class="card-body pt-6">
                            <h3>Attributes Inventory</h3>
                            @if (!empty($attributes))
                                <div class="container pt-2">
                                    <form id="productForm" action="{{ route('admin.product.inventory', $details->uuid) }}"
                                        method="POST" class="formSubmit fileUpload" enctype="multipart/form-data">

                                        <table class="table align-middle table-row-dashed fs-6 gy-5"
                                            id="kt_customers_table">
                                            <thead>
                                                <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                                    <th class="min-w-70px">Sl No</th>
                                                    @forelse ($attributes as $attributeId => $attributeItem)
                                                        <th class="min-w-70px">{{ $attributeItem ?? 'N/A' }}</th>
                                                    @empty
                                                        <th class="min-w-70px">No Data Found</th>
                                                    @endforelse
                                                    <th class="min-w-150px">Name</th>
                                                    <th class="min-w-70px">Quantity</th>
                                                    <th class="min-w-70px">SKU</th>
                                                    <th class="min-w-70px">Price</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fw-semibold text-gray-600">
                                                @forelse ($combinations as $key => $combination)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}.</td>
                                                        @forelse ($combination as $combinationKey => $combinationItem)
                                                            <td>{{ $combinationItem }}</td>
                                                        @empty
                                                            <td>No Data Found</td>
                                                        @endforelse
                                                        <td>
                                                            <input type="text" name="name[]" class="form-control"
                                                                placeholder="Enter Name"
                                                                value="{{ $variants[$key]->name ?? $details->title }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="qty[]"
                                                                class="form-control number-only"
                                                                placeholder="Enter Quantity"
                                                                value="{{ $variants[$key]->qty ?? '' }}" maxlength="5">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="sku[]" class="form-control"
                                                                placeholder="Enter Sku"
                                                                value="{{ $variants[$key]->sku ?? '' }}" maxlength="8">
                                                        </td>
                                                        <td>
                                                            <div class="currency-logo ml-3">
                                                                <h5>₹</h5>
                                                                <input type="text" name="price[]"
                                                                    class="form-control number-only"
                                                                    placeholder="Enter Price"
                                                                    value="{{ $variants[$key]->price ?? '' }}">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                        <div class="button add-btn-div-save-style">
                                            <button type="submit" id="submitBtn" class="btn btn-dark">
                                                <span
                                                    class="indicator-label">{{ !empty($details) ? 'Update' : 'Save' }}</span>
                                                <span class="indicator-progress">Please wait...
                                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                </span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @else
                                <div class="text-center">
                                    <h3>No Attribute Found for this product .</h3>
                                    <h6 class="text-muted">Please add some attribute to make variants. To add attribute
                                        please
                                        <a href="{{ route('admin.attribute.list') }}">click here .</a>
                                    </h6>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script src="{{ asset('assets/js/product.js') }}"></script>
    @endpush
@endsection
