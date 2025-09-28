<div class="container-fluid bg-dark text-secondary mt-0">
        <div class="row px-xl-5 pt-4">
            <div class="col-lg-4 col-md-12 mb-5 pr-3 pr-xl-5">
                @if($company && $company->address)
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>{{ optional($company)->address }}</p>
                @endif
                
                 @if($company && $company->email)
                    <p class="mb-2"><i class="fa fa-envelope text-primary mr-3"></i>{{ optional($company)->email }}</p>
                 @endif
                
                @if($company && $company->phone)
                    <p class="mb-0"><i class="fa fa-phone-alt text-primary mr-3"></i>{{ optional($company)->phone }}</p>
                @endif

                <h6 class="text-secondary text-uppercase mt-4 mb-3">Follow Us</h6>
                        <div class="d-flex">
                            <a class="btn btn-primary btn-square mr-2" target="_blank" href="{{ optional($company)->twiter }}"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-primary btn-square mr-2" target="_blank" href="{{ optional($company)->facebook }}"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-primary btn-square mr-2" target="_blank" href="https://web.wechat.com/{{ optional($company)->linkdin }}"><i class="fab fa-weixin"></i></a>
                            <a class="btn btn-primary btn-square" target="_blank" href="https://wa.me/{{ optional($company)->instagram }}"> <i class="fab fa-whatsapp"></i></a>
                        </div>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <h5 class="text-secondary text-uppercase mb-4">Important Link</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2" href="{{ route('home') }}"><i class="fa fa-angle-right mr-2"></i>Home</a>
                            <a class="text-secondary mb-2" href="{{ route('all_products') }}"><i class="fa fa-angle-right mr-2"></i>Products</a>
                            <a class="text-secondary mb-2" href="{{ route('about') }}"><i class="fa fa-angle-right mr-2"></i>About</a>
                            <a class="text-secondary mb-2" href="{{ route('contact') }}"><i class="fa fa-angle-right mr-2"></i>Contact</a>
                            <a class="text-secondary mb-2" href="{{ route('chairmanMessage') }}"><i class="fa fa-angle-right mr-2"></i>Chairman Statement</a>
                            
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-2">
                        <h5 class="text-secondary text-uppercase mb-4">Get In Touch</h5>
                    <p class="mb-4">{{ optional($company)->footer_text }}</p>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="row border-top mx-xl-5 py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
            <div class="col-md-6 px-xl-0">
                <p class="mb-md-0 text-center text-md-left w-100 text-secondary">
                    &copy;Domain. All Rights Reserved. {{ optional($company)->name }}
                </p>
            </div>
            <div class="col-md-6 px-xl-0 text-center text-md-right">
                <!-- <img class="img-fluid" src="img/payments.png" alt=""> -->
            </div>
        </div>
    </div>