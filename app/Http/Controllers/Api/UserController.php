<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Http\Resources\Api\Auth\ProductCollection;
use App\Http\Resources\Api\User\CartResource;
use App\Http\Resources\Api\User\MessageCollection;
use App\Http\Resources\Api\User\MyPostResource;
use App\Http\Resources\Api\User\MyReelResource;
use App\Http\Resources\Api\User\OrderResource;
use App\Http\Resources\Api\User\ProfileCollection;
use App\Http\Resources\Api\User\StoryResource;
use App\Http\Resources\Api\User\UserAddressResource;
use App\Models\Cart;
use App\Models\CartDetail;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\FeedWithPost;
use App\Models\FeedWithPostMedia;
use App\Models\FollowRequest;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\PermanentStory;
use App\Models\PermanentStoryMedia;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Reel;
use App\Models\ReelMedia;
use App\Models\Setting;
use App\Models\Story;
use App\Models\StoryMedia;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\UserComment;
use App\Models\UserLink;
use App\Traits\CommonFunction;
use App\Traits\NotificationTrait;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class UserController extends BaseController
{
    use CommonFunction;
    use NotificationTrait;
    use UploadAble;

    public function logout(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            $tokenDeleted = $request->user()->currentAccessToken()->delete();
            if ($tokenDeleted) {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'You have been successfully logged out!';
            } else {
                $status = false;
                $code = 500;
                $response = [];
                $message = 'Something went wrong';
            }
        } else {
            $status = false;
            $code = 401;
            $response = [];
            $message = 'User not authenticated';
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function userList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_type' => 'required',
            'search' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        // dd($userFound->toArray());

        $blockIds = DB::table('user_block')
            ->where('user_id', Auth::id())
            ->pluck('blocked_id')
            ->toArray();
        $query = User::whereNotIn('id', $blockIds)->where(['user_type' => $request->user_type, 'is_approve' => 1, 'is_blocked' => 0, 'is_active' => 1])->whereNotIn('id', [Auth::user()->id]);

        if ($request->has('search')) {
            $query = $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', '%'.$request->search.'%');
            });
        }
        if ($request->is_verified != '') {
            $query = $query->where('is_verified', (int) $request->is_verified);
        }
        if (! empty($request->state)) {
            $query = $query->where('state', $request->state);
        }
        if (! empty($request->city)) {
            $query = $query->where('city', $request->city);
        }

        $userDetails = $query->get();

        if (is_null($userDetails->toArray())) {
            $status = false;
            $code = 200;
            $response = [];
            $message = 'No Data Found';

            return $this->responseJson($status, $code, $message, $response);
        }

        if ($userDetails) {
            $status = true;
            $code = 200;
            $response = ProfileCollection::collection($userDetails);
            $message = 'User Found';

            return $this->responseJson($status, $code, $message, $response);
        } else {
            $status = false;
            $code = 422;
            $response = [];
            $message = 'Something went wrong.';

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function profileDetails(Request $request)
    {
        try {
            $userDetails = Auth::user();
            if ($userDetails) {
                $status = true;
                $code = 200;
                $response = new ProfileCollection($userDetails);
                $message = 'Data Found';

                return $this->responseJson($status, $code, $message, $response);
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';

                return $this->responseJson($status, $code, $message, $response);
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function updateProfile(Request $request)
    {
        $id = Auth::user()->id;
        $rules = [
            'email' => 'sometimes|email|unique:users,email,'.$id,
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        DB::beginTransaction();
        try {
            $data_to_update = [];

            if (! empty($request->name)) {
                $data_to_update['name'] = $request->name;
            }
            if (! empty($request->email)) {
                $data_to_update['email'] = $request->email;
            }
            if (! empty($request->lat)) {
                $data_to_update['lat'] = $request->lat;
            }
            if (! empty($request->lng)) {
                $data_to_update['lng'] = $request->lng;
            }
            if (! empty($request->mobile_number)) {
                $data_to_update['mobile_number'] = $request->mobile_number;
            }
            if (! empty($request->address)) {
                $data_to_update['address'] = $request->address;
            }
            if (! empty($request->profile_name)) {
                $data_to_update['profile_name'] = $request->profile_name;
            }
            if (! empty($request->bio)) {
                $data_to_update['bio'] = $request->bio;
            }
            if (! empty($request->street)) {
                $data_to_update['street'] = $request->street;
            }
            if (! empty($request->zipcode)) {
                $data_to_update['zipcode'] = $request->zipcode;
            }

            if (! empty($request->profile_image)) {
                $image = $request->profile_image;
                $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PROFILE_IMAGE_UPLOAD_PATH'), $fileName, 'public');
                if ($isFileUploaded) {
                    $data_to_update['profile_image'] = $fileName;
                }
            }

            if (! empty($request->post_image)) {
                $image = $request->post_image;
                $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PROFILE_IMAGE_UPLOAD_PATH'), $fileName, 'public');
                if ($isFileUploaded) {
                    $data_to_update['post_image'] = $fileName;
                }
            }

            if (! empty($request->product_image)) {
                $image = $request->product_image;
                $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PROFILE_IMAGE_UPLOAD_PATH'), $fileName, 'public');
                if ($isFileUploaded) {
                    $data_to_update['product_image'] = $fileName;
                }
            }

            $userUpdated = User::where('id', $id)->update($data_to_update);

            if ($userUpdated) {
                DB::commit();
                $userDetails = User::where('id', $id)->first();
                $status = true;
                $code = 200;
                $response = new ProfileCollection($userDetails);
                $message = 'Profile updated successfully';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function myPost(Request $request)
    {
        try {
            $data = FeedWithPost::where('user_id', auth()->user()->id)->latest()->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = MyPostResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function addEditPost(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'uuid'        => 'sometimes|exists:feed_with_posts,uuid',
        //     'title'       => 'required|string',
        //     'description' => 'nullable|string',
        //     // 'file.*'        => $request->uuid ? '' : 'required|array|mimes:jpeg,png,jpg,gif,svg,avi,mpeg,mp4|max:100000',
        // ]);
        $rules = [
            'uuid' => 'sometimes|exists:feed_with_posts,uuid',
            'category_id' => 'nullable|exists:categories,uuid',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
        ];

        if (! $request->filled('uuid')) {
            $rules['file'] = 'required|array';
            $rules['file.*'] = 'mimes:jpeg,png,jpg,gif,svg,avi,mpeg,mp4|max:100000';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'title' => $request->title,
                'description' => $request->description,
                'user_id' => auth()->user()->id,
                'category_id' => $request->category_id ? uuidtoid($request->category_id, 'categories') : null,
            ];
            $isCreated = FeedWithPost::updateOrCreate(['uuid' => $request->uuid], $postData);
            if (! empty($request->file)) {
                foreach ($request->file as $image) {
                    $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                    $isFileUploaded = $this->uploadOne($image, config('constants.SITE_FEED_POST_UPLOAD_PATH'), $fileName, 'public');
                    if ($isFileUploaded) {
                        FeedWithPostMedia::create([
                            'feed_with_post_id' => $isCreated->id,
                            'file' => $fileName,
                        ]);
                    }
                }
            }
            if ($isCreated) {
                DB::commit();
                $message = $request->uuid ? 'Data updated successfully' : 'Data added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function deletePost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uuid' => 'required|exists:feed_with_posts,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $post = FeedWithPost::where('uuid', $request->uuid)->where('user_id', auth()->user()->id)->first();
            if (! $post) {
                return $this->responseJson(false, 404, 'Post not found or you are not authorized to delete this post.', []);
            }
            // $medias = FeedWithPostMedia::where('feed_with_post_id', $post->id)->get();
            // foreach ($medias as $media) {
            //     $this->deleteOne($media->file, config('constants.SITE_FEED_POST_UPLOAD_PATH'), 'public');
            //     $media->delete();
            // }
            $post->delete();
            DB::commit();

            return $this->responseJson(true, 200, 'Post deleted successfully.', []);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function addLikeInFeedWithPost(Request $request)
    {
        $request->validate([
            'post_uuid' => 'required|string|exists:feed_with_posts,uuid',
        ]);
        $feedWithPost = FeedWithPost::where('uuid', $request->post_uuid)->first();
        if (! $feedWithPost) {
            return $this->responseJson(false, 404, 'Post not found.', []);
        }
        $user = auth()->user();
        $data = [
            'feed_with_post_id' => $feedWithPost->id,
        ];
        try {
            DB::beginTransaction();
            $likeExists = $user->userLikes()->where('feed_with_post_id', $feedWithPost->id)->exists();
            if ($likeExists) {
                $user->userLikes()->detach($data);
                $message = 'Like removed successfully.';
                $isLiked = false;
            } else {
                $user->userLikes()->attach($data);
                $message = 'Like added successfully.';
                $isLiked = true;
            }
            $feedWithPost->fresh();
            $likeCount = $feedWithPost->likes()->count();
            DB::commit();

            return $this->responseJson(true, 200, $message, [
                'liked' => $isLiked,
                'like_count' => $likeCount,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function addCommentInFeedWithPost(Request $request)
    {
        $request->validate([
            'uuid' => 'sometimes|exists:user_comments,uuid',
            'post_uuid' => 'required|string|exists:feed_with_posts,uuid',
            'parent_uuid' => 'sometimes|exists:user_comments,uuid',
            'comment' => 'required|string',
        ]);
        $feedWithPost = FeedWithPost::where('uuid', $request->post_uuid)->first();
        if (! $feedWithPost) {
            return $this->responseJson(false, 404, 'Post not found.', []);
        }
        $data = [
            'feed_with_post_id' => $feedWithPost->id,
            'comment' => $request->comment,
            'user_id' => auth()->user()->id,
            'parent_id' => $request->parent_uuid ? uuidtoid($request->parent_uuid, 'user_comments') : null,
            'comment_type' => 1,
        ];
        try {
            DB::beginTransaction();
            $isCreated = UserComment::updateOrCreate([
                'uuid' => $request->uuid,
            ], $data);
            if ($isCreated) {
                DB::commit();
                $message = $request->uuid ? 'comment updated successfully' : 'comment added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    // #############################################
    public function myReels(Request $request)
    {
        try {
            $data = Reel::where('user_id', auth()->user()->id)->latest()->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = MyReelResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function addEditReel(Request $request)
    {
        $rules = [
            'uuid' => 'sometimes|exists:reels,uuid',
            'title' => 'required|string',
            'description' => 'nullable|string',
        ];

        if (! $request->filled('uuid')) {
            $rules['file'] = 'required|array';
            $rules['file.*'] = 'mimes:jpeg,png,jpg,gif,svg,avi,mpeg,mp4|max:100000';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'title' => $request->title,
                'description' => $request->description,
                'user_id' => auth()->user()->id,
            ];
            $isCreated = Reel::updateOrCreate(['uuid' => $request->uuid], $postData);
            if (! empty($request->file)) {
                foreach ($request->file as $image) {
                    $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                    $isFileUploaded = $this->uploadOne($image, config('constants.SITE_REEL_UPLOAD_PATH'), $fileName, 'public');
                    if ($isFileUploaded) {
                        ReelMedia::create([
                            'reel_id' => $isCreated->id,
                            'file' => $fileName,
                        ]);
                    }
                }
            }
            if ($isCreated) {
                DB::commit();
                $message = $request->uuid ? 'Data updated successfully' : 'Data added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function deleteReel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uuid' => 'required|exists:reels,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $post = Reel::where('uuid', $request->uuid)->where('user_id', auth()->user()->id)->first();
            if (! $post) {
                return $this->responseJson(false, 404, 'Reel not found or you are not authorized to delete this reel.', []);
            }
            $post->delete();
            DB::commit();

            return $this->responseJson(true, 200, 'Ree; deleted successfully.', []);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function universalPost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'nullable|exists:categories,uuid',
            'user_id' => 'nullable|exists:users,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        try {
            $reportedPostIds = DB::table('user_report_post')->where('user_id', auth()->user()->id)->pluck('post_id')->toArray();

            $query = FeedWithPost::whereNotIn('id', $reportedPostIds);
            if ($request->category_id) {
                $category_id = uuidtoid($request->category_id, 'categories');
                $query->where('category_id', $category_id);
            }
            if ($request->user_id) {
                $query->where('user_id', uuidtoid($request->user_id, 'users'));
            }

            $data = $query->latest()->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = MyPostResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function universalReels(Request $request)
    {
        try {
            $data = Reel::inRandomOrder()->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = MyReelResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function exploreList(Request $request)
    {
        try {
            $followedUserIds = auth()->user()->followers()->pluck('id')->toArray();
            $reels = Reel::whereNotIn('user_id', array_merge($followedUserIds, [auth()->user()->id]))
                ->whereHas('user', function ($query) {
                    $query->where('is_active', 1)->whereNull('deleted_at');
                })
                ->inRandomOrder()
                ->get();
            $feedPosts = FeedWithPost::whereNotIn('user_id', array_merge($followedUserIds, [auth()->user()->id]))
                ->whereHas('user', function ($query) {
                    $query->where('is_active', 1)->whereNull('deleted_at');
                })
                ->inRandomOrder()
                ->get();
            $data = $reels->merge($feedPosts);
            $data = $data->shuffle();

            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = MyReelResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function followOrUnfollow(Request $request)
    {
        $rules = [
            'following_id' => 'required|exists:users,uuid',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $followUser = User::where('uuid', $request->following_id)->where('is_active', 1)->first();
            if (! $followUser) {
                return $this->responseJson(false, 404, 'User not found.', []);
            }

            $postData = [
                'follower_id' => auth()->user()->id,
                'following_id' => $followUser->id,
            ];

            if (DB::table('followers')->where('follower_id', $postData['follower_id'])->where('following_id', $postData['following_id'])->exists()) {
                DB::table('followers')->where('follower_id', $postData['follower_id'])->where('following_id', $postData['following_id'])->delete();
                DB::commit();

                return $this->responseJson(true, 200, 'Following removed successfully');
            } else {
                if ($followUser->privacy == 2) {
                    // privacy account
                    FollowRequest::create([
                        'follower_id' => auth()->user()->id,
                        'following_id' => $followUser->id,
                        'status' => 0, // pending
                    ]);
                    DB::commit();

                    return $this->responseJson(true, 200, 'Following request sent successfully');
                } else {
                    // public account
                    $isCreated = DB::table('followers')->insert($postData);
                    if ($isCreated) {
                        DB::commit();

                        return $this->responseJson(true, 200, 'Following added successfully');
                    }
                }
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function followRequest(Request $request)
    {
        try {
            $data = FollowRequest::where('following_id', auth()->user()->id)->where('status', 0)->get();

            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = $data->map(function ($item) {
                    return [
                        'uuid' => idtouuid($item->follower_id, 'users'),
                        'name' => $item->follower?->name,
                        'profile_image' => $item->follower?->image_path,
                    ];
                })->toArray();
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }

            return $this->responseJson($status, $code, $message, $response);

        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function followRequestAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'follower_id' => 'required|exists:users,uuid',
            'status' => 'required|in:1,2',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        try {
            $followUser = User::where('uuid', $request->follower_id)->where('is_active', 1)->first();
            if (! $followUser) {
                return $this->responseJson(false, 404, 'User not found.', []);
            }

            if ($request->status == 1) {
                FollowRequest::where('follower_id', $followUser->id)->where('following_id', auth()->user()->id)->update([
                    'status' => 1,
                ]);

                DB::table('followers')->insert([
                    'follower_id' => $followUser->id,
                    'following_id' => auth()->user()->id,
                ]);
                DB::commit();

                return $this->responseJson(true, 200, 'Following request accepted successfully');
            } else {
                FollowRequest::where('follower_id', $followUser->id)->where('following_id', auth()->user()->id)->delete();
                DB::commit();

                return $this->responseJson(true, 200, 'Following request rejected successfully');
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function myFollowers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:1,2',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        try {
            if ($request->type == 1) {
                $data = auth()->user()->followers()->latest()->get();
            } else {
                $data = auth()->user()->followings()->latest()->get();
            }
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = $data->map(function ($item) {
                    return [
                        'uuid' => $item->uuid,
                        'name' => $item->name,
                        'profile_image' => $item->image_path,
                    ];
                })->toArray();
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    // ####   STORY ####
    public function myStory(Request $request)
    {
        try {
            $data = Story::where('user_id', auth()->user()->id)
                ->where('created_at', '>=', now()->subHours(24))
                ->latest()
                ->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = StoryResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function myPreviousStory(Request $request)
    {
        try {
            $data = Story::where('user_id', auth()->user()->id)
                ->latest()
                ->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = StoryResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function globalStory(Request $request)
    {
        try {
            $followingIds = auth()->user()->followings()->pluck('id')->toArray();

            $data = Story::whereIn('user_id', $followingIds)->orWhere('user_id', auth()->user()->id)
                ->where('created_at', '>=', now()->subHours(24))
                ->latest()
                ->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = StoryResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function addEditStory(Request $request)
    {
        $rules = [
            'uuid' => 'sometimes|exists:stories,uuid',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
        ];

        if (! $request->filled('uuid')) {
            $rules['file'] = 'required|array';
            $rules['file.*'] = 'mimes:jpeg,png,jpg,gif,svg,avi,mpeg,mp4|max:100000';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'title' => $request->title,
                'description' => $request->description,
                'user_id' => auth()->user()->id,
            ];
            $isCreated = Story::updateOrCreate(['uuid' => $request->uuid], $postData);
            if (! empty($request->file)) {
                foreach ($request->file as $image) {
                    $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                    $isFileUploaded = $this->uploadOne($image, config('constants.SITE_STORY_UPLOAD_PATH'), $fileName, 'public');
                    if ($isFileUploaded) {
                        StoryMedia::create([
                            'story_id' => $isCreated->id,
                            'file' => $fileName,
                        ]);
                    }
                }
            }
            if ($isCreated) {
                DB::commit();
                $message = $request->uuid ? 'Data updated successfully' : 'Data added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function otherProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uuid' => 'required|exists:users,uuid',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        try {
            $data = User::where('uuid', $request->uuid)->where('is_active', 1)->first();
            if (! empty($data)) {
                $followRequest = FollowRequest::where('follower_id', auth()->user()->id)->where('following_id', $data->id)->where('status', 0)->first();
                $status = true;
                $code = 200;
                $response = ['profile' => new ProfileCollection($data),
                    'follow_request' => $followRequest ? true : false];
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function addEditProduct(Request $request)
    {
        $rules = [
            'uuid' => 'sometimes|exists:products,uuid',
            'category_id' => 'nullable|exists:categories,id',
            'parent_id' => 'nullable|exists:categories,id',
            'title' => 'required|string',
            'sku' => 'nullable|string',
            'short_desc' => 'nullable|string',
            'description' => 'nullable|string',
            'additional_desc' => 'nullable|string',
            'slug' => 'nullable|string',
            'mrp' => 'nullable|numeric',
            'price' => 'nullable|numeric',
        ];

        if (! $request->filled('uuid')) {
            $rules['file'] = 'required|array';
            $rules['file.*'] = 'mimes:jpeg,png,jpg,gif,svg|max:100000';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'category_id' => $request->category_id,
                'parent_id' => $request->parent_id,
                'title' => $request->title,
                'sku' => $request->sku,
                'short_desc' => $request->short_desc,
                'description' => $request->description,
                'additional_desc' => $request->additional_desc,
                'slug' => $request->slug,
                'mrp' => $request->mrp ?? $request->price,
                'price' => $request->price,
                'user_id' => auth()->user()->id,
            ];
            $isCreated = Product::updateOrCreate(['uuid' => $request->uuid], $postData);
            if (! empty($request->file)) {
                foreach ($request->file as $image) {
                    $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                    $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PRODUCT_UPLOAD_PATH'), $fileName, 'public');
                    if ($isFileUploaded) {
                        ProductImage::create([
                            'product_id' => $isCreated->id,
                            'image' => $fileName,
                        ]);
                    }
                }
            }
            if ($isCreated) {
                DB::commit();
                $message = $request->uuid ? 'Data updated successfully' : 'Data added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function productList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'nullable|exists:products,uuid',
            'user_id' => 'nullable|exists:users,uuid',
            'parent_id' => 'nullable|exists:categories,uuid',
            'category_id' => 'nullable|exists:categories,uuid',
        ]);
        if ($validator->fails()) {
            $status = false;
            $code = 422;
            $response = [];
            $message = $validator->errors()->first();

            return $this->responseJson($status, $code, $message, $response);
        }
        try {
            $productId = $request->product_id ?? null;
            if ($productId) {
                $id = uuidtoid($request->product_id, 'products');
                $product = Product::where(['is_active' => 1, 'id' => $id])->get();
                $returnData = ProductCollection::collection($product);
            } else {
                if ($request->user_id) {
                    $userId = uuidtoid($request->user_id, 'users');
                    $product = Product::where(['is_active' => 1, 'user_id' => $userId]);
                    if ($request->parent_id) {
                        $parentId = uuidtoid($request->parent_id, 'categories');
                        $product->where('parent_id', $parentId);
                    }
                    if ($request->category_id) {
                        $categoryId = uuidtoid($request->category_id, 'categories');
                        $product->where('category_id', $categoryId);
                    }
                    $product = $product->get();
                    $returnData = ProductCollection::collection($product);
                } else {
                    $product = Product::where(['is_active' => 1])->get();
                    $returnData = ProductCollection::collection($product);
                }
            }
            if (! empty($product)) {
                $status = true;
                $code = 200;
                $response = $returnData;
                $message = 'Product List Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function blockUnblockUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'blocked_id' => 'required|exists:users,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        $userId = auth()->user()->id;
        $blockedId = uuidtoid($request->blocked_id, 'users');

        try {
            DB::beginTransaction();

            $blockExists = DB::table('user_block')
                ->where('user_id', $userId)
                ->where('blocked_id', $blockedId)
                ->exists();

            if ($blockExists) {
                DB::table('user_block')
                    ->where('user_id', $userId)
                    ->where('blocked_id', $blockedId)
                    ->delete();
                DB::commit();

                return $this->responseJson(true, 200, 'User unblocked successfully.');
            } else {
                DB::table('user_block')->insert([
                    'user_id' => $userId,
                    'blocked_id' => $blockedId,
                ]);
                DB::commit();

                return $this->responseJson(true, 200, 'User blocked successfully.');
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function blockList(Request $request)
    {
        try {
            $data = auth()->user()->blockedUsers()->latest()->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = $data->map(function ($item) {
                    return [
                        'uuid' => $item->uuid,
                        'name' => $item->name,
                        'profile_image' => $item->image_path,
                    ];
                })->toArray();
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function reportPost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'post_id' => 'required|exists:feed_with_posts,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        $userId = auth()->user()->id;

        try {
            DB::beginTransaction();

            $postId = uuidtoid($request->post_id, 'feed_with_posts');

            // Check if already reported
            $alreadyReported = DB::table('user_report_post')
                ->where('user_id', $userId)
                ->where('post_id', $postId)
                ->exists();

            if ($alreadyReported) {
                DB::table('user_report_post')
                    ->where('user_id', $userId)
                    ->where('post_id', $postId)
                    ->delete();
                DB::commit();

                return $this->responseJson(true, 200, 'Report Un-Reported.');
            }

            DB::table('user_report_post')->insert([
                'user_id' => $userId,
                'post_id' => $postId,
            ]);

            DB::commit();

            return $this->responseJson(true, 200, 'Post reported successfully.');
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function reportedPostsList(Request $request)
    {
        try {
            $reportedPostIds = DB::table('user_report_post')
                ->where('user_id', auth()->user()->id)
                ->pluck('post_id')
                ->toArray();

            $data = FeedWithPost::whereIn('id', $reportedPostIds)
                ->latest()
                ->get();

            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = MyPostResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function addToWishlist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        $userId = auth()->user()->id;

        try {
            DB::beginTransaction();

            $productId = uuidtoid($request->product_id, 'products');

            // Check if already reported
            $alreadyReported = DB::table('user_wishlists')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->exists();

            if ($alreadyReported) {
                DB::table('user_wishlists')
                    ->where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->delete();
                DB::commit();

                return $this->responseJson(true, 200, 'Wishlist Item Removed.');
            }

            DB::table('user_wishlists')->insert([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);

            DB::commit();

            return $this->responseJson(true, 200, 'Product added to wishlist successfully.');
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function wishlist()
    {
        try {
            $reportedProductIds = DB::table('user_wishlists')
                ->where('user_id', auth()->user()->id)
                ->pluck('product_id')
                ->toArray();

            $data = Product::whereIn('id', $reportedProductIds)
                ->latest()
                ->get();

            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = ProductCollection::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function addEditAddress(Request $request)
    {
        $rules = [
            'uuid' => 'sometimes|exists:user_addresses,uuid',
            'landmark' => 'nullable|string',
            'street' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'zipcode' => 'nullable|string',
            'is_primary' => 'nullable|in:0,1',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            if ($request->is_primary == 1) {
                UserAddress::where('user_id', auth()->user()->id)->update(['is_primary' => 0]);
            }
            $postData = [
                'street' => $request->street,
                'landmark' => $request->landmark,
                'city' => $request->city,
                'state' => $request->state,
                'country' => $request->country,
                'zipcode' => $request->zipcode,
                'is_primary' => $request->is_primary ?? 0,
                'user_id' => auth()->user()->id,
            ];
            $isCreated = UserAddress::updateOrCreate(['uuid' => $request->uuid], $postData);
            if ($isCreated) {
                DB::commit();
                $message = $request->uuid ? 'Data updated successfully' : 'Data added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function addressList(Request $request)
    {
        try {
            $data = UserAddress::where('user_id', auth()->user()->id)->latest()->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = UserAddressResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function deleteAddress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uuid' => 'required|exists:user_addresses,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $post = UserAddress::where('uuid', $request->uuid)->where('user_id', auth()->user()->id)->first();
            if (! $post) {
                return $this->responseJson(false, 404, 'Address not found or you are not authorized to delete this address.', []);
            }
            $post->delete();
            DB::commit();

            return $this->responseJson(true, 200, 'Address deleted successfully.', []);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function addEditCart(Request $request)
    {
        $rules = [
            'product_id' => 'required|exists:products,uuid',
            'quantity' => 'required|numeric|min:1',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $settings = Setting::first();
            // dd($settings);
            $product = Product::where('uuid', $request->product_id)->first();
            $dataToStoreInCart = [
                'user_id' => auth()->user()->id,
                'vat' => $settings->vat,
                'shipping_cost' => $settings->shipping,
                'platform_fee' => $settings->platform_fee,
                'addition_charges' => $settings->addition_charges,
            ];
            $isCreated = Cart::updateOrCreate(
                ['user_id' => auth()->user()->id],
                $dataToStoreInCart
            );

            if ($isCreated) {
                $cartItemData = [
                    'cart_id' => $isCreated->id,
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                    'price' => $product->price,
                ];
                CartDetail::updateOrCreate(
                    ['cart_id' => $isCreated->id, 'product_id' => $product->id],
                    $cartItemData
                );
            }

            if ($isCreated) {
                DB::commit();
                $message = 'Product added in cart successfully';
                $cart = Cart::where('user_id', auth()->user()->id)->first();
                $data = new CartResource($cart);

                return $this->responseJson(true, 200, $message, $data);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function cartList()
    {
        try {
            $cart = Cart::where('user_id', auth()->user()->id)->first();
            if (! empty($cart)) {
                $status = true;
                $code = 200;
                $response = new CartResource($cart);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function deleteCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $productId = uuidtoid($request->product_id, 'products');
            $cart = Cart::where('user_id', auth()->user()->id)->first();
            if (! $cart) {
                return $this->responseJson(false, 404, 'Cart not found.', []);
            }
            $cartItem = CartDetail::where('cart_id', $cart->id)->where('product_id', $productId)->first();
            if (! $cartItem) {
                return $this->responseJson(false, 404, 'Product not found in cart.', []);
            }
            $cartItem->delete();
            DB::commit();

            return $this->responseJson(true, 200, 'Product removed from cart successfully.', []);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function addressAttach(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address_id' => 'required|exists:user_addresses,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $addressId = uuidtoid($request->address_id, 'user_addresses');
            $cart = Cart::where('user_id', auth()->user()->id)->first();
            if (! $cart) {
                return $this->responseJson(false, 404, 'Cart not found.', []);
            }
            $address = UserAddress::where('id', $addressId)->where('user_id', auth()->user()->id)->first();
            if (! $address) {
                return $this->responseJson(false, 404, 'Address not found.', []);
            }
            $cart->address_id = $address->id;
            $cart->addresses = json_encode([
                'address_id' => $address->uuid,
                'street' => $address->street,
                'landmark' => $address->landmark,
                'city' => getCityById($address->city),
                'state' => getStateById($address->state),
                'country' => getCountryById($address->country),
                'zipcode' => $address->zipcode,
            ]);
            $cart->save();
            DB::commit();

            return $this->responseJson(true, 200, 'Address attached to cart successfully.', new CartResource($cart));
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    // public function placeOrder(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'payment_method' => 'required|in:cod,stripe',
    //     ]);
    //     if ($validator->fails()) {
    //         return $this->responseJson(false, 422, $validator->errors()->first(), []);
    //     }
    //     DB::beginTransaction();
    //     try {
    //         $cart = Cart::where('user_id', auth()->user()->id)->first();
    //         if (! $cart) {
    //             return $this->responseJson(false, 404, 'Cart not found.', []);
    //         }
    //         if ($cart->cartDetails->isEmpty()) {
    //             return $this->responseJson(false, 400, 'Cart is empty.', []);
    //         }
    //         if (! $cart->address_id) {
    //             return $this->responseJson(false, 400, 'No address attached to cart.', []);
    //         }

    //         $orderId = 'TOKSTA'.date('YmdHis').rand(1000, 9999);

    //         $totalAmount = calculateTotalAmount($cart);
    //         if ($request->payment_method == 'stripe') {
    //             Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

    //             $paymentIntent = PaymentIntent::create([
    //                 'amount' => $totalAmount * 100, // in cents
    //                 'currency' => 'eur', // euro
    //                 'payment_method_types' => ['card'],
    //                 'metadata' => [
    //                     'order_id' => $orderId,
    //                     'user_id' => auth()->id() ?? null,
    //                 ],
    //             ]);

    //             if (! $paymentIntent || ! isset($paymentIntent->id)) {
    //                 return $this->responseJson(false, 500, 'Stripe payment intent creation failed.', []);
    //             } else {
    //                 $order = Order::create([
    //                     'uuid' => \Illuminate\Support\Str::uuid(),
    //                     'payment_method' => $request->payment_method,
    //                     'user_id' => auth()->user()->id,
    //                     'address_id' => $cart->address_id,
    //                     'coupon_id' => $cart->coupon_id,
    //                     'addresses' => $cart->addresses,
    //                     'vat' => $cart->vat,
    //                     'shipping_cost' => $cart->shipping_cost,
    //                     'platform_fee' => $cart->platform_fee,
    //                     'addition_charges' => $cart->addition_charges,
    //                     'coupon_code' => $cart->coupon_code,
    //                     'coupon_discount_type' => $cart->coupon_discount_type,
    //                     'coupon_discount' => $cart->coupon_discount,
    //                     'coupon_discount_upto' => $cart->coupon_discount_upto,
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ]);

    //                 OrderDetail::insert(
    //                     $cart->cartDetails->map(fn ($item) => [
    //                         'uuid' => \Illuminate\Support\Str::uuid(),
    //                         'order_id' => $order->id,
    //                         'product_id' => $item->product_id,
    //                         'quantity' => $item->quantity,
    //                         'price' => $item->price,
    //                         'order_status' => 1,
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                     ])->toArray()
    //                 );

    //                 Payment::create([
    //                     'order_id' => $order->id,
    //                     'generated_order_id' => $orderId,
    //                     'intent_id' => $paymentIntent->id,
    //                     'user_id' => auth()->id() ?? null,
    //                     'order_token' => json_encode($paymentIntent),
    //                     'amount' => $totalAmount,
    //                     'status' => 1,
    //                     'payment_method' => 'stripe',
    //                 ]);
    //             }
    //         } else {
    //             $order = Order::create([
    //                 'uuid' => \Illuminate\Support\Str::uuid(),
    //                 'payment_method' => $request->payment_method,
    //                 'user_id' => auth()->user()->id,
    //                 'address_id' => $cart->address_id,
    //                 'coupon_id' => $cart->coupon_id,
    //                 'addresses' => $cart->addresses,
    //                 'vat' => $cart->vat,
    //                 'shipping_cost' => $cart->shipping_cost,
    //                 'platform_fee' => $cart->platform_fee,
    //                 'addition_charges' => $cart->addition_charges,
    //                 'coupon_code' => $cart->coupon_code,
    //                 'coupon_discount_type' => $cart->coupon_discount_type,
    //                 'coupon_discount' => $cart->coupon_discount,
    //                 'coupon_discount_upto' => $cart->coupon_discount_upto,
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);

    //             OrderDetail::insert(
    //                 $cart->cartDetails->map(fn ($item) => [
    //                     'uuid' => \Illuminate\Support\Str::uuid(),
    //                     'order_id' => $order->id,
    //                     'product_id' => $item->product_id,
    //                     'quantity' => $item->quantity,
    //                     'price' => $item->price,
    //                     'order_status' => 1,
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ])->toArray()
    //             );

    //             Payment::create([
    //                 'order_id' => $order->id,
    //                 'generated_order_id' => $orderId,
    //                 'intent_id' => null,
    //                 'user_id' => auth()->id() ?? null,
    //                 'order_token' => null,
    //                 'amount' => $totalAmount,
    //                 'status' => 6, // 6: Cash on Delivery
    //                 'payment_method' => 'cod',
    //             ]);
    //         }

    //         // Clear the cart
    //         CartDetail::where('cart_id', $cart->id)->delete();
    //         $cart->delete();

    //         DB::commit();

    //         return $this->responseJson(true, 200, 'Order placed successfully.', new OrderResource($order));
    //     } catch (\Throwable $th) {
    //         DB::rollBack();
    //         $status = false;
    //         $code = 500;
    //         $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
    //         $message = config('constants.CATCH_ERROR_MSG');

    //         return $this->responseJson($status, $code, $message, $response);
    //     }
    // }

    public function placeOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|in:bank_transfer,paypal,google_pay',
            'payment_proof' => 'required_if:payment_method,in:bank_transfer,paypal,google_pay|image|max:5120', // Max 5MB
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $cart = Cart::where('user_id', auth()->user()->id)->first();
            if (! $cart) {
                return $this->responseJson(false, 404, 'Cart not found.', []);
            }
            if ($cart->cartDetails->isEmpty()) {
                return $this->responseJson(false, 400, 'Cart is empty.', []);
            }
            if (! $cart->address_id) {
                return $this->responseJson(false, 400, 'No address attached to cart.', []);
            }

            $orderId = 'TOKSTA'.date('YmdHis').rand(1000, 9999);

            $totalAmount = calculateTotalAmount($cart);
            $paymentProofPath = null;

            // Handle Payment Proof Upload
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $fileName = uniqid().'.'.$file->getClientOriginalExtension();
                $paymentProofPath = $file->storeAs('payment_proofs', $fileName, 'public');
            }

            if ($request->payment_method == 'stripe') {
                Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

                $paymentIntent = PaymentIntent::create([
                    'amount' => $totalAmount * 100, // in cents
                    'currency' => 'eur', // euro
                    'payment_method_types' => ['card'],
                    'metadata' => [
                        'order_id' => $orderId,
                        'user_id' => auth()->id() ?? null,
                    ],
                ]);

                if (! $paymentIntent || ! isset($paymentIntent->id)) {
                    return $this->responseJson(false, 500, 'Stripe payment intent creation failed.', []);
                } else {
                    $order = Order::create([
                        'uuid' => \Illuminate\Support\Str::uuid(),
                        'payment_method' => $request->payment_method,
                        'user_id' => auth()->user()->id,
                        'address_id' => $cart->address_id,
                        'coupon_id' => $cart->coupon_id,
                        'addresses' => $cart->addresses,
                        'vat' => $cart->vat,
                        'shipping_cost' => $cart->shipping_cost,
                        'platform_fee' => $cart->platform_fee,
                        'addition_charges' => $cart->addition_charges,
                        'coupon_code' => $cart->coupon_code,
                        'coupon_discount_type' => $cart->coupon_discount_type,
                        'coupon_discount' => $cart->coupon_discount,
                        'coupon_discount_upto' => $cart->coupon_discount_upto,
                        'order_status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    OrderDetail::insert(
                        $cart->cartDetails->map(fn ($item) => [
                            'uuid' => \Illuminate\Support\Str::uuid(),
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                            'order_status' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ])->toArray()
                    );

                    Payment::create([
                        'order_id' => $order->id,
                        'generated_order_id' => $orderId,
                        'intent_id' => $paymentIntent->id,
                        'user_id' => auth()->id() ?? null,
                        'order_token' => json_encode($paymentIntent),
                        'amount' => $totalAmount,
                        'status' => 1,
                        'payment_method' => 'stripe',
                    ]);
                }
            } else {
                // For COD and Manual Payments (Bank Transfer, PayPal, Google Pay)
                $order = Order::create([
                    'uuid' => \Illuminate\Support\Str::uuid(),
                    'payment_method' => $request->payment_method,
                    'payment_proof' => $paymentProofPath, // Store the proof path
                    'user_id' => auth()->user()->id,
                    'address_id' => $cart->address_id,
                    'coupon_id' => $cart->coupon_id,
                    'addresses' => $cart->addresses,
                    'vat' => $cart->vat,
                    'shipping_cost' => $cart->shipping_cost,
                    'platform_fee' => $cart->platform_fee,
                    'addition_charges' => $cart->addition_charges,
                    'coupon_code' => $cart->coupon_code,
                    'coupon_discount_type' => $cart->coupon_discount_type,
                    'coupon_discount' => $cart->coupon_discount,
                    'coupon_discount_upto' => $cart->coupon_discount_upto,
                    'order_status' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                OrderDetail::insert(
                    $cart->cartDetails->map(fn ($item) => [
                        'uuid' => \Illuminate\Support\Str::uuid(),
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'order_status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])->toArray()
                );

                // Determine payment status
                // 1: Pending, 2: Paid, 3: Failed, 4: Cancelled, 6: COD
                $paymentStatus = 1; // Default to Pending for manual verification
                if ($request->payment_method == 'cod') {
                    $paymentStatus = 6;
                }

                Payment::create([
                    'order_id' => $order->id,
                    'generated_order_id' => $orderId,
                    'intent_id' => null,
                    'user_id' => auth()->id() ?? null,
                    'order_token' => null,
                    'amount' => $totalAmount,
                    'status' => $paymentStatus,
                    'payment_method' => $request->payment_method,
                ]);
            }

            // Clear the cart
            CartDetail::where('cart_id', $cart->id)->delete();
            $cart->delete();

            DB::commit();

            return $this->responseJson(true, 200, 'Order placed successfully.', new OrderResource($order));
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function directPlaceOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,uuid',
            'quantity' => 'required|numeric|min:1',
            'payment_method' => 'required|in:bank_transfer,paypal,google_pay',
            'payment_proof' => 'required_if:payment_method,in:bank_transfer,paypal,google_pay|image|max:5120', // Max 5MB
            'address_id' => 'required|exists:user_addresses,uuid',
        ]);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        DB::beginTransaction();
        try {
            $product = Product::where('uuid', $request->product_id)->first();
            $settings = Setting::first();
            $addressId = uuidtoid($request->address_id, 'user_addresses');
            $address = UserAddress::where('id', $addressId)->where('user_id', auth()->user()->id)->first();

            if (! $address) {
                return $this->responseJson(false, 404, 'Address not found.', []);
            }

            // Create fake cart object for calculation
            $fakeCart = new \stdClass;
            $fakeCart->shipping_cost = $settings->shipping;
            $fakeCart->addition_charges = $settings->addition_charges;
            $fakeCart->vat = $settings->vat;
            $fakeCart->platform_fee = $settings->platform_fee;
            $fakeCart->cartDetails = collect([
                (object) [
                    'price' => $product->price,
                    'quantity' => $request->quantity,
                ],
            ]);

            $totalAmount = calculateTotalAmount($fakeCart);
            $orderId = 'TOKSTA'.date('YmdHis').rand(1000, 9999);
            $paymentProofPath = null;

            // Handle Payment Proof Upload
            if ($request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $fileName = uniqid().'.'.$file->getClientOriginalExtension();
                $paymentProofPath = $file->storeAs('payment_proofs', $fileName, 'public');
            }

            $paymentIntent = null;
            if ($request->payment_method == 'stripe') {
                Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
                $paymentIntent = PaymentIntent::create([
                    'amount' => $totalAmount * 100, // in cents
                    'currency' => 'eur', // euro
                    'payment_method_types' => ['card'],
                    'metadata' => [
                        'order_id' => $orderId,
                        'user_id' => auth()->id() ?? null,
                    ],
                ]);

                if (! $paymentIntent || ! isset($paymentIntent->id)) {
                    return $this->responseJson(false, 500, 'Stripe payment intent creation failed.', []);
                }
            }

            $addressJson = json_encode([
                'address_id' => $address->uuid,
                'street' => $address->street,
                'landmark' => $address->landmark,
                'city' => getCityById($address->city),
                'state' => getStateById($address->state),
                'country' => getCountryById($address->country),
                'zipcode' => $address->zipcode,
            ]);

            $order = Order::create([
                'uuid' => \Illuminate\Support\Str::uuid(),
                'payment_method' => $request->payment_method,
                'payment_proof' => $paymentProofPath, // Store the proof path
                'user_id' => auth()->user()->id,
                'address_id' => $address->id,
                'coupon_id' => null,
                'addresses' => $addressJson,
                'vat' => $settings->vat,
                'shipping_cost' => $settings->shipping,
                'platform_fee' => $settings->platform_fee,
                'addition_charges' => $settings->addition_charges,
                'coupon_code' => null,
                'coupon_discount_type' => null,
                'coupon_discount' => 0,
                'coupon_discount_upto' => 0,
                'order_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            OrderDetail::create([
                'uuid' => \Illuminate\Support\Str::uuid(),
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'order_status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($request->payment_method == 'stripe' && $paymentIntent) {
                Payment::create([
                    'order_id' => $order->id,
                    'generated_order_id' => $orderId,
                    'intent_id' => $paymentIntent->id,
                    'user_id' => auth()->id() ?? null,
                    'order_token' => json_encode($paymentIntent),
                    'amount' => $totalAmount,
                    'status' => 1,
                    'payment_method' => 'stripe',
                ]);
            } else {
                // Determine payment status
                // 1: Pending, 2: Paid, 3: Failed, 4: Cancelled, 6: COD
                $paymentStatus = 1; // Default to Pending for manual verification
                if ($request->payment_method == 'cod') {
                    $paymentStatus = 6;
                }

                Payment::create([
                    'order_id' => $order->id,
                    'generated_order_id' => $orderId,
                    'intent_id' => null,
                    'user_id' => auth()->id() ?? null,
                    'order_token' => null,
                    'amount' => $totalAmount,
                    'status' => $paymentStatus,
                    'payment_method' => $request->payment_method,
                ]);
            }

            DB::commit();

            return $this->responseJson(true, 200, 'Order placed successfully.', new OrderResource($order));
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function orderList(Request $request)
    {
        try {
            $data = Order::where('user_id', auth()->user()->id)->latest()->get();
            if (! empty($data) && count($data) > 0) {
                $status = true;
                $code = 200;
                $response = OrderResource::collection($data);
                $message = 'Data Fetched';
            } else {
                $status = true;
                $code = 200;
                $response = [];
                $message = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function paymentStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_id' => 'required|exists:payments,uuid',
            'status' => 'required|in:2,3,4', // 2:Paid, 3:Failed, 4:Cancelled
            'payment_token' => 'required_if:status,2', // Required if status is '2' (Paid)
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();

        $payment = Payment::where('uuid', $request->payment_id)->first();
        try {
            $payment->status = $request->status;
            $payment->payment_token = json_encode($request->payment_token) ?? null;
            $payment->save();

            DB::commit();
            $status = true;
            $code = 200;
            $response = new OrderResource($payment->order);
            $message = 'Payment successfully updated.';
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');
        }

        return $this->responseJson($status, $code, $message, $response);
    }

    public function orderCancel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $orderId = uuidtoid($request->order_id, 'orders');
            $order = Order::where('id', $orderId)->where('user_id', auth()->user()->id)->first();
            if (! $order) {
                return $this->responseJson(false, 404, 'Order not found or you are not authorized to cancel this order.', []);
            }
            if ($order->orderDetails->isEmpty()) {
                return $this->responseJson(false, 400, 'No order details found for this order.', []);
            }
            $order->orderDetails()->update(['order_status' => 4]); // 4: Cancelled

            // refund if order was paid start
            if ($order->payment->status == 2 && $order->payment->payment_method == 'stripe') {
                Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
                $paymentIntentId = $order->payment->intent_id;
                $refund = \Stripe\Refund::create([
                    'payment_intent' => $paymentIntentId,
                ]);
                if ($refund->status != 'succeeded') {
                    return $this->responseJson(false, 500, 'Refund process failed.', []);
                } else {
                    // Update payment status to refunded
                    $order->payment->refund_token = json_encode($refund);
                    $order->payment->save();
                }
            }
            // refund if order was paid

            $order->payment->status = 4; // 4: Cancelled
            $order->payment->save();

            $order->order_status = 4; // 4: Cancelled
            $order->save();

            DB::commit();

            return $this->responseJson(true, 200, 'All pending orders have been cancelled.', []);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function orderReturn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $orderId = uuidtoid($request->order_id, 'orders');
            $order = Order::where('id', $orderId)->where('user_id', auth()->user()->id)->first();
            if (! $order) {
                return $this->responseJson(false, 404, 'Order not found or you are not authorized to return this order.', []);
            }

            $order->return_status = 1; // 1: Return requested
            $order->save();

            DB::commit();

            return $this->responseJson(true, 200, 'All pending orders have been returned.', []);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function applyCoupon(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'coupon_code' => 'required|exists:coupons,code',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $coupon = Coupon::where('code', $request->coupon_code)->first();
            if (! $coupon) {
                return $this->responseJson(false, 404, 'Coupon not found.', []);
            }

            $cart = Cart::where('user_id', auth()->user()->id)->first();
            if (! $cart) {
                return $this->responseJson(false, 404, 'Cart not found.', []);
            }

            $cart->coupon_id = $coupon->id;
            $cart->coupon_code = $coupon->code;
            $cart->coupon_discount_type = $coupon->discount_type;
            $cart->coupon_discount = $coupon->discount;
            $cart->coupon_discount_upto = $coupon->upto_price;
            $cart->save();

            DB::commit();

            return $this->responseJson(true, 200, 'Coupon applied successfully.', new CartResource($cart));
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function removeCoupon(Request $request)
    {
        DB::beginTransaction();
        try {
            $cart = Cart::where('user_id', auth()->user()->id)->first();
            if (! $cart) {
                return $this->responseJson(false, 404, 'Cart not found.', []);
            }

            $cart->coupon_id = null;
            $cart->coupon_code = null;
            $cart->coupon_discount_type = null;
            $cart->coupon_discount = null;
            $cart->coupon_discount_upto = null;
            $cart->save();

            DB::commit();

            return $this->responseJson(true, 200, 'Coupon removed successfully.', new CartResource($cart));
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function getMessages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|string|exists:users,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        $userId = auth()->id();
        $otherId = uuidtoid($request->user_id, 'users'); // $request->user_id;

        $messages = Message::with('sender')->where(function ($query) use ($userId, $otherId) {
            $query->where('sender_id', $userId)->where('receiver_id', $otherId);
        })->orWhere(function ($query) use ($userId, $otherId) {
            $query->where('sender_id', $otherId)->where('receiver_id', $userId);
        })->orderBy('created_at', 'asc')->get();
        // $messages = Message::where(function ($query) use ($userId, $otherId) {
        //     $query->where('sender_id', $userId)->where('receiver_id', $otherId);
        // })->orWhere(function ($query) use ($userId, $otherId) {
        //     $query->where('sender_id', $otherId)->where('receiver_id', $userId);
        // })->orderBy('created_at', 'asc')->get();

        // Mark messages from other user as read
        Message::where('sender_id', $otherId)->where('receiver_id', $userId)->update(['is_read' => true]);

        return response()->json([
            'code' => 200,
            'status' => true,
            'message' => 'Messages fetched successfully',
            // 'data' => $messages,
            'data' => MessageCollection::collection($messages),
        ]);
    }

    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'receiver_id' => 'required|string|exists:users,uuid',
            'message' => 'nullable|string',
            'file' => 'nullable|file|max:51200',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        $filePath = null;
        $fileType = 'none';

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('chat_files', 'public');
            $fileType = $file->getClientOriginalExtension() === 'mp4' || $file->getClientOriginalExtension() === 'mov'
                ? 'video'
                : 'image';
        }

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => uuidtoid($request->receiver_id, 'users'),
            'message' => $request->message,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'url' => $request->url ?? null,
            'uuid' => $request->uuid,
            'type' => $request->type,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Message sent successfully',
            'data' => $message,
        ]);
    }

    public function addEditPermanentStory(Request $request)
    {
        $rules = [
            'uuid' => 'sometimes|exists:permanent_stories,uuid',
            'story_uuid' => 'required|exists:stories,uuid',
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $story = Story::where('uuid', $request->story_uuid)->first();

            $postData = [
                'title' => $story->title,
                'description' => $story->description,
                'user_id' => auth()->user()->id,
            ];
            $isCreated = PermanentStory::updateOrCreate(['uuid' => $request->uuid], $postData);

            if ($isCreated) {
                $storyMedia = StoryMedia::where('story_id', $story->id)->get();
                foreach ($storyMedia as $media) {
                    $mediaData = [
                        'permanent_story_id' => isset($request->uuid) ? uuidtoid($request->uuid, 'permanent_stories') : $isCreated->id,
                        'file' => $media->file,
                    ];
                    PermanentStoryMedia::create($mediaData);
                }
                DB::commit();
                $message = $request->uuid ? 'Data updated successfully' : 'Data added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function deletePermanentStory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uuid' => 'required|exists:permanent_stories,uuid',
        ]);
        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $post = PermanentStory::where('uuid', $request->uuid)->where('user_id', auth()->user()->id)->first();
            if (! $post) {
                return $this->responseJson(false, 404, 'Story not found or you are not authorized to delete this story.', []);
            }
            // Delete associated media files
            foreach ($post->media as $media) {
                $this->deleteOne(config('constants.SITE_STORY_UPLOAD_PATH').'/'.$media->file, 'public');
                $media->delete();
            }
            $post->delete();
            DB::commit();

            return $this->responseJson(true, 200, 'Story deleted successfully.', []);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function linkAddEdit(Request $request)
    {
        $rules = [
            'uuid' => 'sometimes|exists:user_links,uuid',
            'title' => 'nullable|string',
            'url' => 'required|url',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'title' => $request->title,
                'url' => $request->url,
                'user_id' => auth()->user()->id,
            ];
            $isCreated = UserLink::updateOrCreate(['uuid' => $request->uuid], $postData);
            if ($isCreated) {
                DB::commit();
                $message = $request->uuid ? 'Data updated successfully' : 'Data added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function changePrivacy(Request $request)
    {
        $rules = [
            'privacy' => 'required|in:1,2', // 1:Public, 2:Private
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'privacy' => $request->privacy,
            ];
            $isCreated = User::updateOrCreate(['id' => auth()->user()->id], $postData);
            if ($isCreated) {
                DB::commit();
                $message = 'Privacy updated successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function categoryAddEdit(Request $request)
    {
        $rules = [
            'uuid' => 'sometimes|exists:categories,uuid',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'file' => 'nullable|max:20048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $postData = [
                'title' => $request->title,
                'description' => $request->description,
                'user_id' => auth()->user()->id,
                'type' => 2,
            ];

            if (! empty($request->file)) {
                $image = $request->file;
                $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                $isFileUploaded = $this->uploadOne($image, config('constants.SITE_CATEGORY_UPLOAD_PATH'), $fileName, 'public');
                if ($isFileUploaded) {
                    $postData['file'] = $fileName;
                }
            }

            $isCreated = Category::updateOrCreate(['uuid' => $request->uuid], $postData);
            if ($isCreated) {
                DB::commit();
                $message = $request->uuid ? 'Data updated successfully' : 'Data added successfully';

                return $this->responseJson(true, 200, $message, $isCreated);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function categoryDelete(Request $request)
    {
        $rules = [
            'uuid' => 'required|exists:categories,uuid',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }
        DB::beginTransaction();
        try {
            $post = Category::where('uuid', $request->uuid)->where('user_id', auth()->user()->id)->first();
            if (! $post) {
                return $this->responseJson(false, 404, 'Category not found or you are not authorized to delete this category.', []);
            }
            $post->delete();
            DB::commit();

            return $this->responseJson(true, 200, 'Category deleted successfully.', []);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function updatePaymentMethods(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_methods' => 'required|array',
            'payment_methods.*.type' => 'required|in:bank_transfer,paypal,google_pay',
            'payment_methods.*.details' => 'required|array',
            'payment_methods.*.is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        DB::beginTransaction();
        try {
            // Validate specific details based on payment type
            foreach ($request->payment_methods as $method) {
                if ($method['type'] === 'bank_transfer') {
                    $detailsValidator = Validator::make($method['details'], [
                        'bank_name' => 'required|string',
                        'account_holder' => 'required|string',
                        'iban' => 'required|string',
                        'bic' => 'nullable|string',
                    ]);
                    if ($detailsValidator->fails()) {
                        return $this->responseJson(false, 422, 'Bank transfer details invalid: '.$detailsValidator->errors()->first(), []);
                    }
                } elseif ($method['type'] === 'paypal') {
                    $detailsValidator = Validator::make($method['details'], [
                        'email' => 'required|email',
                    ]);
                    if ($detailsValidator->fails()) {
                        return $this->responseJson(false, 422, 'PayPal details invalid: '.$detailsValidator->errors()->first(), []);
                    }
                } elseif ($method['type'] === 'google_pay') {
                    $detailsValidator = Validator::make($method['details'], [
                        'phone' => 'required|string',
                    ]);
                    if ($detailsValidator->fails()) {
                        return $this->responseJson(false, 422, 'Google Pay details invalid: '.$detailsValidator->errors()->first(), []);
                    }
                }
            }

            $user = User::where('id', auth()->user()->id)->first();
            $user->payment_methods = json_encode($request->payment_methods);
            $user->save();

            DB::commit();

            return $this->responseJson(true, 200, 'Payment methods updated successfully', [
                'payment_methods' => json_decode($user->payment_methods, true),
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }

    public function getSellerPaymentMethods(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'seller_id' => 'required|exists:users,uuid',
        ]);

        if ($validator->fails()) {
            return $this->responseJson(false, 422, $validator->errors()->first(), []);
        }

        try {
            $seller = User::where('uuid', $request->seller_id)->where('is_active', 1)->first();

            if (! $seller) {
                return $this->responseJson(false, 404, 'Seller not found.', []);
            }

            $paymentMethods = json_decode($seller->payment_methods, true);

            if (empty($paymentMethods)) {
                return $this->responseJson(true, 200, 'No payment methods configured by seller.', []);
            }

            // Filter only active payment methods
            $activePaymentMethods = array_filter($paymentMethods, function ($method) {
                return isset($method['is_active']) && $method['is_active'] === true;
            });

            // Reset array keys after filtering
            $activePaymentMethods = array_values($activePaymentMethods);

            if (empty($activePaymentMethods)) {
                return $this->responseJson(true, 200, 'No active payment methods available.', []);
            }

            return $this->responseJson(true, 200, 'Payment methods retrieved successfully.', [
                'seller_name' => $seller->name,
                'seller_uuid' => $seller->uuid,
                'payment_methods' => $activePaymentMethods,
            ]);
        } catch (\Throwable $th) {
            $status = false;
            $code = 500;
            $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
            $message = config('constants.CATCH_ERROR_MSG');

            return $this->responseJson($status, $code, $message, $response);
        }
    }
}
