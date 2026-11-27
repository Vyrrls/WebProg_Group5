@extends('layouts.app')

@section('content')
    <h2 class="mb-3">Checkout</h2>

    <table class="table">
        <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><th colspan="3" class="text-end">Total</th><th>Rp {{ number_format($total, 0, ',', '.') }}</th></tr>
        </tfoot>
    </table>

    <form method="POST" action="{{ route('checkout.process') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Shipping Address</label>
            <textarea name="address" rows="3" class="form-control">{{ old('address', auth()->user()->address) }}</textarea>
        </div>
        <button class="btn btn-pink">Process Checkout</button>
    </form>
@endsection
