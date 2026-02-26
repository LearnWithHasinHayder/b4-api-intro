<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller {
    //products - GET/POST
    //products/id - GET, PUT, PATCH, DELETE
    function index(Request $request) {
        // $products = Product::all();
        // return response()->json($products); //200

        $query = Product::query();
        if($request->has('category')){
            $category = ucwords($request->query('category'));
            $query->where('category', $category);
        }
        $products = $query->get();
        return response()->json($products);
    }

    function store(Request $request) {
        $product = Product::create($request->all());
        return response()->json($product, 201); //201
    }

    // function show(Request $request, $id){
    //     $product = Product::findOrFail($id);
    //     return $product;
    // }

    function show(Request $request, Product $product) {
        return $product;
    }

    function destroy(Request $request, Product $product) {
        $product->delete();
        return response()->json(['message' => 'Product deleted']);
    }

    function update(Request $request, Product $product) {
        $product->update($request->all());
        return response()->json($product);
    }



}
