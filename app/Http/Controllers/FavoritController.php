<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoritController extends Controller{

    public function toggle(Request $request, Product $product){
        try {
            $userId = $request->validate(["userId" => ["required", "numeric"]])['userId'];
            $favorite = Favorite::where("user_id", $userId)->where("product_id", $product->id)->first();
            if ($favorite) {
                $favorite->delete();
                return response()->json(["status"=> "success", "data" => false], 200);
            }
            Favorite::create(["user_id" => $userId,"product_id" => $product->id]);
            return response()->json(["status" => "success", "data" => true], 200);
        } catch (\Throwable $e) {
            return response()->json(["status" => "error", "message" => $e->getMessage()], 500);
        }
    }

    public function showAll(){
        try {
            return response()->json(["status" => "success", "data" => Favorite::all()], 200);
        } catch (\Throwable $e) {
            return response()->json(["status" => "error", "message" => $e->getMessage()], 500);
        }
    }
}