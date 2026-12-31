<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'categoryname' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $category = Category::create($validateData);
        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => $category
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::where('categoryid', $id)->firstOrFail();
        $validateData = $request->validate([
            'categoryname' => 'sometimes|string|max:255',
            'description' => 'nullable|string'
        ]);

        $category->update($validateData);
        return response()->json([
            'success' => true,
            'message' => 'Category update successfully.',
            'data' => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::where('categoryid', $id)->firstOrFail();
        $category->delete();
        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
            'data' => $category
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'categoryname' => 'required|string|max:255',
        ]);
        $category = Category::where('categoryname', 'like', '%' . $request->input('categoryname') . '%')->get();
        return response()->json([
            'success' => true,
            'data' => $category,
            'message' => $category->isEmpty() ? 'No categories found.' : 'Categories retrieved successfully.'
        ]);
    }
}
