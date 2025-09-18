<div class="col-lg-3 col-md-4 col-sm-6 pb-1">
    <div class="product-item mb-4" style="background:#F3F2EC">
        <div class="product-img position-relative overflow-hidden" style="height:225px">
            <img class="img-fluid w-100" src="{{ asset('storage/' . $product->picture) }}" alt="{{ $product->name }}">
            <div class="product-action">
            </div>
        </div>

        <div class="text-center py-4">
            <a class="h6 text-decoration-none text-truncate"
                href="{{ route('product.detail', ['uid' => $product->uid]) }}">{{ $product->name }}</a>
            <div class="d-flex align-items-center justify-content-center mt-2">
            </div>
        </div>
    </div>
</div>