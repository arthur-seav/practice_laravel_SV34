<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //Route: Create product information form
    public function create()
    {
        $categories = Category::all();
        return view('product.createproduct', compact('categories'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'productname' => 'required|string|max:255|unique:products',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);
        products::create($validateData);
        return redirect('/product/list')->with('success', 'Product created successfully.');
    }

    public function index()
    {
        $product = products::with('category')->get();
        return view('product.listproduct', compact('product'));
    }

    public function edit(int $productid)
    {
        $product = products::findOrFail($productid);
        $category = Category::all();
        return view('product.editproduct', compact('product', 'category'));

    }

    public function update(Request $request, int $productid)
    {
        $product = products::findOrFail($productid);
        $validateData = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname,' . $product->productid . ',productid',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);
        $product->update($validateData);
        return redirect()->route('product.list');
    }

    public function destroy(int $productid)
    {
        $product = products::findOrFail($productid);
        $product->delete();
        return redirect()->route('product.list')->with('success', 'Product deleted successfully.');
    }

    public function delete(int $productid)
    {
        $product = products::findOrFail($productid);
        return view('product.deleteproduct', compact('product'));
    }

}
