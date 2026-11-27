@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-md-5">
            @include('partials.product-image', ['class' => 'detail-img rounded'])
        </div>
        <div class="col-md-7">
            <h2>{{ $product->name }}</h2>
            <p class="text-muted mb-1">{{ $product->category->name }}</p>
            <h4>Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
            <p>Stock: {{ $product->stock }}</p>
            <p>{{ $product->description }}</p>

            @guest
                <a href="{{ route('login') }}" class="btn btn-pink">Login to Buy</a>
            @endguest

            @if (auth()->user()?->role === 'member')
                <form method="POST" action="{{ route('cart.store') }}" class="d-flex gap-2" style="max-width: 320px">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="number" name="quantity" value="{{ old('quantity', 1) }}" class="form-control" placeholder="Quantity">
                    <button class="btn btn-pink text-nowrap">Add to Cart</button>
                </form>
            @endif
        </div>
    </div>
@endsection
