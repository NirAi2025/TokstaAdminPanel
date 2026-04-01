<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Traits\CommonFunction;
use App\Traits\UploadAble;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends BaseController
{
    use CommonFunction;
    use UploadAble;

    public function index(Request $request)
    {
        $details = Product::latest()->get();

        return view('admin.product.index', compact('details'));
    }

    public function add(Request $request)
    {
        if ($request->post()) {
            // dd($request->all());
            $id = $request->id ?? null;
            if (! empty($id)) {
                $request->validate([
                    'category_id' => 'required|exists:categories,id',
                    'title' => 'required|string',
                    // 'short_desc' => 'nullable|string',
                    'description' => 'nullable|string',
                    // 'additional_desc' => 'nullable|string',
                    'mrp' => 'required|numeric',
                    'price' => 'required|numeric',
                    'user_id' => 'nullable|exists:users,id',
                ]);
                $message = 'Product Updated Successfully';
            } else {
                $request->validate([
                    'category_id' => 'required|exists:categories,id',
                    'title' => 'required|string',
                    'sku' => 'nullable|string',
                    // 'short_desc' => 'nullable|string',
                    'description' => 'nullable|string',
                    // 'additional_desc' => 'nullable|string',
                    'mrp' => 'nullable|numeric',
                    'price' => 'required|numeric',
                    'user_id' => 'nullable|exists:users,id',
                    'file.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
                ]);
                $message = 'Product Created Successfully';
            }

            DB::beginTransaction();
            try {
                $postData = [
                    'category_id' => $request->category_id,
                    'parent_id' => $this->getTopParent($request->category_id),
                    'title' => $request->title,
                    'slug' => $this->createUserName($request->title),
                    'sku' => $request->sku,
                    // 'short_desc' => $request->short_desc,
                    'description' => $request->description,
                    // 'additional_desc' => $request->additional_desc,
                    'mrp' => $request->mrp ?? $request->price,
                    'price' => $request->price,
                    'user_id' => $request->user_id ?? auth()->id(),
                ];
                $details = Product::updateOrCreate(['id' => $id], $postData);

                if (! empty($request->remove_image)) {
                    $remove_image = json_decode($request->remove_image);
                    ProductImage::whereIn('id', $remove_image)->delete();
                }

                if (! empty($request->file)) {
                    // ProductImage::where('product_id', $details->id)->delete();
                    foreach ($request->file as $key => $val) {
                        $image = $val;
                        $fileName = uniqid().'.'.$image->getClientOriginalExtension();
                        $isFileUploaded = $this->uploadOne($image, config('constants.SITE_PRODUCT_UPLOAD_PATH'), $fileName, 'public');
                        if ($isFileUploaded) {
                            ProductImage::create([
                                'product_id' => $details->id,
                                'image' => $fileName,
                                'is_active' => 1,
                            ]);
                        }
                    }
                }
                DB::Commit();
            } catch (\Throwable $th) {
                DB::rollback();
                $status = false;
                $code = 500;
                $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
                $message = config('constants.CATCH_ERROR_MSG');

                return $this->responseJson($status, $code, $message, $response);
            }
            $data = ['status' => true, 'message' => $message, 'data' => $details ?? null, 'url' => route('admin.product.list')];

            return response($data);
        }
        $details = [];
        $categoryId = null;
        if (! empty($request->uuid)) {
            $uuid = uuidtoid($request->uuid, 'products');
            $details = Product::find($uuid);
            $categoryId = $details->category_id;
        }
        $categories = Category::where(['is_active' => 1, 'type' => 1])->get();
        $categoriesOption = $this->categoryDropdownOptions($categories, $categoryId);

        // Fetch users (Sellers) - assuming user_type 3 is for sellers/customers as found in AuthController
        $users = \App\Models\User::where('user_type', 3)->where('is_active', 1)->get();

        return view('admin.product.add', compact('details', 'categoriesOption', 'users'));
    }

    public function productInventory(Request $request)
    {
        $details = [];
        $variants = [];
        $attributeCombination = [];
        if (! empty($request->uuid)) {
            $uuid = uuidtoid($request->uuid, 'products');
            $details = Product::find($uuid);
            $variants = ProductVariant::where('product_id', $uuid)->get();
            $attributeCombination = $this->getAllAttributesCombination($uuid);
        }
        if ($request->post()) {
            DB::beginTransaction();
            try {
                $combinations = $attributeCombination['combinations'];
                $dataToStore = [];
                foreach ($combinations as $key => $value) {
                    $dataToStore = [
                        'product_id' => $uuid,
                        'name' => $request->name[$key],
                        'attribute_values' => json_encode($value),
                        'attribute_values_str' => implode('/', $value),
                        'price' => $request->price[$key],
                        'sku' => $request->sku[$key],
                        'qty' => $request->qty[$key],
                    ];
                    $variantId = $variants[$key]->id ?? null;
                    ProductVariant::updateOrCreate(['id' => $variantId], $dataToStore);
                }
                DB::commit();
                $message = 'Inventory Saved Successfully';
            } catch (\Throwable $th) {
                DB::rollback();
                $status = false;
                $code = 500;
                $response = ['Message' => $th->getMessage(), 'File Path' => $th->getFile(), 'Line Number' => $th->getLine()];
                $message = config('constants.CATCH_ERROR_MSG');

                return $this->responseJson($status, $code, $message, $response);
            }
            $data = ['status' => true, 'message' => $message, 'data' => $details ?? null, 'url' => route('admin.product.inventory', $request->uuid)];

            return response($data);
        }

        return view('admin.product.inventory', compact('details', 'attributeCombination', 'variants'));
    }
}
