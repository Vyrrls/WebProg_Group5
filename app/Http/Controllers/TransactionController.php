<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function checkout(Request $request)
    {
        $items = $request->user()->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart');
        }

        return view('checkout', ['items' => $items, 'total' => $items->sum->subtotal]);
    }

    public function process(Request $request)
    {
        $user = $request->user();
        $address = $request->validate(['address' => 'required|string'])['address'];

        $transaction = DB::transaction(function () use ($user, $address) {
            // lock the products so two checkouts cannot both take the last stock
            $items = $user->cartItems()->with(['product' => fn ($q) => $q->lockForUpdate()])->get();

            if ($items->isEmpty()) {
                return null;
            }

            foreach ($items as $item) {
                if ($item->quantity > $item->product->stock) {
                    abort(redirect()->route('cart')->withErrors(
                        ['quantity' => "Only {$item->product->stock} of {$item->product->name} left in stock."]
                    ));
                }
            }

            $transaction = $user->transactions()->create([
                'address' => $address,
                'total' => $items->sum->subtotal,
            ]);

            foreach ($items as $item) {
                $transaction->details()->create([
                    'product_id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                ]);
                $item->product->decrement('stock', $item->quantity);
            }

            $user->cartItems()->delete();

            return $transaction;
        });

        return $transaction
            ? redirect()->route('transactions.show', $transaction)
            : redirect()->route('cart');
    }

    public function history(Request $request)
    {
        $transactions = $request->user()->transactions()->latest()->paginate(10);

        return view('transactions.history', compact('transactions'));
    }

    public function show(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        $transaction->load('details');

        return view('transactions.show', compact('transaction'));
    }
}
