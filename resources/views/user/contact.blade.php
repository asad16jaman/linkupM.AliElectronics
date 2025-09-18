@extends('user.partial.layout')

@section('style')
<style>
    .iframcontainer > iframe{
        width: 100%!important;
    }
</style>
@endsection

@section('content')


    <!-- Topbar Start -->
    @include('user.partial.topbar')
    <!-- Topbar End -->


    <!-- Navbar Start -->
     @include('user.partial.navbar',['page'=>'contact'])
    <!-- Navbar End -->


   


    <!-- Breadcrumb Start -->
    <!-- Breadcrumb Start -->
    <div class="container-fluid mt-2">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="{{ route('home') }}">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Contact</a>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->
    <!-- <div class="container-fluid bg-breadcrumb">
            <div class="bg-breadcrumb-single"></div>
            <div class="container text-center py-3" style="max-width: 900px;">
                <h1 class="text-white  mb-4 wow fadeInDown" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInDown;">Contact</h1>
                <ol  class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInDown;background:transparent">
                    <li class="breadcrumb-item text-white"><a href="https://dyeartisansltd.com" style="color: black;">Home</a></li>
                    <li class="breadcrumb-item active text-primary">Contact</li>
                </ol>
            </div>
    </div> -->
    <!-- Breadcrumb End -->


    <!-- Contact Start -->
    <div class="container-fluid">
        <h2 style="overflow:hidden" class="section-title position-relative text-uppercase mx-xl-5 mb-2 "><span class="bg-secondary pr-3 bg-red text-white">Contact Us</span></h2>
        <div class="row px-xl-5">
            <div class="col-lg-8 mb-2 col-12">
                <div class="contact-form bg-light p-30">
                    <div id="success"></div>
                    <form method="post" action="">
                        @csrf
                        <div class="control-group">
                            <input type="text" class="form-control @error('name') is-invalid
                            @enderror" name="name" placeholder="Your Name" value="{{ old('name') }}"
                                 data-validation-required-message="Please enter your name" />
                            @error('name')
                            <p class="help-block text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="control-group mt-2">
                            <input type="email" class="form-control  @error('email') is-invalid
                            @enderror" name="email" placeholder="Your Email" value="{{ old('email') }}"
                                 data-validation-required-message="Please enter your email" />
                            @error('email')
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
            <div class="col-lg-4 mb-2 col-12">
                <div class="bg-light p-30 mb-3">
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>{{ optional($company)->address }}</p>
                    <p class="mb-2"><i class="fa fa-envelope text-primary mr-3"></i>{{ optional($company)->email." , ".optional($company)->email2 }}</p>
                    <p class="mb-2"><i class="fa fa-phone-alt text-primary mr-3"></i>{{ optional($company)->phone.','.optional($company)->phone2 }}</p>
                </div>
            </div>
            <div class="col-lg-12 mb-0">
                <div class="bg-light p-30 mb-30 iframcontainer">
                   
                    {!! optional($company)->map !!}
                </div>
                
            </div>
        </div>
    </div>
    <!-- Contact End -->



  






    <!-- Footer Start -->
    @include('user.partial.footer')
    <!-- Footer End -->


@endsection