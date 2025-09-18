@extends('user.partial.layout')

@section('style')
    <style>
        .categorySearch a{
            color: #000000e0
        }
    </style>
@endsection

@section('content')


    <!-- Topbar Start -->
    @include('user.partial.topbar')
    <!-- Topbar End -->


    <!-- Navbar Start -->
     @include('user.partial.navbar',['page'=>'product'])
    <!-- Navbar End -->

    <!-- Breadcrumb Start -->
    <div class="container-fluid mt-2">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="#">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Product Detail</a>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Detail Start -->
    <div class="container-fluid pb-5">
        <div class="row px-xl-5">
            <div class="col-lg-5 mb-30">
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner bg-light">

                        <div class="carousel-item active">
                            <img class="w-100 h-100" src="{{ asset('storage/'.$product->picture) }}" alt="Image">
                        </div>

                        <!-- <div class="carousel-item">
                            <img class="w-100 h-100" src="img/product-2.jpg" alt="Image">
                        </div>
                        <div class="carousel-item">
                            <img class="w-100 h-100" src="img/product-3.jpg" alt="Image">
                        </div>
                        <div class="carousel-item">
                            <img class="w-100 h-100" src="img/product-4.jpg" alt="Image">
                        </div> -->

                    </div>


                    <!-- next and prev button starte -->
                    <!-- <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                        <i class="fa fa-2x fa-angle-left text-dark"></i>
                    </a>
                    <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                        <i class="fa fa-2x fa-angle-right text-dark"></i>
                    </a> -->
                    <!-- next and prev button end -->


                </div>
            </div>

            <div class="col-lg-7 h-auto mb-30">
                <div class="h-100 bg-light p-30">
                    <h3>{{ $product->name }}</h3>
                    <p class="mb-4">{{ $product->sort_description }}</p>
                    <div class="d-flex mb-3">
                        <strong class="text-dark mr-3">Category:</strong>
                        <span>{{ $product->category->name }}</span>
                    </div>
                    <div class="d-flex mb-4">
                        <strong class="text-dark mr-3">Brand:</strong>
                        <span>{{ $product->brand->name }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-4 pt-2">
                        <div class="input-group quantity mr-3" style="width: 130px;">
                            
                        </div>
                        
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="row px-xl-5">
            <div class="col">
                <div class="bg-light p-30">
                    <div class="nav nav-tabs mb-4">
                        <a class="nav-item nav-link text-dark {{ session('p_review') ? '' : 'active' }}" data-toggle="tab" href="#tab-pane-1">Description</a>
                        <a class="nav-item nav-link text-dark {{ session('p_review') ? 'active' : '' }}" data-toggle="tab" href="#tab-pane-3">Reviews ({{ $product->reviewcount() }})</a>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade {{ session('p_review') ? '' : 'show active' }} " id="tab-pane-1">
                            {!! $product->description !!}
                        </div>
                        
                        <div class="tab-pane fade {{ session('p_review') ? 'show active' : ''  }}" id="tab-pane-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="mb-4">{{ $product->reviewcount() }} review for "{{ $product->name }}"</h4>
                                    @foreach ($product->review as $rvw)
                                        <div class="media mb-4">
                                            <img src="{{ asset('assets/user/img/review.jpg') }}" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;">
                                            <div class="media-body">
                                                <!-- 01 Jan 2045 -->
                                                <h6>{{ $rvw->name }}<small> - <i>{{ $rvw->created_at->format('d M Y') }}</i></small></h6>
                                                
                                                <p>{{ $rvw->review }}</p>
                                            </div>
                                            <!-- <a href=""><i class="fa fa-trash"></i></a> -->
                                        </div>
                                    @endforeach
                                    
                                </div>
                                <div class="col-md-6">
                                    <h4 class="mb-4">Leave a review</h4>
                                    <form method="post" action="{{ route('product.review',['uid'=>$product->uid]) }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <div class="form-group">
                                            <label for="message">Your Review *</label>
                                            <textarea id="message" name="review" cols="30" rows="5" class="form-control @error('review') is-invalid
                                            @enderror">{{ old('review') }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Your Name *</label>
                                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid
                                            @enderror" id="name">
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Your Email *</label>
                                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid
                                            @enderror" id="email">
                                        </div>
                                        <div class="form-group mb-0">
                                            <input type="submit" value="Leave Your Review" class="btn btn-primary px-3">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Detail End -->

    

    <!-- Footer Start -->
    @include('user.partial.footer')
    <!-- Footer End -->


@endsection