<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\FeedWithPost;
use App\Models\User;
use App\Models\UserComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserCommentController extends BaseController
{
    public function list()
    {
        $details = UserComment::latest()->get();
        return view('admin.user_comment.list', compact('details'));
    }
    public function add(Request $request)
    {
        $users           = User::where('is_active', 1)->latest()->get();
        $feed_with_posts = FeedWithPost::where('is_active', 1)->latest()->get();
        if ($request->isMethod('post')) {
            $request->validate([
                'user_id'           => ['required', 'exists:users,uuid', function ($attribute, $value, $fail) use ($request) {
                    $user_id           = uuidtoid($request->user_id, 'users');
                    $feed_with_post_id = uuidtoid($request->feed_with_post_id, 'feed_with_posts');
                    if (UserComment::where('user_id', $user_id)->where('feed_with_post_id', $feed_with_post_id)->exists()) {
                        $fail('The user already commented on this post.');
                    }
                }],
                'feed_with_post_id' => 'required|exists:feed_with_posts,uuid',
                'comment'           => 'required|string',
            ],[],[
                'user_id'           => 'User',
                'feed_with_post_id' => 'Feed With Post',
                'comment'           => 'Comment',
            ]);
            DB::beginTransaction();
            try {
                $postData = [
                    "user_id"           => uuidtoid($request->user_id, 'users'),
                    "feed_with_post_id" => uuidtoid($request->feed_with_post_id, 'feed_with_posts'),
                    "comment"           => $request->comment,
                ];
                $isCreated = UserComment::create($postData);
                if ($isCreated) {
                    DB::commit();
                    return $this->responseJson(true, 200, "Data added successfully", ['url' => route('admin.user-comment.list')]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                logger($e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
                return $this->responseJson(false, 500, "Something went wrong", $e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
            }
        }
        return view('admin.user_comment.add', compact('users', 'feed_with_posts'));
    }
    public function edit(Request $request,$uuid)
    {
        $id = uuidtoid($uuid, 'user_comments');
        $details         = UserComment::find($id);
        $users           = User::where('is_active', 1)->latest()->get();
        $feed_with_posts = FeedWithPost::where('is_active', 1)->latest()->get();
        if ($request->isMethod('post')) {
            $request->validate([
                'user_id'           => ['required', 'exists:users,uuid', function ($attribute, $value, $fail) use ($request, $details, $id) {
                    $user_id           = uuidtoid($request->user_id, 'users');
                    $feed_with_post_id = uuidtoid($request->feed_with_post_id, 'feed_with_posts');
                    if ($id == $details->id) {
                        return;
                    }
                    if (UserComment::where('user_id', $user_id)->where('feed_with_post_id', $feed_with_post_id)->exists()) {
                        $fail('The user already commented on this post.');
                    }
                }],
                'feed_with_post_id' => 'required|exists:feed_with_posts,uuid',
                'comment'           => 'required|string',
            ],[],[
                'user_id'           => 'User',
                'feed_with_post_id' => 'Feed With Post',
                'comment'           => 'Comment',
            ]);
            DB::beginTransaction();
            try {
                $postData = [
                    "user_id"           => uuidtoid($request->user_id, 'users'),
                    "feed_with_post_id" => uuidtoid($request->feed_with_post_id, 'feed_with_posts'),
                    "comment"           => $request->comment,
                ];
                $isUpdated = $details->update($postData);
                if ($isUpdated) {
                    DB::commit();
                    return $this->responseJson(true, 200, "Data updated successfully", ['url' => route('admin.user-comment.list')]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                logger($e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
                return $this->responseJson(false, 500, "Something went wrong", $e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
            }
        }
        return view('admin.user_comment.edit', compact('users', 'feed_with_posts', 'details'));
    }
}
