@extends('user.partial.layout')

@section('style')
    <style>
        .fff>* {
            font-size: 12px;
        }

        .vendor-carousel .owl-stage {
            transition-timing-function: linear !important;
        }

        .zoom-img {
            transition: transform 0.5s ease;
        }

        .card:hover .zoom-img {
            transform: scale(0.9);
        }

        .card {
            overflow: hidden;
        }

        .square-box {
            position: relative;
            width: 100%;
            padding-top: 100%;
            overflow: hidden;
            background-color: #b2af97ab !important;
        }

        .square-box img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .card-img-height {
            height: 180px
        }

        @media screen and (min-width:993px) and (max-width:1200px) {
            .card-img-height {
                height: 180px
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
            .nav-link{
                text-align: center;
            }
        }
    </style>
@endsection
@section('content')


    <!-- Topbar Start -->
    @include('user.partial.topbar')
    <!-- Topbar End -->


    <!-- Navbar Start -->
    @include('user.partial.navbar', ['page' => 'home'])
    <!-- Navbar End -->


    <!-- Carousel Start -->
    @include('user.home.carousel', compact('sliders'))
    <!-- Carousel End -->

    <!-- Wellcome Start -->
     @if(!$wellcome->is_hidden)
    <div class="container-fluid bg-light">
        <div class="row px-xl-5 pb-0 py-4 d-flex align-items-stretch">
            <!-- Left Column -->
            <div class="col-lg-8  col-12 d-flex">
                <div class="card w-100">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 col-12 gb-dark d-flex align-items-center">
                                <div class="w-100">
                                    <img style="width:100%;height:150px;object-fit:contain"
                                        src="{{ asset('storage/' . optional($wellcome)->image_1) }}" alt="">
                                    <img class="mt-2 d-none d-md-flex" style="width:100%;height:150px;object-fit:contain"
                                        src="{{ asset('storage/' . optional($wellcome)->image_2) }}" alt="">
                                </div>
                            </div>
                            <div class="col-md-8 col-12 text-justify mt-3 mt-md-0">
                                <h5>{{ optional($wellcome)->title }}</h5>
                                <p style="font-size:12px" class="fff">
                                    {!! optional($wellcome)->note !!}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right Column -->
            <div class="col-lg-4 col-12 mt-3 mt-lg-0 d-flex">
                <div class="card w-100">
                    <div class="card-header" style="background:#cacbd8;color:#2f2b2b;font-weight:700">Message From Chairman
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between">

                        <div class="d-flex justify-content-center align-items-center mb-3">
                            <div style="width:40%;height:100px;overflow:hidden">
                                <img style="width:100%;height:100%;object-fit:contain"
                                    src="{{ asset('storage/' . optional($chairman)->img) }}" alt="">
                            </div>
                            <div style="width: 60%;">
                                <p class="mb-0">{{ optional($chairman)->name }}</p>
                                <small>Chairman</small>
                            </div>
                        </div>

                        <div>
                            <p class="text-justify">
                                @php
                                    $ll = strip_tags($chairman->speech);
                                    $data = Str::words($ll, 50, '...');
                                @endphp
                                {{ $data }}
                            </p>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('chairmanMessage') }}"
                                style="border:0px;background:transparent;color:black;text-decoration:none">
                                Read More >>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
    @endif

    <!-- Wellcome End -->

    <!-- Categories Start -->
    <div class="container-fluid pt-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span
                class="bg-white pr-3">Categories</span></h2>
        <div class="row px-xl-5 pb-3">
            @foreach ($categories as $category)
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 pb-1">
                    <a class="text-decoration-none" href="{{ route('all_products', ['catname' => $category->name]) }}">
                        <div class="card">
                            <div class="card p-3 overflow-hidden">
                                <div class="square-box">
                                    <img style="" src="{{ asset('storage/' . $category->img) }}" class="card-img-top zoom-img"
                                        alt="...">
                                </div>
                                <div class="card-body p-0 text-center mt-2">
                                    <p class="card-text text-dark">{{ $category->name }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Categories End -->



    <!-- Products Start -->
    <div class="container-fluid pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-white pr-3">Products</span>
        </h2>
        <div class="row px-xl-5">
            @foreach ($products as $product)
                @include('user.home.card', compact('product'))
            @endforeach
        </div>
    </div>
    <!-- Products End -->

    <!-- Vendor Start -->
    <div class="container-fluid py-5">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-white pr-3">Clients</span>
        </h2>
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel vendor-carousel py-2">
                    @foreach ($clients as $client)
                        <div class="p-2">
                        
                                <img class="p-2" style="width: 100%;height:100px;box-shadow: 0 .2rem 0.5rem rgb(13 13 13 / 56%) !important" src="{{ asset('storage/' . $client->img) }}" alt="">
                            
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- Vendor End -->

    <!-- Footer Start -->
    @include('user.partial.footer')
    <!-- Footer End -->
@endsection