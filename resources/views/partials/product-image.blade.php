@if ($product->image)
    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="{{ $class ?? 'product-img' }}">
@else
    <div class="img-placeholder">{{ mb_substr($product->name, 0, 1) }}</div>
@endif
