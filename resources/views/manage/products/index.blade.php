@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Product</h2>
        <a href="{{ route('manage.products.create') }}" class="btn btn-pink">Create Product</a>
    </div>

    @if ($products->isEmpty())
        <div class="alert alert-info">No product found.</div>
    @else
        <table class="table align-middle">
            <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr></thead>
            <tbody>
                @foreach ($products as $p)
                    <tr>
                        <td>{{ $p->code }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->category->name }}</td>
                        <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td>{{ $p->stock }}</td>
                        <td><a href="{{ route('manage.products.edit', $p) }}" class="btn btn-blue btn-sm">Update</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $products->links() }}
    @endif
@endsection
