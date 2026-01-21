<?php

namespace App\Http\Controllers\Ajax;

use App\Models\Product;
use App\Models\ProductImage;
use bg;
use App\Models\Cms;
use App\Models\News;
use App\Models\User;
use App\Models\Banner;
use App\Models\Feature;
use App\Models\Category;
use App\Models\Attribute;
use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Models\Coupon;
use App\Models\FeedWithPost;
use App\Models\Reel;
use App\Models\Request as ModelsRequest;
use App\Models\UserComment;

class AjaxController extends BaseController
{
    public function deleteData(Request $request)
    {
        // dd(1);
        if ($request->ajax()) {
            $table = $request->find;
            switch ($table) {
                case 'users':
                    $id = uuidtoid($request->uuid, $table);
                    $data = User::find($id);
                    $data->delete();
                    $message = 'User Deleted';
                    break;
                case 'banners':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Banner::find($id);
                    $data->delete();
                    $message = 'Banner Deleted';
                    break;
                case 'news':
                    $id = uuidtoid($request->uuid, $table);
                    $data = News::find($id);
                    $data->delete();
                    $message = 'News Deleted';
                    break;
                case 'cms':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Cms::find($id);
                    $data->delete();
                    $message = 'Cms Deleted';
                    break;
                case 'categories':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Category::find($id);
                    $data->delete();
                    $message = 'Category Deleted';
                    break;
                case 'attributes':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Attribute::find($id);
                    $data->delete();
                    $message = 'Attribute Deleted';
                    break;
                case 'products':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Product::find($id);
                    $data->delete();
                    $message = 'Product Deleted';
                    break;
                case 'product_images':
                    $id = $request->uuid;
                    $data = ProductImage::find($id);
                    $data->delete();
                    $message = 'Product Images Deleted';
                    break;
                case 'feed_with_posts':
                    $id = uuidtoid($request->uuid, $table);
                    $data = FeedWithPost::find($id);
                    $data->delete();
                    $message = 'Data Deleted';
                    break;
                case 'user_comments':
                    $id = uuidtoid($request->uuid, $table);
                    $data = UserComment::find($id);
                    $data->delete();
                    $message = 'Comment Deleted';
                    break;
                case 'reels':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Reel::find($id);
                    $data->delete();
                    $message = 'Comment Deleted';
                    break;
                case 'coupons':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Coupon::find($id);
                    $data->delete();
                    $message = 'Coupon Deleted';
                    break;
            }
            if ($data) {
                return $this->responseJson(true, 200, $message);
            } else {
                return $this->responseJson(false, 200, 'Something Went Wrong');
            }
        } else {
            abort(403);
        }
    }
    public function statusChange(Request $request)
    {
        // dd(1);
        if ($request->ajax()) {
            $table = $request->find;
            $message = 'Status changed successfully';
            switch ($table) {
                case 'users':
                    $id = uuidtoid($request->uuid, $table);
                    $data = User::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'banners':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Banner::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'features':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Feature::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'cms':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Cms::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'news':
                    $id = uuidtoid($request->uuid, $table);
                    $data = News::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'categories':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Category::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'attributes':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Attribute::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'products':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Product::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'feed_with_posts':
                    $id = uuidtoid($request->uuid, $table);
                    $data = FeedWithPost::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'reels':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Reel::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
                case 'coupons':
                    $id = uuidtoid($request->uuid, $table);
                    $data = Coupon::find($id);
                    $data->update(['is_active' => $request->status]);
                    break;
            }
            if ($data) {
                return $this->responseJson(true, 200, $message);
            } else {
                return $this->responseJson(false, 200, 'Something Went Wrong');
            }
        } else {
            abort(403);
        }
    }
}
