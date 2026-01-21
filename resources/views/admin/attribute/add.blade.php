@extends('layout.app')
@section('content')
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                        Attribute {{ !empty($details) ? 'Edit' : 'Add' }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.attribute.list') }}" class="text-muted text-hover-primary">Attribute</a>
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
                            <form id="attributeForm" action="{{ route('admin.attribute.add') }}" method="POST" class="formSubmit fileUpload" enctype="multipart/form-data">
                                <input type="hidden" name="id" name="id" value="{{ $details->id ?? null }}">
                                <div class="row pt-2">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="parent_id" class="label-style">Category</label>
                                                    <select class="form-control" name="category_id" id="category_id">
                                                        <option value="">--- Select Category ---</option>
                                                        @forelse ($categories as $category)
                                                        <option value="{{ $category->id ?? 'N/A' }}" {{ !empty($details->category_id) && $details->category_id == $category->id ? 'selected' : '' }}>
                                                            {{ $category->title }}
                                                        </option>
                                                        @empty
                                                        <option value="">No Category Found</option>
                                                        @endforelse
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row pt-4">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name" class="label-style">Name</label>
                                                    <span class="asterisk_sign">*</span>
                                                    <input type="text" class="form-control" placeholder="Enter Name" name="name" id="name" value="{{ $details->name ?? null }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6 pt-8">
                                                <button type="button" class="btn btn-dark addMore">Add Value</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row pt-4">
                                    <div class="appendDiv pt-4">
                                        @if (!empty($details->values))
                                        @forelse ($details->values as $key => $value)
                                        <div class="row pt-2" id="app_{{ $loop->iteration }}">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control" placeholder="Enter Value" name="values[]" id="values" value="{{ $value->value }}">
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <i class="fa fa-trash-o pt-4" aria-hidden="true" onclick="rMdiv('{{ $loop->iteration }}')"></i>
                                            </div>
                                        </div>
                                        @empty
                                        <div class="row pt-2">No Data Found</div>
                                        @endforelse
                                        @endif
                                    </div>
                                </div>

                                <div class="button add-btn-div-save-style">
                                    <button type="submit" id="submitBtn" class="btn btn-dark">
                                        <span class="indicator-label">{{ !empty($details) ? 'Update' : 'Save' }}</span>
                                        <span class="indicator-progress">Please wait...
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
<script src="{{ asset('assets/js/attribute.js') }}"></script>
@endpush
@endsection
