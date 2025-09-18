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
     @include('user.partial.navbar',['page' => 'service'])
    <!-- Navbar End -->
     
    <!-- Breadcrumb Start -->
    <div class="container-fluid mt-2">
        
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="{{ route('home') }}">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Service</a>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <div class="container">
        <div class="row">
            <h3 class=" text-center w-100 mb-4">{{ $service->title }}</h3>
        </div>
        <div class="row mb-4">
            <div class="col-12 col-md-6" style="text-align:justify">
                {!! $service->description !!}
            </div>
            <div class="col-12 col-md-6">
                <img class="img-fluid" src="{{ asset('storage').'/'.optional($service)->img }}" alt="">
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-lg-6 col-12 d-none d-lg-block">
                <img src="{{ asset('assets/user/img/service.jpg') }}" class="img-fluid" alt="">
            </div>
            <div class="col-lg-6 mb-2 col-12">
                <h1 class="text-center mt-3">You Want This Service</h1>
                <div class="contact-form bg-light p-30">
                    <div id="success"></div>
                    <form method="post" action="">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <div class="control-group">
                            <input type="text" class="form-control @error('name') is-invalid
                            @enderror" name="name" placeholder="Your Name" value="{{ old('name') }}"
                                 data-validation-required-message="Please enter your name" />
                            @error('name')
                            <p class="help-block text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                       
                        <div class="control-group mt-2">
                            <input type="text" class="form-control @error('phone') is-invalid
                            @enderror" name="phone" placeholder="Your Phone" value="{{ old('phone') }}"
                                 data-validation-required-message="Please enter your Phone" />
                            @error('phone')
                            <p class="help-block text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="control-group mt-2">
                            <input type="text" class="form-control @error('subject')
                            @enderror" name="subject" value="{{ old('subject') }}" placeholder="Subject"
                                 data-validation-required-message="Please enter a subject" />
                            @error('subject')
                            <p class="help-block text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- required="required" -->
                        <div class="control-group mt-2">
                            <textarea class="form-control @error('message') is-invalid
                            @enderror" rows="4" name="message" placeholder="Message"
                                data-validation-required-message="Please enter your message">{{ old('message') }}</textarea>
                            @error('message')
                            <p class="help-block text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <button class="btn btn-primary py-2 px-4 mt-2" type="submit" id="sendMessageButton">Send
                                Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

  




   


    


    <!-- Footer Start -->
    @include('user.partial.footer')
    <!-- Footer End -->


@endsection