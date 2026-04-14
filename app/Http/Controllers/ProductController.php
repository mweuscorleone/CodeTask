<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function createProduct(Request $request){
        $fields = $request->validate([
            'name' => 'required|string',
            'product_type' => 'required|in:electronics,foods,drinks,clothes',
            'balance' => 'required|integer',
            'price' => 'required'
        ]);
 
        $product = Product::create($fields);

        $product->save();

        return response()->json([
            'status' => 'success',
            'message' => 'product created successfully!',
            'product' => $product
        ], 201);
    }
    public function updateProduct(Request $request, $id){
        $product = Product::find($id);

        if(!$product){
            return response()->json([
                'status' => 'error',
                'message' => 'product not found'
            ]);
        }

        $fields = $request->validate([
            'name' => 'sometimes|string',
            'product_type' => 'sometimes|in:electronics,foods,drinks,clothes',
            'balance' => 'sometimes|integer',
            'price' => 'sometimes',
            'status' => 'sometimes|in:available,not available'
        ]);


        $product->update($fields);

        $product->save();




        return response()->json([
            'status' => 'success',
            'message' => 'product update successfully!',
            'updated field(s)' => array_keys($fields)
        ]);
    }

    public function delete(Request $request, $id){
        $product  = Product::find($id);

        if(!$product){
            return response()->json([
                'status' => 'error',
                'message' => 'product not found'
            ]);
        }

        $product->delete();

        return response()->json([
            'message' => 'product deleted successfully!'
        ]);




    }

    public function index(){
        $products = Product::all();


        return response()->json($products);
    }
    public function productByname(Request $request){
        
    }
}
