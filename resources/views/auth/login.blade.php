<!DOCTYPE html>
<html lang="en">

<head>
    <title>Toksta | Login</title>
    <meta charset="utf-8" />
    <link rel="canonical" href="{{ asset('assets/logo/custom-2.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('assets/media/logos/favicon.png') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/cdn/toastr.css') }}" />
    <script src="{{ asset('assets/js/custom_js/cdn/jquery.min.js') }}"></script>
</head>
@include('layout.partials.loader')

<body id="kt_body" class="app-blank bgi-size-cover bgi-position-center">
    <script>
        document.documentElement.setAttribute("data-bs-theme", "light");
    </script>
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <style>
            body {
                background-image: url({{ asset('assets/media/auth/bg10.jpeg') }});
            }

            [data-bs-theme="dark"] body {
                background-image: url({{ asset('assets/media/auth/bg10-dark.jpeg') }});
            }
        </style>
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <div class="d-flex flex-lg-row-fluid login_left">
                <div class="d-flex flex-column flex-center pb-0 pb-lg-10 p-10 w-100">
                    {{-- <img class="theme-light-show mx-auto mw-100 w-150px w-lg-300px mb-10 mb-lg-20"
                        src="{{ asset('assets/media/auth/agency.png') }}" alt="" />
                    <img class="theme-dark-show mx-auto mw-100 w-150px w-lg-300px mb-10 mb-lg-20"
                        src="{{ asset('assets/media/auth/agency-dark.png') }}" alt="" /> --}}
                    <div class="login-leftcon">
                        <h1 class="fs-2qx fw-bold text-center mb-7">Toksta – Your world. Your shop.</h1>
                        <div class="fs-base text-center fw-semibold">Share, like, shop - all in one app. Rediscover
                            social media and buy what you like
                            directly.
                        </div>

                    </div>
                </div>
            </div>
            <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12">
                <div class="bg-body d-flex flex-column flex-center rounded-4 w-md-600px p-10">
                    <div class="d-flex flex-center flex-column align-items-stretch h-lg-100 w-md-400px">
                        <div class="d-flex flex-center flex-column-fluid pb-15 pb-lg-20">
                            <form class="form w-100 formSubmit" novalidate="novalidate" id="kt_sign_in_form"
                                action="{{ route('admin.login') }}" method="POST">
                                @csrf
                                <div class="login-right">
                                    <div class="text-center mb-11">
                                        <img alt="Logo" src="{{ asset('assets/media/logos/logo.png') }}"
                                            class="h-40px app-sidebar-logo-default" />
                                    </div>
                                    <div class="text-center mb-11">
                                        <h1 class="text-dark fw-bolder mb-3">Sign In</h1>
                                    </div>
                                    <div class="fv-row mb-8">
                                        <input type="text" placeholder="Email" name="email" id="email"
                                            autocomplete="off" class="form-control bg-transparent" />
                                    </div>
                                    <div class="fv-row mb-3">
                                        <div class="input-group">
                                            <input id="password" type="password" placeholder="Password" name="password"
                                                autocomplete="off" class="form-control bg-transparent" />
                                            <button type="button" class="btn btn-dark" id="togglePassword">
                                                <i class="fas fa-eye text-white" id="eyeIcon"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                                        <div></div>
                                        <a href="javascript:void(0)" class="link-primary" data-bs-toggle="modal"
                                            data-bs-target="#forgot_password_form">Forgot Password ?</a>
                                    </div>
                                    <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold ">
                                        <div></div>
                                    </div>
                                    <div class="d-grid mb-10">
                                        <button type="submit" id="kt_sign_in_submit" class="btn btn-dark">
                                            <span class="indicator-label">Sign In</span>
                                            <span class="indicator-progress">Please wait...
                                                <span
                                                    class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- forgot modal start --}}
    <div class="modal fade" id="forgot_password_form" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content rounded">
                <div class="modal-header pb-0 border-0 justify-content-end">
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                    transform="rotate(45 7.41422 6)" fill="currentColor" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <form id="admin_forgot_password_form" class="form formSubmit"
                        action="{{ route('admin.forgot.password') }}" enctype='multipart/form-data'>
                        @csrf
                        <div class="mb-13 text-center">
                            <h1 class="mb-3">Forgot Password</h1>
                            <div class="text-muted fw-semibold fs-5">Enter your email address
                                <a href="javascript:void(0)" class="fw-bold link-primary">Here</a>.
                            </div>
                        </div>
                        <div class="d-flex flex-column mb-8 fv-row">
                            <label class="d-flex align-items-center fs-6 fw-semibold mb-2">
                                <span class="required">Email</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                    title="Please enter your email address here"></i>
                            </label>
                            <input type="text" class="form-control form-control-solid"
                                placeholder="Enter Email Address" name="forgot_email" id="forgot_email" />
                        </div>

                        <div class="text-center pt-4">
                            <button type="reset" id="admin_password_form_cancel" class="btn btn-light me-3"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" id="admin_password_form_submit" class="btn btn-dark">
                                <span class="indicator-label">Send</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="reset_password_form" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content rounded">
                <div class="modal-header pb-0 border-0 justify-content-end">
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                    transform="rotate(45 7.41422 6)" fill="currentColor" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <form id="admin_reset_password_form" class="form formSubmit"
                        action="{{ route('admin.reset.password') }}" enctype='multipart/form-data'>
                        @csrf
                        <input type="hidden" name="reset_token" id="reset_token">
                        <div class="mb-13 text-center">
                            <h1 class="mb-3">Reset Your Password</h1>
                            <div class="text-muted fw-semibold fs-5">Enter your new password
                                <a href="javascript:void(0)" class="fw-bold link-primary">Here</a>.
                            </div>
                        </div>
                        <div class="d-flex flex-column mb-8 fv-row">
                            <label class="d-flex align-items-center fs-6 fw-semibold mb-2">
                                <span class="required">New Password</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                    title="Please enter your new password here"></i>
                            </label>
                            <input type="password" class="form-control form-control-solid"
                                placeholder="Enter New Password" name="new_password" id="new_password" />
                        </div>

                        <div class="d-flex flex-column mb-8 fv-row">
                            <label class="d-flex align-items-center fs-6 fw-semibold mb-2">
                                <span class="required">Confirm Password</span>
                                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                    title="Please enter your confirm password here"></i>
                            </label>
                            <input type="password" class="form-control form-control-solid"
                                placeholder="Enter Confirm Password" name="password_confirmation"
                                id="password_confirmation" />
                        </div>

                        <div class="text-center pt-4">
                            <button type="reset" id="admin_reset_password_form_cancel" class="btn btn-light me-3"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" id="admin_reset_password_form_submit" class="btn btn-dark">
                                <span class="indicator-label">Reset</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- forgot modal end --}}
    <script>
        var baseUrl = "{{ url('/') }}";
        var APP_URL = "{{ json_encode(url('/')) }}";
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>
    <script src="{{ asset('assets/js/toastr.js') }}"></script>
    <script src="{{ asset('assets/js/operations.js') }}"></script>
    <script>
        $(window).on('load', function() {
            $("#preloader").fadeOut(0);
        });
        $(document).ready(function() {
            const linkExpire = "{{ $linkExpire ?? '' }}";
            const token = "{{ $token ?? '' }}";
            $('#reset_token').val(token);
            if (linkExpire == true) {
                swal.fire({
                    text: "Awww !!! Link Expired, Please try again",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, Got it!",
                    customClass: {
                        confirmButton: "btn btn-dark"
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $(location).attr('href', "{{ route('admin.login') }}");
                    }
                })
            } else {
                if (token != '') {
                    $('#reset_password_form').modal('show');
                }
            }
        });

        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fas', 'fa-eye');
                eyeIcon.classList.add('fas', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fas', 'fa-eye-slash');
                eyeIcon.classList.add('fas', 'fa-eye');
            }
        });

        $(window).on('load', function() {
            $("#preloader").fadeOut(0);
        });
    </script>
</body>

</html>
