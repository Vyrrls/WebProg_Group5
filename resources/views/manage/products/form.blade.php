{{-- One form for both Create Product and Update Product --}}
@extends('layouts.app')

@php $editing = $product->exists; @endphp

@section('content')
    <h2 class="mb-3">{{ $editing ? 'Update Product' : 'Create Product' }}</h2>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('manage.products.update', $product) : route('manage.products.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Price (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">Select category</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Product Image @if ($editing)<small class="text-muted">(leave empty to keep the current one)</small>@endif</label>
            <input type="file" name="image" accept="image/*" class="form-control">
        </div>

        <button class="btn btn-pink">{{ $editing ? 'Update Product' : 'Save Product' }}</button>
        <a href="{{ route('manage.products') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
@endsection
