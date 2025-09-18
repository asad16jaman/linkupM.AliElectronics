@extends('user.partial.layout')

@section('style')
    <style>
        .aboutContent p {
            text-align: justify;
        }
        .leftImgDiv {
            width: 50%;
            height: auto;
            float: right;
            padding-left: 20px;
            padding-bottom: 10px;
        }
        .contentdiv p {
            text-align: justify;
        }
        @media only screen and (max-width: 768px) {
            .leftImgDiv {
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
    @include('user.partial.navbar', ['page' => 'page'])
    <!-- Navbar End -->

    <!-- Breadcrumb Start -->
    <div class="container-fluid mt-2">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light">
                    <a class="breadcrumb-item text-dark" href="{{ route('home') }}">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">FAQs</a>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <div class="container">
        <div class="row py-5">
            <div class="col-lg-6 col-md-12">
                <h1 class="text-white">
                    <!-- Commonly Asked Questions -->
                    Get the Answers to Common Questions
                </h1>
                <div class="accordion shadow" id="accordionExample">
                    @foreach ($allFaqs as $faq)
                        <div class="card">
                            <div class="card-header " id="headingOne" style="padding: 0.4rem 1.25rem;">
                                <h2 class="mb-0 w-100 ">
                                    <button  style="color:black!important" class="btn  btn-block text-left d-flex justify-content-between" type="button" data-toggle="collapse"
                                        data-target="#collapse{{ $loop->iteration }}" aria-expanded="true" aria-controls="collapse{{ $loop->iteration }}">
                                        <p style="margin-bottom: 0px;">
                                            {{ $faq->question }}
                                        </p>
                                        <i class="fa fa-angle-down mt-1"></i>
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse{{ $loop->iteration }}" class="collapse" aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6 col-12 mt-5 mt-lg-0">
                <div class="contact-form bg-light p-30">
                    <div id="success"></div>
                    <form method="post" action="{{ route('contact') }}">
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
        </div>
    </div>

    <!-- Footer Start -->
    @include('user.partial.footer')
    <!-- Footer End -->
@endsection