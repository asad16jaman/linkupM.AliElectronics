@extends('user.partial.layout')

@section('content')


    <!-- Topbar Start -->
    <!-- include('user.partial.topbar') -->
    <!-- Topbar End -->


    <!-- Navbar Start -->
     <!-- include('user.partial.navbar',['page'=>'home']) -->
    <!-- Navbar End -->


    <!-- Carousel Start -->
        <!-- include('user.home.carousel',compact('sliders')) -->
    <!-- Carousel End -->

    <!-- Featured Start -->
    <div class="container-fluid pt-3">
        <div class="row px-xl-5 pb-0">
            <div class="col-lg-4 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-0" style="padding: 30px;">
                    <h1 class="fa fa-check text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Quality Product</h5>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12 pb-0">
                <div class="d-flex align-items-center bg-light mb-0" style="padding: 30px;">
                    <h1 class="fas fa-exchange-alt text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Genuine Spare Parts</h5>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12 pb-0">
                <div class="d-flex align-items-center bg-light mb-0" style="padding: 30px;">
                    <h1 class="fa fa-phone-volume text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">24/7 Support</h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Featured End -->

    <!-- Categories Start -->
    <div class="container-fluid pt-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Categories</span></h2>
        <div class="row px-xl-5 pb-3">

            @foreach ($categories as $category)
                <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                    <a class="text-decoration-none" href="{{ route('all_products',['catname'=>$category->name]) }}">
                        <div class="cat-item d-flex align-items-center mb-4">
                            <div class="overflow-hidden" style="width: 100px; height: 100px;">
                                <img class="img-fluid" src="{{ asset('storage/'.$category->img) }}" alt="" style="width: 100%;height: 100%;object-fit: fill;">
                            </div>
                            <div class="flex-fill pl-3">
                                <h6>{{ $category->name }}</h6>
                                <small class="text-body"> {{ $category->totalProducts() }} Products</small>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

            
            
        </div>
    </div>
    <!-- Categories End -->


    <!--Featured Products Start -->
    <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Featured Products</span></h2>
        <div class="row px-xl-5">
            
        @foreach ($f_products as $product)
        
        
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <div class="product-item bg-light mb-4">
                    <div class="product-img position-relative overflow-hidden" style="height:225px">
                        <img class="img-fluid w-100" src="{{ asset('storage/'.$product->picture) }}" alt="{{ $product->name }}">
                        <div class="product-action">
                            <!-- <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-shopping-cart"></i></a>
                            <a class="btn btn-outline-dark btn-square" href=""><i class="far fa-heart"></i></a>
                            <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-sync-alt"></i></a>
                            <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-search"></i></a> -->
                        </div>
                    </div>

                    <div class="text-center py-4">
                        <a class="h6 text-decoration-none text-truncate" href="{{ route('product.detail',['uid'=>$product->uid]) }}">{{ $product->name }}</a>
                        <div class="d-flex align-items-center justify-content-center mt-2">
                            
                        </div>
                       
                    </div>
                </div>
            </div>

        @endforeach

        </div>
    </div>
    <!-- Products End -->


  


    <!-- Products Start -->
    <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Products</span></h2>
        <div class="row px-xl-5">
            @foreach ($products as $product)
            
            
                <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                    <div class="product-item bg-light mb-4">
                        <div class="product-img position-relative overflow-hidden" style="height:225px">
                            <img class="img-fluid w-100" src="{{ asset('storage/'.$product->picture) }}" alt="{{ $product->name }}">
                        </div>
                        <div class="text-center py-4">
                            <a class="h6 text-decoration-none text-truncate" href="{{ route('product.detail',['uid'=>$product->uid]) }}">{{ $product->name }}</a>
                            <div class="d-flex align-items-center justify-content-center mt-2">
                                
                            </div>
                            
                        </div>
                    </div>
                </div>

            
            @endforeach
           
           
            
        </div>
    </div>
    <!-- Products End -->


    <!-- Vendor Start -->
    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel vendor-carousel">
                    @foreach ($clients as $client)
                        <div class="bg-light p-4">
                            <img style="width: 100%;height:41px" src="{{ asset('storage/'.$client->img) }}" alt="">
                        </div>
                    @endforeach
                    
                    
                </div>
            </div>
        </div>
    </div>
    <!-- Vendor End -->


    <!-- Footer Start -->
    <!-- include('user.partial.footer') -->
    <!-- Footer End -->


@endsection