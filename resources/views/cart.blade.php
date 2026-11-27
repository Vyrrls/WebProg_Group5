@extends('layouts.app')

@section('content')
    <h2 class="mb-3">Cart</h2>

    @if ($items->isEmpty())
        <div class="alert alert-info">Your cart is empty.</div>
    @else
        <table class="table align-middle">
            <thead>
                <tr><th>Product</th><th>Price</th><th style="width: 220px">Quantity</th><th>Subtotal</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-2">
                                @csrf @method('PUT')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" class="form-control form-control-sm">
                                <button class="btn btn-blue btn-sm">Update</button>
                            </form>
                        </td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="3" class="text-end">Total</th><th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th></tr>
            </tfoot>
        </table>
        <a href="{{ route('checkout') }}" class="btn btn-pink">Checkout</a>
    @endif
@endsection
