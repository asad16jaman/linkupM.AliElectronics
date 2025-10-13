@extends('user.partial.layout')

@section('style')
    <style>
        .categorySearch a {
            color: #000000e0
        }
        .card-img-height {
            height: 170px
        }

        @media screen and (min-width:993px) and (max-width:1200px) {
            .card-img-height {
                height: 170px
            }
        }

        @media screen and (min-width:601px) and (max-width:992px) {
            .card-img-height {
                height: 200px
            }
        }

        @media screen and (max-width:600px) {
            .card-img-height {
                height: 100px
            }
        }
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
@endsection

@section('content')

    <!-- Topbar Start -->
    @include('user.partial.topbar')
    <!-- Topbar End -->

    <!-- Navbar Start -->
    @include('user.partial.navbar', ['page' => 'product'])
    <!-- Navbar End -->

    <!-- Breadcrumb Start -->
    <div class="container-fluid mt-2">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="#">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Products</a>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Shop Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <!-- Shop Sidebar Start -->
            <div class="col-lg-3 col-md-4">
                <!-- Price Start -->
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-white pr-3">Filter by
                        Category</span></h5>
                <div class="bg-light p-4 mb-30 categorySearch" style="margin-top:43px">
                    <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                        <label class="custom-control-label" for="price-all">
                            <a href="{{ route('all_products') }}">All Category</a>
                        </label>
                    </div>
                    @foreach ($categories as $category)
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <a href="{{ route('all_products', ['catname' => $category->name]) }}">{{ $category->name }}</a>
                        </div>
                    @endforeach

                </div>
                <!-- Price End -->
            </div>
            <!-- Shop Sidebar End -->
            <!-- Shop Product Start -->
            <div class="col-lg-9 col-md-8">
                <div class="row pb-3">
                    <div class="col-12 pb-1">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <button class="btn btn-sm btn-light"><i class="fa fa-th-large"></i></button>
                                <button class="btn btn-sm btn-light ml-2"><i class="fa fa-bars"></i></button>
                            </div>
                            <div class="ml-2">
                                <form action="">
                                    <input type="text" value="{{ request()->query('search') }}" name="search"
                                        class="form-control" placeholder="Search By Name" id="">
                                </form>
                            </div>
                        </div>
                    </div>
                    @foreach ($allProduct as $product)
                        <div class="col-lg-3 col-md-4 col-6 pb-1">

                            <a style="text-decoration:none" href="{{ route('product.detail', ['uid' => $product->uid]) }}">
                                <div class="product-item mb-4 rounded" style="border:2px solid #d9d6ca;background: #ffffff;">

                                    <div class="product-img position-relative overflow-hidden card-img-height">
                                        <img class="img-fluid w-100 h-100" src="{{ asset('storage/' . $product->picture) }}"
                                            alt="{{ $product->name }}">
                                        <div class="product-action">
                                        </div>
                                    </div>
                                    <div class="text-center py-4">
                                        <p class="h6 text-decoration-none text-truncate text-dark" style="padding: 0px 10px;">
                                            {{ $product->name }}</p>
                                        <div class="d-flex align-items-center justify-content-center mt-2">
                                            <a class="text-decoration-none text-truncate text-dark"
                                                href="{{ route('product.detail', ['uid' => $product->uid]) }}">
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
                                        <div>
                                            <a style="margin-top:10px"
                                                href="{{ route('product.detail', ['uid' => $product->uid]) }}"
                                                class="btn btn-dark">View Detail</a>
                                        </div>
                                    </div>
                                </div>
                            </a>

                        </div>
                    @endforeach
                    <div class="col-12">
                        <nav>
                            <ul class="pagination justify-content-end">
                                <li class="page-item">
                                    @if($allProduct->previousPageUrl())
                                        <a class="page-link" href="{{ $allProduct->previousPageUrl() }}">Previous</span></a>
                                    @endif
                                </li>
                                <li class="page-item">
                                    @if($allProduct->nextPageUrl())
                                        <a class="page-link" href="{{ $allProduct->nextPageUrl() }}">Next</a>
                                    @endif
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- Shop Product End -->
        </div>
    </div>
    <!-- Shop End -->

    <!-- Footer Start -->
    @include('user.partial.footer')
    <!-- Footer End -->

@endsection