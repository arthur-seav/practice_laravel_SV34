<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\products;
use Illuminate\Http\Request;
use function Laravel\Prompts\search;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = products::with('category')->get();
        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'productname' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);
        $products = products::create($validateData);
        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => $products->load('category')
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = products::with('category')->where('productid', $id)->firstOrFail();
        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = products::where('productid', $id)->firstOrFail();
        $validateData = $request->validate([
            'productname' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'sometimes|exists:categories,categoryid',
        ]);
        $product->update($validateData);
        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully.',
            'data' => $product->load('category')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = products::where('productid', $id)->firstOrFail();
        $product->delete();
        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.',
            'data' => $product->load('category')
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'productname' => 'required|string|max:255',
        ]);
        $product = products::where('productname', 'like', '%' . $request->input('productname') . '%')->get();
        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => $product->isEmpty() ? 'No products found.' : 'Products retrieved successfully.'
        ]);
    }
}
