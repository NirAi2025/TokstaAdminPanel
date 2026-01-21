<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::controller(AuthController::class)->group(function () {
    Route::post('/verification', 'verification')->name('verification');
    Route::post('/sign-up-with-email', 'signUpWithEmail')->name('signUpWithEmail');
    Route::post('/sign-up-with-mobileno', 'signUpWithPhone')->name('signUpWithPhone');
    Route::post('/sign-up-update-data', 'signUpUpdateData')->name('signUpUpdateData');
    Route::post('/login-with-email', 'loginWithEmail')->name('loginWithEmail');
    Route::post('/social-login', 'socialLogin')->name('social.login');

    Route::post('/login/verification', 'loginVerification')->name('login.verification');
    Route::post('/forgot/password', 'forgotPassword')->name('forgot.password');
    Route::post('/reset-password', 'resetPassword')->name('reset.password');
    Route::post('/change/password', 'changePassword')->name('change.password');

    Route::get('/banner/list', 'bannerList')->name('banner.list');
    Route::get('/blog/list', 'blogList')->name('blog.list');
    Route::post('/category/list', 'categoryList')->name('category.list');
    Route::post('/category/list/which-have-products', 'categoryListWhichHaveProducts')->name('category.list.which-have-products');
    Route::get('/setting', 'setting')->name('setting');
    Route::get('/feature', 'feature')->name('feature');
    Route::get('/cms', 'cms')->name('cms');
    Route::get('/countries', 'countries')->name('countries');
    Route::post('/states', 'states')->name('states');
    Route::post('/cities', 'cities')->name('cities');
});

Route::middleware('auth:api')->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::post('/user/list', 'userList')->name('user.list');
        Route::post('/get-profile', 'profileDetails')->name('get.profile');
        Route::post('/update-profile', 'updateProfile')->name('update.profile');

        Route::post('/my-post', 'myPost')->name('my.post');
        Route::post('/add-edit-post', 'addEditPost')->name('add.edit.post');
        Route::post('/delete-post', 'deletePost')->name('delete.post');
        Route::post('/add-like-in-post', 'addLikeInFeedWithPost')->name('addLikeInFeedWithPost');
        Route::post('/add-comment-in-post', 'addCommentInFeedWithPost')->name('addCommentInFeedWithPost');

        Route::post('/my-reels', 'myReels')->name('my.reels');
        Route::post('/add-edit-reel', 'addEditReel')->name('add.edit.reel');
        Route::post('/delete-reel', 'deleteReel')->name('delete.reel');

        Route::post('/universal-post', 'universalPost')->name('universal.post');
        Route::post('/universal-reels', 'universalReels')->name('universal.reels');
        Route::post('/explore-list', 'exploreList')->name('exploreList');

        Route::any('/my-followers', 'myFollowers')->name('myFollowers');
        Route::post('/follow-unfollow', 'followOrUnfollow')->name('followOrUnfollow');
        Route::post('/follow-request', 'followRequest')->name('followRequest');
        Route::post('/follow-request-action', 'followRequestAction')->name('followRequestAction');

        Route::post('/my-story', 'myStory')->name('myStory');
        Route::post('/my-previous-story', 'myPreviousStory')->name('myPreviousStory');
        Route::post('/global-story', 'globalStory')->name('globalStory');
        Route::post('/add-edit-story', 'addEditStory')->name('addEditStory');
        Route::post('/delete-story', 'deleteStory')->name('deleteStory');

        Route::post('/add-edit-permanent-story', 'addEditPermanentStory')->name('addEditPermanentStory');
        Route::post('/delete-permanent-story', 'deletePermanentStory')->name('deletePermanentStory');

        Route::post('other-profile', 'otherProfile')->name('otherProfile');

        Route::post('/add-edit-product', 'addEditProduct')->name('add.edit.product');
        Route::post('/product/list', 'productList')->name('product.list');

        Route::post('/user/block-unblock', 'blockUnblockUser')->name('user.block-unblock');
        Route::post('/user/report-post', 'reportPost')->name('user.report.post');

        Route::get('/block/list', 'blockList')->name('block.list');
        Route::get('/reported-posts/list', 'reportedPostsList')->name('reported.posts.list');

        Route::get('/wishlist', 'wishlist')->name('wishlist');
        Route::post('/add-to-wishlist', 'addToWishlist')->name('add.to.wishlist');

        Route::post('/add-edit-address', 'addEditAddress')->name('add.edit.address');
        Route::post('/delete-address', 'deleteAddress')->name('delete.address');
        Route::get('/address-list', 'addressList')->name('address.list');

        Route::post('/add-to-cart', 'addEditCart')->name('add.edit.cart');
        Route::get('/cart-list', 'cartList')->name('cart.list');
        Route::post('/delete-cart', 'deleteCart')->name('delete.cart');

        Route::post('/address/attach', 'addressAttach')->name('address.attach');
        Route::post('/place-order', 'placeOrder')->name('place.order');
        Route::post('/order-list', 'orderList')->name('order.list');

        Route::post('/direct-place-order', 'directPlaceOrder')->name('direct.place.order');

        Route::post('/payment-status', 'paymentStatus')->name('payment.status');

        Route::post('/order-cancel', 'orderCancel')->name('order.cancel');
        Route::post('/order-return', 'orderReturn')->name('order.return');

        Route::post('/apply-coupon', 'applyCoupon')->name('apply.coupon');
        Route::post('/remove-coupon', 'removeCoupon')->name('remove.coupon');

        Route::get('/messages', 'getMessages')->name('get.messages');
        Route::post('/messages/send', 'sendMessage')->name('send.message');

        Route::post('link-add-edit', 'linkAddEdit')->name('link.add.edit');

        Route::post('change-privacy', 'changePrivacy')->name('change.privacy');

        Route::post('category/add-edit', 'categoryAddEdit')->name('category.add.edit');
        Route::get('category/delete', 'categoryDelete')->name('category.delete');

        Route::post('/update-payment-methods', 'updatePaymentMethods')->name('update.payment.methods');
        Route::post('/seller-payment-methods', 'getSellerPaymentMethods')->name('seller.payment.methods');
    });
});
