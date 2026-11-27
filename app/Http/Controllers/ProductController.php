<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private const PER_PAGE = 8;

    public function home()
    {
        $products = Product::with('category')->latest()->paginate(self::PER_PAGE);

        return view('home', compact('products'));
    }

    public function search(Request $request)
    {
        $products = null;

        // The bar is shown empty first; only a submitted query is validated and searched.
        if ($request->has('q')) {
            $q = $request->validate(['q' => 'required|string|max:255'])['q'];
            session(['last_search' => $q]);

            $products = Product::with('category')
                ->where('name', 'like', "%{$q}%")
                ->latest()
                ->paginate(self::PER_PAGE)
                ->withQueryString();
        }

        return view('search', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        return view('products.show', compact('product'));
    }
}
