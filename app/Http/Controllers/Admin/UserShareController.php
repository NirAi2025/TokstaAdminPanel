<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\FeedWithPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserShareController extends BaseController
{
    public function list()
    {
        $details = DB::table('user_shares')->select('user_shares.*', 'users.name as user_name', 'feed_with_posts.title as feed_with_post_title')
            ->join('users', 'users.id', '=', 'user_shares.user_id')
            ->join('feed_with_posts', 'feed_with_posts.id', '=', 'user_shares.feed_with_post_id')->get();
        return view('admin.user_share.list', compact('details'));
    }
    public function add(Request $request)
    {
        $users           = User::where('is_active', 1)->latest()->get();
        $feed_with_posts = FeedWithPost::where('is_active', 1)->latest()->get();
        if ($request->isMethod('post')) {
            // Convert UUIDs to IDs before validation
            // $userId         = uuidtoid($request->user_id, 'users');
            // $feedWithPostId = uuidtoid($request->feed_with_post_id, 'feed_with_posts');

            $request->validate([
                'user_id'           => [
                    'required',
                    'exists:users,uuid',
                    function ($attribute, $value, $fail) use ($request) {
                        $user_id        = uuidtoid($request->user_id, 'users');
                        $feedWithPostId = uuidtoid($request->feed_with_post_id, 'feed_with_posts');
                        if (DB::table('user_shares')->where('user_id', $user_id)->where('feed_with_post_id', $feedWithPostId)->exists()) {
                            $fail('The user already shared this post.');
                        }
                    },
                ],
                'feed_with_post_id' => 'required|exists:feed_with_posts,uuid',
            ],[],[
                'user_id'           => 'User',
                'feed_with_post_id' => 'Feed With Post',
            ]);

            DB::beginTransaction();
            try {
                $postData = [
                    "user_id"           => uuidtoid($request->user_id, 'users'),
                    "feed_with_post_id" => uuidtoid($request->feed_with_post_id, 'feed_with_posts'),
                ];
                $isCreated = DB::table('user_shares')->insert($postData);
                if ($isCreated) {
                    DB::commit();
                    return $this->responseJson(true, 200, "Data added successfully", ['url' => route('admin.user-share.list')]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                logger($e->getMessage() . ' on ' . $e->getFile() . ' in ' . $e->getLine());
                return $this->responseJson(false, 500, "Something went wrong", $e->getMessage() . ' on ' . $e->getFile() . ' in ' . $e->getLine());
            }
        }

        return view('admin.user_share.add', compact('users', 'feed_with_posts'));
    }

    public function delete(Request $request)
    {
        $isDeleted = DB::table('user_shares')->where('user_id', $request->user_id)->where('feed_with_post_id', $request->feed_with_post_id)->delete();
        if ($isDeleted) {
            return $this->responseJson(true, 200, "Data deleted successfully");
        }
        return $this->responseJson(false, 500, "Something went wrong deleting pivot table user_shares");
    }
}
