@extends('layout.app')
@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Feed With Post {{ !empty($details) ? 'Edit' : 'Add' }}</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('admin.feed-with-post.list') }}"
                                    class="text-muted text-hover-primary">Feed With Post</a>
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
                                <form id="addForm" action="{{ route('admin.feed-with-post.add') }}" method="POST"
                                    class="formSubmit fileUpload" enctype="multipart/form-data">
                                    <div class="row pt-2">
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="title" class="label-style">Title<span
                                                                class="asterisk_sign">*</span></label>
                                                        <input type="text" class="form-control" placeholder="Enter Title"
                                                            name="title" id="title">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="user_id" class="label-style">User<span
                                                                class="asterisk_sign">*</span></label>
                                                        <select name="user_id" id="user_id" class="form-select">
                                                            <option value="">--- Select User ---</option>
                                                            @foreach ($users as $user)
                                                                <option value="{{ $user->id }}">{{ $user->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row pt-2">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="description" class="label-style">Description</label>
                                                <textarea class="form-control" name="description" id="description" cols="30" rows="4"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="file" class="label-style">Image/Video<span
                                                class="asterisk_sign">*</span></label>

                                        <div id="dropzone"
                                            style="min-height:200px;border:2px dashed #b5b5c3;border-radius:12px;padding:32px 16px;background:linear-gradient(135deg,#f8f9fa 80%,#e9ecef 100%);width:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;cursor:pointer;text-align:center;transition:border-color .2s,background .2s;">
                                            <span style="color:#7e8299;font-style:italic;font-size:1.1rem;">
                                                Drag & drop image/video files here, or
                                                <span style="color:#0d6efd;text-decoration:underline;cursor:pointer;">click
                                                    to choose</span>
                                            </span>

                                            <input type="file" name="file[]" id="file" style="display:none;"
                                                accept="" multiple>

                                            <div class="preview mt-3" id="preview"
                                                style="min-height:200px;border:none;border-radius:8px;padding:0;background:none;width:100%;display:flex;flex-wrap:wrap;gap:18px;justify-content:flex-start;">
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
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const dropzone = document.getElementById('dropzone');
                const fileInput = document.getElementById('file');
                const preview = document.getElementById('preview');

                // Open file dialog on click of dropzone or its spans
                dropzone.addEventListener('click', function(e) {
                    if (e.target === dropzone || e.target.tagName === 'SPAN') {
                        fileInput.click();
                    }
                });

                // Drag styling
                dropzone.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    dropzone.style.background = 'linear-gradient(135deg,#e9ecef 80%,#f8f9fa 100%)';
                    dropzone.style.borderColor = '#0d6efd';
                });

                dropzone.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    dropzone.style.background = 'linear-gradient(135deg,#f8f9fa 80%,#e9ecef 100%)';
                    dropzone.style.borderColor = '#b5b5c3';
                });

                // Handle drop
                dropzone.addEventListener('drop', function(e) {
                    e.preventDefault();
                    dropzone.style.background = 'linear-gradient(135deg,#f8f9fa 80%,#e9ecef 100%)';
                    dropzone.style.borderColor = '#b5b5c3';

                    // Merge existing files + dropped files into a new FileList via DataTransfer
                    const dt = new DataTransfer();
                    for (const f of fileInput.files) dt.items.add(f);
                    for (const f of e.dataTransfer.files) dt.items.add(f);
                    fileInput.files = dt.files;

                    renderPreviews();
                });

                // On choose files
                fileInput.addEventListener('change', renderPreviews);

                // Remove one file by index using DataTransfer
                function removeFileAt(index) {
                    const dt = new DataTransfer();
                    const files = fileInput.files;
                    for (let i = 0; i < files.length; i++) {
                        if (i !== index) dt.items.add(files[i]);
                    }
                    fileInput.files = dt.files; // replace FileList
                    renderPreviews();
                }

                // Render image/video previews with individual remove buttons
                function renderPreviews() {
                    const files = fileInput.files;
                    if (!files || files.length === 0) return;

                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        const fileType = file.type;

                        const item = document.createElement('div');
                        item.className = 'preview-item position-relative';
                        Object.assign(item.style, {
                            position: 'relative',
                            border: '1.5px solid #e4e6ef',
                            borderRadius: '10px',
                            background: '#fff',
                            boxShadow: '0 2px 8px rgba(0,0,0,0.04)',
                            padding: '12px 12px 8px 12px',
                            width: '180px',
                            minHeight: '180px',
                            display: 'flex',
                            flexDirection: 'column',
                            alignItems: 'center',
                            justifyContent: 'flex-start',
                            overflow: 'hidden',
                            marginRight: '10px',
                            marginBottom: '10px'
                        });

                        // Remove (X) button
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.innerHTML = '&times;';
                        btn.title = 'Remove';
                        Object.assign(btn.style, {
                            position: 'absolute',
                            top: '6px',
                            right: '8px',
                            background: '#fff',
                            border: '1px solid #e4e6ef',
                            borderRadius: '50%',
                            width: '26px',
                            height: '26px',
                            fontSize: '1.2rem',
                            color: '#dc3545',
                            cursor: 'pointer',
                            display: 'flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                            boxShadow: '0 1px 2px rgba(0,0,0,0.06)'
                        });

                        btn.addEventListener('click', function() {
                            item.remove(); // directly remove this preview box
                        });
                        item.appendChild(btn);

                        // Preview media
                        if (fileType.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.className = 'img-fluid';
                                Object.assign(img.style, {
                                    maxHeight: '110px',
                                    width: 'auto',
                                    maxWidth: '100%',
                                    borderRadius: '6px',
                                    marginTop: '18px'
                                });
                                img.alt = `Preview of ${file.name}`;
                                item.appendChild(img);

                                const name = document.createElement('small');
                                name.textContent = file.name;
                                Object.assign(name.style, {
                                    display: 'block',
                                    color: '#7e8299',
                                    fontSize: '0.92rem',
                                    marginTop: '10px',
                                    wordBreak: 'break-word'
                                });
                                item.appendChild(name);
                            };
                            reader.readAsDataURL(file);
                        } else if (fileType.startsWith('video/')) {
                            const vid = document.createElement('video');
                            vid.controls = true;
                            Object.assign(vid.style, {
                                maxHeight: '110px',
                                width: '100%',
                                borderRadius: '6px',
                                marginTop: '18px'
                            });
                            const source = document.createElement('source');
                            source.src = URL.createObjectURL(file);
                            source.type = fileType;
                            vid.appendChild(source);
                            item.appendChild(vid);

                            const name = document.createElement('small');
                            name.textContent = file.name;
                            Object.assign(name.style, {
                                display: 'block',
                                color: '#7e8299',
                                fontSize: '0.92rem',
                                marginTop: '10px',
                                wordBreak: 'break-word'
                            });
                            item.appendChild(name);
                        } else {
                            const p = document.createElement('p');
                            p.textContent = `Unsupported file: ${file.name}`;
                            Object.assign(p.style, {
                                color: '#dc3545',
                                fontSize: '0.92rem',
                                margin: '0',
                                marginTop: '18px'
                            });
                            item.appendChild(p);
                        }

                        preview.appendChild(item);
                    }
                }
            });
        </script>
    @endpush
@endsection
