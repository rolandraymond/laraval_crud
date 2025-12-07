<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // eager load category
        $products = Product::with('category')->paginate(10);
        return view('index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all(); // send categories to form
        return view('form', compact('categories'));
    }

    public function store(Request $request)
    {
        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id
        ]);

        return redirect()->route('products.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id
        ]);

        return redirect()->route('products.index');
    }

    public function delete($id)
    {
        Product::destroy($id);
        return redirect()->route('products.index');
    }
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('show', compact('product'));
    }
}
