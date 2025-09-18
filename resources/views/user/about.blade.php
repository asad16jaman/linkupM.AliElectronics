@extends('user.partial.layout')

@section('style')
    <style>
        .aboutContent p{
            text-align: justify;
        }
        .leftImgDiv{
            width: 50%;height: auto;float: right;
            padding-left: 20px;
            padding-bottom: 10px;
        }
        .contentdiv p{
            text-align: justify;
        }
        @media only screen and (max-width: 768px) {
            .leftImgDiv{
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
@endsection

@section('content')


    <!-- Topbar Start -->
    @include('user.partial.topbar')
    <!-- Topbar End -->


    <!-- Navbar Start -->
     @include('user.partial.navbar',['page'=>'about'])
    <!-- Navbar End -->
     
    <!-- Breadcrumb Start -->
    <div class="container-fluid mt-2">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="{{ route('home') }}">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">about</a>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <div class="container my-5">
            <div class="wrapper">
                <div class="content">
                    <div class="contentdiv text-white" style="overflow:hidden">
                        <div class="leftImgDiv">
                             <img src="{{ asset('storage').'/'.optional($aboutdetail)->picture }}" style="width:100%;height:auto;object-fit:cover;"
                            alt="Cosmetics"> 
                        </div>
                         <!-- <h1> optional($aboutdetail)->title  }}</h1> -->
                         <p class="aboutContent text-white" style="text-align:justify!important">
                            {!! optional($aboutdetail)->about  !!}
                        </p>
                    </div>
                </div>
            </div>
        </div>

    <!-- Footer Start -->
    @include('user.partial.footer')
    <!-- Footer End -->


@endsection