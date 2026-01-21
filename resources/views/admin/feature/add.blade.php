@extends('layout.app')
@section('content')
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                        Feature {{ !empty($details) ? 'Edit' : 'Add' }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.feature.list') }}" class="text-muted text-hover-primary">Feature</a>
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
                            <form id="featureForm" action="{{ route('admin.feature.add') }}" method="POST" class="formSubmit fileUpload" enctype="multipart/form-data">
                                <input type="hidden" name="id" name="id" value="{{ $details->id ?? null }}">
                                <div class="row pt-2">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="title" class="label-style">Title</label>
                                                    <span class="asterisk_sign">*</span>
                                                    <input type="text" class="form-control" placeholder="Enter Title" name="title" id="title" value="{{ $details->title ?? null }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="icon" class="label-style">Icon</label>
                                                    <span class="asterisk_sign">*</span>
                                                    <input type="text" class="form-control" placeholder="Enter Icon" name="icon" id="icon" value="{{ $details->icon ?? null }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row pt-4">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="description" class="label-style">Short Description</label>
                                            <textarea class="form-control" name="description" id="description" cols="30" rows="4">{{ $details->description ?? null }}</textarea>
                                        </div>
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
@endpush
@endsection
