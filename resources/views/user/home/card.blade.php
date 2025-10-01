<div class="col-lg-3 col-md-4 col-sm-6 pb-1">
    <!-- background: #F3F2EC; -->
    
    <div class="product-item mb-4 rounded" style="border:2px solid #d9d6ca;background: gainsboro;">
        <div class="product-img position-relative overflow-hidden" style="height:300px">
            <img class="img-fluid w-100 h-100" src="{{ asset('storage/' . $product->picture) }}" alt="{{ $product->name }}">
            <div class="product-action">
            </div>
        </div>

        <div class="text-center py-4">
            <a class="h6 text-decoration-none text-truncate text-dark"
                href="{{ route('product.detail', ['uid' => $product->uid]) }}">
                {{ $product->name }}
               
            </a>
            <div class="d-flex align-items-center justify-content-center mt-2">
                <a class="text-decoration-none text-truncate text-dark" href="{{ route('product.detail', ['uid' => $product->uid]) }}">
                    <small style="height: 17px;display: inline-block;">
                    @if($product->sell_price)
                         {{ $product->sell_price }} &#x09F3;
                    @endif
                    </small>
                     <del>
                    @if($product->price)
                        {{ $product->price }} &#x09F3;
                    @endif
                    </del>
                   
                </a>
            </div>
        </div>
    </div>
</div>