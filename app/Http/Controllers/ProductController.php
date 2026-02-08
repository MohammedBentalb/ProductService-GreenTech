<?php

namespace App\Http\Controllers;

use App\helpers\FileUpload;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProductController extends Controller {

    public function __construct(private FileUpload $fileUpload) {}
    public function create(Request $request){

        $validator = Validator::make($request->all(),[
            "name" => ["required", "string", "max:255"],
            "price" => ["required", "numeric", "min:0"],
            "description" => ["required", "string"],
            "stock" => ["required", "numeric", "min:0"],
            "category_id" => ["required", Rule::exists("categories", "id")],
            "image" => ["required", "image", "max:10000"]
        ],
        [
            "name.required" => "Product name is required.",
            "name.string" => "Product name must be a string.",
            "name.max" => "Product name cannot exceed 255 characters.",

            "price.required" => "Price is required.",
            "price.numeric" => "Price must be a number.",
            "price.min" => "Price cannot be negative.",

            "description.required" => "Description is required.",
            "description.string" => "Description must be a string.",

            "stock.required" => "Stock is required.",
            "stock.numeric" => "Stock must be a number.",
            "stock.min" => "Stock cannot be negative.",

            "category_id.required" => "Category is required.",
            "category_id.exists" => "Selected category does not exist.",

            "image.image" => "The uploaded file must be an image.",
            "image.max" => "Image size cannot exceed 10MB."
        ]);

        if ($validator->fails()) return response()->json(["status" => "failed", "message" => $validator->errors()->all()], 404);

        try {
            $product = (new Product())->fill($validator->validated());

            if($request->hasFile("image")){
                $imagePath = $this->fileUpload->uploadImage("image", "products");
                if(!$imagePath) return response()->json(["status" => "error", "message" => "Uploading image failed"], 500);
                $product->image = $imagePath;
            }

            $product->save();
            return response()->json([ "status" => "success", "message" => "product created successfuly"], 200);
        } catch (\Throwable $e) {
            return response()->json([ "status" => "error", "message" => $e->getMessage()], 500);
        }
    }
        
    public function show(Product $product){
        return response()->json(["status" => "success", "data" => $product], 200);
    }
    
    public function showAll(Request $request){
        $search = $request->query->get("search", "");
        $categoryId = (int) $request->query->get("category");
        $page = (int) $request->query->get("page");
        $perPage = (int) $request->query->get("perPage", 6);
        $query = Product::query();

        $query->when($search, function ($query) use ($search){
            $query->where('name', "ILIKE", "%$search%");
        })->when($categoryId, function ($query) use ($categoryId) {
            $query->where('category_id', "=", $categoryId);
        });

        $total = $query->count();
        $products = $query->skip(($page - 1) * 6)->take($perPage)->get(); 

        $response = [
            "status" => "success",
            "data" => [
                "products" => $products,
                "total" => $total
            ]
        ];
        return response()->json($response, 208);
    }

    public function edit(Request $request, Product $product){
        $validated = validator($request->all(), [
            "name" => ["required", "string", "max:255"],
            "price" => ["required", "numeric", "min:0"],
            "stock" => ["required", "numeric", "min:0"],
            "category_id" => ["required", Rule::exists("categories", "id")],
            "image" => ["sometimes", "image", "max:10000"]
        ]);
    
        try {
            $data = $validated['data']['product'];
            $product->fill($data);
            
            if($request->hasFile("data.image")){
                if ($product->image) $this->fileUpload->deleteFile($product->image, 'products');
                $imagePath = $this->fileUpload->uploadImage('data.image', 'products');
                if(!$imagePath) return response()->json(["status" => "error", "message" => "Uploading image failed"], 500);
                $product->image = $imagePath;
            }
    
            $product->save();
            return response()->json(["status" => "success", 'product' => $product], 200);
        } catch (\Throwable $e) {
            return response()->json([ "status" => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Product $product){
        try {
            if ($product->image) $this->fileUpload->deleteFile($product->image, 'products');
            $product->delete();
            return response()->json([ "status" => "success", 'message' => 'Product deleted successfully'], 200);
        } catch (\Throwable $e) {
            return response()->json(["status" => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
