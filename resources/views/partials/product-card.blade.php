@props(['product'])

<article class="product-card">
    <a class="product-thumb" href="{{ route('products.show', $product) }}">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @if (! $product->is_in_stock)
            <span class="thumb-flag out">Hết hàng</span>
        @elseif ($product->is_low_stock)
            <span class="thumb-flag">Sắp hết</span>
        @endif
    </a>
    <div class="card-body">
        <span class="category-chip">{{ $product->category->name ?? 'Sản phẩm' }}</span>
        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <div class="price">{{ money($product->price) }}</div>
            <span class="stock-note {{ $product->is_in_stock ? ($product->is_low_stock ? 'low' : 'ok') : 'out' }}">
                <i class="bi bi-box-seam"></i>
                {{ $product->is_in_stock ? 'Còn '.$product->quantity : 'Hết hàng' }}
            </span>
        </div>
        @if ($product->is_in_stock)
            <form method="post" action="{{ route('cart.add') }}" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button class="btn btn-brand btn-sm flex-grow-1" type="submit"><i class="bi bi-bag-plus-fill"></i> Thêm vào giỏ</button>
                <a class="btn btn-outline-brand btn-sm btn-icon" href="{{ route('products.show', $product) }}" aria-label="Xem chi tiết"><i class="bi bi-arrow-up-right"></i></a>
            </form>
        @else
            <button class="btn btn-secondary btn-sm w-100" type="button" disabled><i class="bi bi-slash-circle"></i> Tạm hết hàng</button>
        @endif
    </div>
</article>
