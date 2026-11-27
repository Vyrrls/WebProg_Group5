@extends('layouts.app')

@section('content')
    <h2 class="mb-3">Search Product</h2>

    <form method="GET" action="{{ route('search') }}" class="d-flex gap-2 mb-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search products...">
        <button class="btn btn-pink px-4">Search</button>
    </form>

    @if ($products)
        @include('partials.product-grid')
    @endif
@endsection
