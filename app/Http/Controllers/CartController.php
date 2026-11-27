<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->cartItems()->with('product')->get();

        return view('cart', ['items' => $items, 'total' => $items->sum->subtotal]);
    }

    public function store(Request $request)
    {
        $product = Product::findOrFail($request->input('product_id'));
        if (! $request->filled('quantity')) {
            $request->merge(['quantity' => 1]); // blank means 1; a typed 0 must still fail validation
        }

        $request->validate(['quantity' => "required|integer|min:1|max:{$product->stock}"]);

        $item = CartItem::firstOrNew(['user_id' => $request->user()->id, 'product_id' => $product->id]);
        $newQty = ($item->quantity ?? 0) + (int) $request->quantity;

        if ($newQty > $product->stock) {
            return back()->withErrors(['quantity' => "You already have {$item->quantity} in your cart; only {$product->stock} in stock."]);
        }

        $item->quantity = $newQty;
        $item->save();

        return redirect()->route('cart')->with('success', 'Product added to cart.');
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);

        $request->validate(['quantity' => "required|integer|min:1|max:{$item->product->stock}"]);
        $item->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);
        $item->delete();

        return back()->with('success', 'Product removed from cart.');
    }
}
