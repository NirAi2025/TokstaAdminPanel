<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BroadcastController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\FeedWithPostController;
use App\Http\Controllers\Admin\FollowersController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReelController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserCommentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserLikeController;
use App\Http\Controllers\Admin\UserShareController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MessageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::as('admin.')->middleware(['translator'])->group(function () {
    Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');
    Route::controller(AuthController::class)->group(function () {
        Route::match(['get', 'post'], 'login', 'login')->name('login');
        Route::match(['get', 'post'], 'logout', 'logout')->name('logout');
        Route::match(['get', 'post'], 'forgot/password', 'forgotPassword')->name('forgot.password');
        Route::match(['get', 'post'], 'reset/password/{token?}', 'resetPassword')->name('reset.password');
        Route::match(['get', 'post'], 'delete-account', 'deleteAccount')->name('delete.account');
        Route::post('notification/read', 'readNotification')->name('read.notification');
    });

    Route::middleware(['auth'])->group(function () {
        Route::controller(AdminController::class)->group(function () {
            Route::get('dashboard', 'dashboard')->name('dashboard');
            Route::post('profile/update', 'profileUpdate')->name('profile.update');
            Route::post('password/update', 'passwordUpdate')->name('password.update');
        });
        Route::controller(RolePermissionController::class)->as('role.')->prefix('role')->group(function () {
            Route::get('list', 'index')->name('list')->can('view-role-permissions');
            Route::post('add', 'roleAdd')->name('add');
            Route::any('permission/{uuid}', 'rolePermission')->name('permission');
            Route::any('user-permission/{uuid}', 'userRolePermission')->name('user.permission');

            Route::any('user/list', 'userList')->name('user.list');
            Route::any('user/add/{uuid?}', 'userAdd')->name('user.add');
        });
        Route::controller(UserController::class)->as('user.')->prefix('user')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
            Route::get('get/cities/{stateID?}', 'getCities')->name('get.cities');
            Route::get('get/states/{countryID?}', 'getStates')->name('get.states');
        });
        Route::controller(BannerController::class)->as('banner.')->prefix('banner')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
        });
        Route::controller(FeatureController::class)->as('feature.')->prefix('feature')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
        });
        Route::controller(NewsController::class)->as('news.')->prefix('news')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
        });
        Route::controller(CmsController::class)->as('cms.')->prefix('cms')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
        });
        Route::controller(CategoryController::class)->as('category.')->prefix('category')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
        });
        Route::controller(AttributeController::class)->as('attribute.')->prefix('attribute')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
        });
        Route::controller(ProductController::class)->as('product.')->prefix('product')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
            Route::any('inventory/{uuid?}', 'productInventory')->name('inventory');
        });
        Route::controller(BlogController::class)->as('blog.')->prefix('blog')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add/{uuid?}', 'add')->name('add');
        });
        Route::controller(SettingController::class)->as('setting.')->prefix('setting')->group(function () {
            Route::any('update', 'index')->name('update');
        });
        Route::controller(NotificationController::class)->as('notification.')->prefix('notification')->group(function () {
            Route::get('list', 'index')->name('list');
        });
        Route::controller(BroadcastController::class)->as('broadcast.')->prefix('broadcast')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('add', 'add')->name('add');
            Route::any('edit/{uuid}', 'add')->name('edit');
            Route::any('send/{uuid?}', 'send')->name('send');
        });
        Route::controller(FeedWithPostController::class)->as('feed-with-post.')->prefix('feed-with-post')->group(function () {
            Route::get('list', 'list')->name('list');
            Route::any('add', 'add')->name('add');
            Route::any('edit/{uuid?}', 'edit')->name('edit');
            Route::any('delete/{id?}', 'delete')->name('delete');
        });
        Route::controller(UserLikeController::class)->as('user-like.')->prefix('user-like')->group(function () {
            Route::get('list', 'list')->name('list');
            Route::any('add', 'add')->name('add');
            Route::post('delete', 'delete')->name('delete');
        });
        Route::controller(UserCommentController::class)->as('user-comment.')->prefix('user-comment')->group(function () {
            Route::get('list', 'list')->name('list');
            Route::any('add', 'add')->name('add');
            Route::any('edit/{uuid?}', 'edit')->name('edit');
        });
        Route::controller(UserShareController::class)->as('user-share.')->prefix('user-share')->group(function () {
            Route::get('list', 'list')->name('list');
            Route::any('add', 'add')->name('add');
            Route::post('delete', 'delete')->name('delete');
        });
        Route::controller(FollowersController::class)->as('followers.')->prefix('followers')->group(function () {
            Route::get('list', 'list')->name('list');
            Route::any('add', 'add')->name('add');
            Route::post('delete', 'delete')->name('delete');
        });
        Route::controller(ReelController::class)->as('reel.')->prefix('reel')->group(function () {
            Route::get('list', 'list')->name('list');
            Route::any('add', 'add')->name('add');
            Route::any('edit/{uuid?}', 'edit')->name('edit');
            Route::any('delete/{id?}', 'delete')->name('delete');
        });
        Route::controller(CouponController::class)->as('coupon.')->prefix('coupon')->group(function () {
            Route::get('list', 'list')->name('list');
            Route::any('add', 'add')->name('add');
            Route::any('edit/{uuid?}', 'edit')->name('edit');
        });
        Route::controller(OrderController::class)->as('order.')->prefix('order')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('details/{uuid?}', 'details')->name('details');
            Route::get('download-invoice/{uuid?}', 'downloadInvoice')->name('download.invoice')->withoutMiddleware('auth');
            Route::post('update-status/{uuid}', 'updateStatus')->name('update.status');
            Route::post('update-return-status/{uuid}', 'updateReturnStatus')->name('update.return.status');

            Route::get('return', 'orderReturn')->name('return');
            Route::post('refund/{uuid}', 'orderRefund')->name('refund');
        });
        Route::controller(PaymentController::class)->as('payment.')->prefix('payment')->group(function () {
            Route::get('list', 'index')->name('list');
            Route::any('details/{uuid?}', 'details')->name('details');
        });

        Route::controller(MessageController::class)->group(function () {
            Route::get('/me', fn (Request $request) => $request->user());
            Route::post('/messages', 'store');
            Route::get('/threads/{user}', 'thread');
            Route::patch('/messages/{message}/read', 'markAsRead');
        });
    });
});
