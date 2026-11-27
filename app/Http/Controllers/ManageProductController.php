<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ManageProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('id')->paginate(10);

        return view('manage.products.index', compact('products'));
    }

    public function create()
    {
        return view('manage.products.form', ['product' => new Product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, imageRequired: true);
        $data['image'] = $request->file('image')->store('products', 'public');

        Product::create($data);

        return redirect()->route('manage.products')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        return view('manage.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('manage.products')->with('success', 'Product updated.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'max:2048'],
        ]);
    }
}
