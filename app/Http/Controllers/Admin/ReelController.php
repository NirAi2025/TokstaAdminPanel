<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Reel;
use App\Models\ReelMedia;
use App\Models\User;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReelController extends BaseController
{
    use UploadAble;
    public function list()
    {
        $details = Reel::latest()->get();
        return view('admin.reel.list', compact('details'));
    }
    public function add(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'title'       => 'required|string',
                'description' => 'nullable|string',
                'user_id'     => 'required|exists:users,id',
                'file'        => 'required|array',
                'file.*'      => 'mimes:jpeg,png,jpg,gif,svg,avi,mpeg,mp4|max:30000',
            ]);
            DB::beginTransaction();
            try {
                $postData = [
                    "title"       => $request->title,
                    "description" => $request->description,
                    'user_id'     => $request->user_id,
                ];
                $isCreated = Reel::create($postData);
                if (! empty($request->file)) {
                    foreach ($request->file as $image) {
                        $fileName       = uniqid() . '.' . $image->getClientOriginalExtension();
                        $isFileUploaded = $this->uploadOne($image, config('constants.SITE_REEL_UPLOAD_PATH'), $fileName, 'public');
                        if ($isFileUploaded) {
                            ReelMedia::create([
                                'reel_id' => $isCreated->id,
                                'file'    => $fileName,
                            ]);
                        }
                    }
                }
                if ($isCreated) {
                    DB::commit();
                    return $this->responseJson(true, 200, "Data added successfully", ['url' => route('admin.reel.list')]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                logger($e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
                return $this->responseJson(false, 500, "Something went wrong", $e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
            }
        }
        $users = User::where('user_type', '!=', '1')->where('is_active', 1)->latest()->get();
        return view('admin.reel.add', compact('users'));
    }
    public function edit(Request $request, $uuid)
    {
        $id      = uuidtoid($uuid, 'reels');
        $details = Reel::find($id);
        if ($request->isMethod('post')) {
            $request->validate([
                'title'       => 'required|string',
                'description' => 'nullable|string',
                'user_id'     => 'required|exists:users,id',
                'file'        => 'required|array',
                'file.*'      => 'mimes:jpeg,png,jpg,gif,svg,avi,mpeg,mp4|max:30000',
            ]);
            DB::beginTransaction();
            try {
                $postData = [
                    "title"       => $request->title,
                    "description" => $request->description,
                    'user_id'     => $request->user_id,
                ];
                $isUpdated = $details->update($postData);
                if (! empty($request->file)) {
                    foreach ($request->file as $image) {
                        $fileName       = uniqid() . '.' . $image->getClientOriginalExtension();
                        $isFileUploaded = $this->uploadOne($image, config('constants.SITE_REEL_UPLOAD_PATH'), $fileName, 'public');
                        if ($isFileUploaded) {
                            ReelMedia::create([
                                'reel_id' => $details->id,
                                'file'    => $fileName,
                            ]);
                        }
                    }
                }
                if ($isUpdated) {
                    DB::commit();
                    return $this->responseJson(true, 200, "Data updated successfully", ['url' => route('admin.reel.list')]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                logger($e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
                return $this->responseJson(false, 500, "Something went wrong", $e->getMessage() . 'on' . $e->getFile() . 'in' . $e->getLine());
            }
        }
        $users = User::where('user_type', '!=', '1')->where('is_active', 1)->latest()->get();
        return view('admin.reel.edit', compact('details', 'users'));
    }
    public function delete(Request $request)
    {
        $id    = $request->id;
        $media = ReelMedia::find($id);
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
