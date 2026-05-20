<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px"
    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <div class="app-sidebar-logo px-6 sideHead" id="kt_app_sidebar_logo">
        <a href="javascript:void(0)">
            <h3 class="h-40px app-sidebar-logo-default menu-title text-white" style="margin-left: 93px;">
                <img alt="Logo" src="{{ asset('assets/media/logos/logo.png') }}"
                    class="h-40px app-sidebar-logo-default" />
            </h3>
            <img alt="Logo" src="{{ asset('assets/media/logos/small-logo.png') }}"
                class="h-45px app-sidebar-logo-minimize" style="margin-left: -6px;">
        </a>
        <div id="kt_app_sidebar_toggle"
            class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary body-bg h-30px w-30px position-absolute top-50 start-100 translate-middle rotate"
            data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
            data-kt-toggle-name="app-sidebar-minimize">
            <span class="svg-icon svg-icon-2 rotate-180">
                <i class="fa-sharp fa-solid fa-arrow-right-arrow-left"></i>
            </span>
        </div>
    </div>
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y mb-5"
            data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto"
            data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
            data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
            <div class="menu menu-column menu-rounded menu-sub-indention px-3" id="#kt_app_sidebar_menu"
                data-kt-menu="true" data-kt-menu-expand="false">
                {{-- <div class="menu-item pt-5">
                    <div class="menu-content">
                        <span class="menu-heading fw-bold text-uppercase fs-7">Dashboard</span>
                    </div>
                </div> --}}

                <div class="leftbar-user">
                    <div class="menu-item px-3">
                        <div class="menu-content d-flex align-items-center px-3">
                            <div class="symbol symbol-50px me-5">
                                <img src="{{ auth()->user()->image_path }}" alt="User Image" width="60px;">
                            </div>
                            <div class="d-flex flex-column">
                                <div class="fw-bold d-flex align-items-center fs-5 text-black">
                                    @if (auth()->user()->name)
                                        {{ auth()->user()->name }}
                                    @else
                                        Super Admin
                                    @endif
                                </div>
                                @if (auth()->user()->email != null)
                                    <a href="javascript:void(0)" title="{{ auth()->user()->email }}"
                                        class="fw-semibold text-black text-hover-primary fs-7 fw-bold">{{ Str::limit(auth()->user()->email, 25, $end = '...') }}</a>
                                @else
                                    <a href="javascript:void(0)"
                                        class="fw-semibold text-white text-hover-primary fs-7">Email not available</a>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.dashboard') }}">
                        <span class="menu-link {{ sidebarActive(['admin.dashboard']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-id-card-o" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Dashboard</span>
                        </span>
                    </a>
                </div>

                {{-- <div class="menu-item pt-5">
                    <div class="menu-content">
                        <span class="menu-heading fw-bold text-uppercase fs-7">User</span>
                    </div>
                </div> --}}
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.user.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.user.*']) }}">
                            <span class="menu-icon">
                                <span class="svg-icon svg-icon-2">
                                    <i class="fa fa-user-circle-o" aria-hidden="true"></i>
                                </span>
                            </span>
                            <span class="menu-title">Users</span>
                        </span>
                    </a>
                </div>

                {{-- <div class="menu-item pt-5">
                    <div class="menu-content">
                        <span class="menu-heading fw-bold text-uppercase fs-7">Master</span>
                    </div>
                </div> --}}

                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ sidebarOpen(['admin.category.*', 'admin.banner.*', 'admin.blog.*', 'admin.feature.*', 'admin.news.*', 'admin.cms.*']) }}">
                        <span class="menu-link">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa-solid fa-recycle"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Master</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <div class="menu-sub menu-sub-accordion" style="">
                            <div data-kt-menu-trigger="click" class="menu-item menu-accordion mb-1">
                                <div class="menu-item">
                                    <a href="{{ route('admin.category.list') }}">
                                        <span class="menu-link {{ sidebarActive(['admin.category.*']) }}">
                                            <span class="menu-icon">
                                                <span class="svg-icon svg-icon-2">
                                                    <i class="fa fa-check-square" aria-hidden="true"></i>
                                                </span>
                                            </span>
                                            <span class="menu-title">Category</span>
                                        </span>
                                    </a>
                                    <a href="{{ route('admin.banner.list') }}">
                                        <span class="menu-link {{ sidebarActive(['admin.banner.*']) }}">
                                            <span class="menu-icon">
                                                <span class="svg-icon svg-icon-2">
                                                    <i class="fa fa-picture-o" aria-hidden="true"></i>
                                                </span>
                                            </span>
                                            <span class="menu-title">Banner</span>
                                        </span>
                                    </a>
                                    <a href="{{ route('admin.blog.list') }}">
                                        <span class="menu-link {{ sidebarActive(['admin.blog.*']) }}">
                                            <span class="menu-icon">
                                                <span class="svg-icon svg-icon-2">
                                                    <i class="fa fa-snowflake-o" aria-hidden="true"></i>
                                                </span>
                                            </span>
                                            <span class="menu-title">Blogs</span>
                                        </span>
                                    </a>
                                    <a href="{{ route('admin.feature.list') }}">
                                        <span class="menu-link {{ sidebarActive(['admin.feature.*']) }}">
                                            <span class="menu-icon">
                                                <span class="svg-icon svg-icon-2">
                                                    <i class="fa-regular fa-thumbs-up"></i>
                                                </span>
                                            </span>
                                            <span class="menu-title">Feature</span>
                                        </span>
                                    </a>
                                    <a href="{{ route('admin.news.list') }}">
                                        <span class="menu-link {{ sidebarActive(['admin.news.*']) }}">
                                            <span class="menu-icon">
                                                <span class="svg-icon svg-icon-2">
                                                    <i class="fa-regular fa-newspaper"></i>
                                                </span>
                                            </span>
                                            <span class="menu-title">News</span>
                                        </span>
                                    </a>
                                    <a href="{{ route('admin.cms.list') }}">
                                        <span class="menu-link {{ sidebarActive(['admin.cms.*']) }}">
                                            <span class="menu-icon">
                                                <span class="svg-icon svg-icon-2">
                                                    <i class="fas fa-tasks"></i>
                                                </span>
                                            </span>
                                            <span class="menu-title">CMS</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.product.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.product.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-id-card-o" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Product</span>
                        </span>
                    </a>
                </div>
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.feed-with-post.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.feed-with-post.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-rss" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Feed With Post</span>
                        </span>
                    </a>
                </div>
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.user-like.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.user-like.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Likes</span>
                        </span>
                    </a>
                </div>
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.user-comment.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.user-comment.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-comment" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Comments</span>
                        </span>
                    </a>
                </div>
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.user-share.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.user-share.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-share" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Share</span>
                        </span>
                    </a>
                </div>
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.followers.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.followers.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-users" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Followers</span>
                        </span>
                    </a>
                </div>
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.reel.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.reel.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-video" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Reels</span>
                        </span>
                    </a>
                </div>
                {{--  <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.coupon.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.coupon.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-gift" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Coupon</span>
                        </span>
                    </a>
                </div> --}}
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.order.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.order.list', 'admin.order.details']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-gift" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Order</span>
                        </span>
                    </a>
                </div>
                {{-- <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.order.return') }}">
                        <span class="menu-link {{ sidebarActive(['admin.order.return']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-gift" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Return Order</span>
                        </span>
                    </a>
                </div> --}}

                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.payment.list') }}">
                        <span class="menu-link {{ sidebarActive(['admin.payment.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa fa-gift" aria-hidden="true"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Payment</span>
                        </span>
                    </a>
                </div>

                {{-- <div class="menu-item pt-5">
                    <div class="menu-content">
                        <span class="menu-heading fw-bold text-uppercase fs-7">Role & Permission</span>
                    </div>
                </div> --}}

                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion {{ sidebarOpen(['admin.role.*']) }}">
                        <span class="menu-link">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa-solid fa-paperclip"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Role & Permission</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <div class="menu-sub menu-sub-accordion" style="">
                            <div data-kt-menu-trigger="click" class="menu-item menu-accordion mb-1">
                                <div class="menu-item">
                                    <a href="{{ route('admin.role.list') }}">
                                        <span class="menu-link {{ sidebarActive(['admin.role.list']) }}">
                                            <span class="menu-icon">
                                                <span class="svg-icon svg-icon-2">
                                                    <i class="fa-solid fa-key"></i>
                                                </span>
                                            </span>
                                            <span class="menu-title">Role</span>
                                        </span>
                                    </a>
                                    <a href="{{ route('admin.role.user.list') }}">
                                        <span class="menu-link {{ sidebarActive(['admin.role.user.*']) }}">
                                            <span class="menu-icon">
                                                <span class="svg-icon svg-icon-2">
                                                    <i class="fa-regular fa-user"></i>
                                                </span>
                                            </span>
                                            <span class="menu-title">Admin Users</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention">
                    <a href="{{ route('admin.setting.update') }}">
                        <span class="menu-link {{ sidebarActive(['admin.setting.*']) }}">
                            <span class="menu-icon">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <i class="fa-solid fa-gear"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="menu-title">Setting</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
