{{-- Shared by Home and Search: expects a paginator in $products --}}
@if ($products->isEmpty())
    <div class="alert alert-info">No product found.</div>
@else
    <div class="row g-3">
        @foreach ($products as $product)
            <div class="col-md-3">
                <div class="card h-100">
                    @include('partials.product-image')
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">{{ $product->name }}</h6>
                        <small class="text-muted">{{ $product->category->name }}</small>
                        <strong class="mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                        <small class="mb-2">Stock: {{ $product->stock }}</small>
                        <div class="mt-auto d-grid gap-2">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-blue btn-sm">Detail</a>
                            @if (auth()->user()?->role === 'member')
                                <form method="POST" action="{{ route('cart.store') }}" class="d-grid">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button class="btn btn-pink btn-sm" @disabled($product->stock < 1)><i class="bi bi-cart-plus"></i> Add to Cart</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endif
