@if ($product->image)
    {{-- demo products: full URL or a file in public/images; admin uploads: a path on the public disk --}}
    @php
        $src = str_starts_with($product->image, 'http') ? $product->image
            : (str_starts_with($product->image, 'images/') ? asset($product->image) : asset('storage/'.$product->image));
    @endphp
    <img src="{{ $src }}" alt="{{ $product->name }}" class="{{ $class ?? 'product-img' }}" loading="lazy">
@else
    <div class="img-placeholder">{{ mb_substr($product->name, 0, 1) }}</div>
@endif
