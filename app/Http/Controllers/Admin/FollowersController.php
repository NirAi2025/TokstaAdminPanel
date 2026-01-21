<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FollowersController extends BaseController
{
    public function list()
    {
        $details = DB::table('followers')->select('followers.*', 'users.name as follower_name', 'following.name as following_name')
            ->join('users', 'users.id', '=', 'followers.following_id')
            ->join('users as following', 'following.id', '=', 'followers.follower_id')
            ->get();
        return view('admin.followers.list', compact('details'));
    }
    public function add(Request $request)
    {
        $users = User::where('user_type', '!=', '1')->where('is_active', 1)->latest()->get();
        if ($request->isMethod('post')) {
            $request->validate([
                'follower_id' => [
                    'required',
                    'exists:users,uuid',
                    function ($attribute, $value, $fail) use ($request) {
                        $follower_id = uuidtoid($request->follower_id, 'users');
                        $following_id = uuidtoid($request->following_id, 'users');
                        if (DB::table('followers')->where('follower_id', $follower_id)->where('following_id', $following_id)->exists()) {
                            $fail('The user already followed this user.');
                        }
                    },
                ],
                'following_id' => 'required|exists:users,uuid',
            ],[],[
                'follower_id' => 'Follower',
                'following_id' => 'Following',
            ]);
            DB::beginTransaction();
            try {
                $postData = [
                    "follower_id"  => uuidtoid($request->follower_id, 'users'),
                    "following_id" => uuidtoid($request->following_id, 'users'),
                ];
                $isCreated = DB::table('followers')->insert($postData);
                if ($isCreated) {
                    DB::commit();
                    return $this->responseJson(true, 200, "Data added successfully", ['url' => route('admin.followers.list')]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                logger($e->getMessage() . ' on ' . $e->getFile() . ' in ' . $e->getLine());
                return $this->responseJson(false, 500, "Something went wrong", $e->getMessage() . ' on ' . $e->getFile() . ' in ' . $e->getLine());
            }
        }
        return view('admin.followers.add', compact('users'));
    }
    public function delete(Request $request)
    {
        $isDeleted = DB::table('followers')->where('follower_id', $request->follower_id)->where('following_id', $request->following_id)->delete();
        if ($isDeleted) {
            return $this->responseJson(true, 200, "Data deleted successfully");
        }
        return $this->responseJson(false, 500, "Something went wrong deleting pivot table followers");
    }
}
