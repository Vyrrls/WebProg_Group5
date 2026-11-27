@extends('layouts.app')

@section('content')
    <h2 class="mb-3">Product List</h2>

    @if (session('last_search'))
        <div class="alert alert-info">Last search: {{ session('last_search') }}</div>
    @endif

    <form method="GET" action="{{ route('search') }}" class="d-flex gap-2 mb-4">
        <input type="text" name="q" class="form-control" placeholder="Search products...">
        <button class="btn btn-pink px-4">Search</button>
    </form>

    @include('partials.product-grid')
@endsection
