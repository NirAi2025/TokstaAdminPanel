<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\FeedWithPost;
use App\Models\FeedWithPostMedia;
use App\Models\User;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedWithPostController extends BaseController
{
    use UploadAble;
    public function list()
    {
        $details = FeedWithPost::latest()->get();
        return view('admin.feed_with_post.list', compact('details'));
    }
    public function add(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'title'       => 'required|string',
                'description' => 'nullable|string',
                'file'        => 'required|array',
                'file.*'      => 'required|max:30000',
                'user_id'     => 'required|exists:users,id',
            ]);
            DB::beginTransaction();
            try {
                $postData = [
                    "title"       => $request->title,
                    "description" => $request->description,
                    "user_id"     => $request->user_id,
                ];
                $isCreated = FeedWithPost::create($postData);
                if (! empty($request->file)) {
                    foreach ($request->file as $image) {
                        $fileName       = uniqid() . '.' . $image->getClientOriginalExtension();
                        $isFileUploaded = $this->uploadOne($image, config('constants.SITE_FEED_POST_UPLOAD_PATH'), $fileName, 'public');
                        if ($isFileUploaded) {
                            FeedWithPostMedia::create([
                                'feed_with_post_id' => $isCreated->id,
                                'file'              => $fileName,
                            ]);
                        }
                    }
                }
                if ($isCreated) {
                    DB::commit();
                    return $this->responseJson(true, 200, "Data added successfully", ['url' => route('admin.feed-with-post.list')]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                logger($e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
                return $this->responseJson(false, 500, "Something went wrong", $e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
            }
        }
        $users = User::where('user_type', '!=', '1')->where('is_active', 1)->latest()->get();
        return view('admin.feed_with_post.add', compact('users'));
    }
    public function edit(Request $request, $uuid)
    {
        $id      = uuidtoid($uuid, 'feed_with_posts');
        $details = FeedWithPost::find($id);
        if ($request->isMethod('post')) {
            $request->validate([
                'title'       => 'required|string',
                'description' => 'nullable|string',
                // 'type'        => 'required|in:1,2',
                // 'file'        => 'nullable|mimes:jpeg,png,jpg,gif,svg,video/avi,video/mpeg,video/mp4|max:51200',
                // 'file'        => 'required|array',
                // 'file.*'      => 'mimes:jpeg,png,jpg,gif,svg,avi,mpeg,mp4|max:30000',
                'user_id'     => 'required|exists:users,id',
            ]);
            DB::beginTransaction();
            try {
                $postData = [
                    "title"       => $request->title,
                    "description" => $request->description,
                    "user_id"     => $request->user_id,
                ];
                $isUpdated = $details->update($postData);
                if (! empty($request->file)) {
                    foreach ($request->file as $image) {
                        $fileName       = uniqid() . '.' . $image->getClientOriginalExtension();
                        $isFileUploaded = $this->uploadOne($image, config('constants.SITE_FEED_POST_UPLOAD_PATH'), $fileName, 'public');
                        if ($isFileUploaded) {
                            FeedWithPostMedia::create([
                                'feed_with_post_id' => $details->id,
                                'file'              => $fileName,
                            ]);
                        }
                    }
                }
                if ($isUpdated) {
                    DB::commit();
                    return $this->responseJson(true, 200, "Data updated successfully", ['url' => route('admin.feed-with-post.list')]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                logger($e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
                return $this->responseJson(false, 500, "Something went wrong", $e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
            }
        }
        $users = User::where('user_type', '!=', '1')->where('is_active', 1)->latest()->get();
        return view('admin.feed_with_post.edit', compact('details', 'users'));
    }
    public function delete(Request $request)
    {
        $id    = $request->id;
        $media = FeedWithPostMedia::find($id);
        if (! empty($media)) {
            $isDeleted = $media->delete();
            if ($isDeleted) {
                return $this->responseJson(true, 200, "Media deleted successfully");
            }
            return $this->responseJson(false, 500, "Something went wrong");
        }
        return $this->responseJson(false, 404, "Data not found");
    }
}
