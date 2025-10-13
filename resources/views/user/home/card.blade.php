<style>
    .detail-btn{
        background-color: #131010ef;
        border: none;
        padding: 7px 10px;
        text-decoration: none;
        margin-top: 7px;
        color: #ffffff;
        border-radius: 5px;
        transition: 0.5s;
    }
    .detail-btn:hover{
        background-color: #0ee090ff;
        color: #ffffff!important;
        text-decoration: none;
    }
</style>
<div class="col-lg-3 col-xl-2 col-md-4 col-6 pb-1">
    <!-- background: #F3F2EC; -->
    <a style="text-decoration:none" href="{{ route('product.detail', ['uid' => $product->uid]) }}">
    <div class="product-item mb-4 rounded shadow" style="border:2px solid #d9d6ca;background: #ffffff;">
         
        <div class="product-img position-relative overflow-hidden card-img-height">
            <img class="img-fluid w-100 h-100" src="{{ asset('storage/' . $product->picture) }}" alt="{{ $product->name }}">
            <div class="product-action">
            </div>
        </div>
        <div class="text-center py-4">
                <p class="h6 text-decoration-none text-truncate text-dark" style="padding: 0px 10px;">{{ $product->name }}</p>
            <div class="d-flex align-items-center justify-content-center mt-2">
                <a class="text-decoration-none text-truncate text-dark" href="{{ route('product.detail', ['uid' => $product->uid]) }}">
                    <small style="height: 17px;display: inline-block;">
                    @if($product->sell_price)
                         {{ $product->sell_price }} &#x09F3;
                    @endif
                    </small>
                     <del style="color: red">
                    @if($product->price)
                        {{ $product->price }} &#x09F3;
                    @endif
                    </del>
                   
                </a>
            </div>
            <div class="mt-3">
                <a style="margin-top:10px" href="{{ route('product.detail', ['uid' => $product->uid]) }}" class=" detail-btn">View Detail</a>
            </div>
        </div>
    </div>
    </a>
</div>