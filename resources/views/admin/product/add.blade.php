@extends('layout.app')
@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Product {{ !empty($details) ? 'Edit' : 'Add' }}</h1>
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
                            <div class="container">
                                <form id="productForm" action="{{ route('admin.product.add') }}" method="POST"
                                    class="formSubmit fileUpload" enctype="multipart/form-data">
                                    <input type="hidden" name="id" name="id" value="{{ $details->id ?? null }}">
                                    <input type="hidden" id="remove_image" name="remove_image">

                                    <div class="row pt-2">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="category_id" class="label-style">Category</label>
                                                <select class="form-control" name="category_id" id="category_id">
                                                    <option value="">--- Select Category ---</option>
                                                    {!! $categoriesOption !!}
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="title" class="label-style">Title</label>
                                                    <span class="asterisk_sign">*</span>
                                                    <input type="text" class="form-control" placeholder="Enter Name"
                                                        name="title" id="title" value="{{ $details->title ?? null }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="sku" class="label-style">SKU</label>
                                                    <span class="asterisk_sign">*</span>
                                                    <input type="text" class="form-control" placeholder="Enter SKU"
                                                        name="sku" id="sku" value="{{ $details->sku ?? null }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row pt-2">
                                        <div class="col-md-6">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="mrp" class="label-style">Mrp</label>
                                                    <span class="asterisk_sign">*</span>
                                                    <input type="text" class="form-control number-only"
                                                        placeholder="Enter Mrp" name="mrp" id="mrp"
                                                        value="{{ $details->mrp ?? null }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="price" class="label-style">Price</label>
                                                    <span class="asterisk_sign">*</span>
                                                    <input type="text" class="form-control number-only"
                                                        placeholder="Enter Price" name="price" id="price"
                                                        value="{{ $details->price ?? null }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row pt-2">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="short_desc" class="label-style">Short Description</label>
                                                <span class="asterisk_sign">*</span>
                                                <textarea class="form-control" name="short_desc" id="short_desc" cols="30" rows="4">{{ $details->short_desc ?? null }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="additional_desc" class="label-style">Additional
                                                    Description</label>
                                                <span class="asterisk_sign">*</span>
                                                <textarea class="form-control" name="additional_desc" id="additional_desc" cols="30" rows="4">{{ $details->additional_desc ?? null }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row pt-2">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="description" class="label-style">Description</label>
                                                <span class="asterisk_sign">*</span>
                                                <textarea class="form-control" name="description" id="description" cols="30" rows="4">{{ $details->description ?? null }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row pt-4">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="file" class="form-label">Product Image</label>
                                            </div>
                                        </div>
                                        <div class="card p-3 text-center border-primary dropzone-area" id="dropzone">
                                            <input type="file" id="imageUpload" class="d-none" multiple
                                                accept="image/*" name="file[]">
                                            <div id="dropzoneText">
                                                <i class="fa fa-cloud-upload fa-3x text-primary mb-2"></i><br>
                                                <span>Drag & drop images here or <a href="javascript:void(0);"
                                                        onclick="document.getElementById('imageUpload').click();">browse</a></span>
                                            </div>
                                            <div id="previewImages" class="d-flex flex-wrap gap-3 mt-3">
                                                @if (!empty($details->images))
                                                    @foreach ($details->images as $item)
                                                        <div id="imgCls_{{ $loop->iteration }}"
                                                            class="position-relative border rounded p-2 bg-light dz-preview dz-image-preview"
                                                            style="width: 120px; height: 120px; overflow: hidden;">

                                                            <img src="{{ $item->image_path }}" alt="Image"
                                                                class="w-100 h-100 rounded" style="object-fit: cover;">

                                                            <button type="button" class="removeImage"
                                                                data-id="{{ $item->id }}"
                                                                onclick="rMdiv('{{ $loop->iteration }}')">
                                                                &times;
                                                            </button>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>

                                        </div>
                                    </div>

                                    <div class="button add-btn-div-save-style">
                                        <button type="submit" id="submitBtn" class="btn btn-dark">
                                            <span
                                                class="indicator-label">{{ !empty($details) ? 'Update' : 'Save' }}</span>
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
        <script src="{{ asset('assets/js/product.js') }}"></script>
        <script>
            const dropzone = document.getElementById('dropzone');
            const input = document.getElementById('imageUpload');
            const preview = document.getElementById('previewImages');

            // Drag events for highlight
            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });
            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('dragover');
            });
            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
                handleFiles(e.dataTransfer.files);
            });
            input.addEventListener('change', (e) => handleFiles(e.target.files));

            function handleFiles(files) {
                Array.from(files).forEach(file => {
                    if (!file.type.startsWith('image/')) return;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const imgContainer = document.createElement('div');
                        imgContainer.className = 'img-container';
                        imgContainer.innerHTML = `
                <img src="${e.target.result}" alt="">
                <span class="removeImage" onclick="this.parentNode.remove()">&times;</span>
            `;
                        preview.appendChild(imgContainer);
                    };
                    reader.readAsDataURL(file);
                });
            }
        </script>
    @endpush
@endsection
