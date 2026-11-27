@extends('layouts.app')

@section('content')
    <h2 class="mb-3">Transaction Receipt</h2>

    <dl class="row">
        <dt class="col-sm-2">Transaction ID</dt><dd class="col-sm-10">{{ $transaction->code }}</dd>
        <dt class="col-sm-2">Date</dt><dd class="col-sm-10">{{ $transaction->created_at->format('d M Y H:i') }}</dd>
        <dt class="col-sm-2">Total</dt><dd class="col-sm-10">Rp {{ number_format($transaction->total, 0, ',', '.') }}</dd>
        <dt class="col-sm-2">Address</dt><dd class="col-sm-10">{{ $transaction->address }}</dd>
    </dl>

    <table class="table">
        <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach ($transaction->details as $d)
                <tr>
                    <td>{{ $d->name }}</td>
                    <td>Rp {{ number_format($d->price, 0, ',', '.') }}</td>
                    <td>{{ $d->quantity }}</td>
                    <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('history') }}" class="btn btn-blue">View History</a>
    <a href="{{ route('home') }}" class="btn btn-pink">Back to Home</a>
@endsection
