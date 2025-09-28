<div class="container-fluid">
    <div class="row bg-dark d-none d-lg-flex  px-xl-5">
        <div class="col-12 d-flex justify-content-center">
            <div class="d-inline-flex align-items-center h-100">
               <a class="text-body mr-3 text-white" href="{{ route('about') }}">About</a>
                <a class="text-body mr-3 text-white" href="{{ route('contact') }}">Contact</a>
                <a class="text-body mr-3 text-white" href="{{ route('allfaq') }}">Faqs</a>
                <!-- <p class="m-0 text-white">Quick Contact : <span>{{ optional($company)->phone }}</span></p> -->
            </div>
        </div>
    </div>

    <!-- topbar second is hare -->
    <div class="row align-items-center bg-light py-2 px-xl-5 d-none d-lg-flex" style="background:#F3F2EC">
        <div class="col-lg-4">
            <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center">
                <span>
                    <img style="height: 40px;margin-right:7px" src="{{ asset('storage') . "/" . optional($company)->logo }}"
                        alt="{{ optional($company)->name }}">
                </span>
                <span class="h5 text-uppercase text-dark lll" id="typeAnimation"
                    style="color:black;margin-bottom:0px"></span>
            </a>
        </div>
        <div class="col-lg-4 col-6 text-left">
            <form action="{{ route('all_products') }}">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search for products">
                    <div class="input-group-append">
                        <span class="input-group-text bg-transparent text-blue">
                            <i class="fa fa-search"></i>
                        </span>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-lg-4 col-6 text-right">
            {{--
            <p class="m-0">Quick Contact</p>
            <h6 style="font-size: 14px;" class="m-0">{{ optional($company)->phone }}</h6>
            --}}

            <div class="d-flex justify-content-end">
               <a class="btn bg-dark text-white btn-square mr-2" target="_blank" href="{{ optional($company)->facebook }}">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a class="btn bg-dark text-white btn-square mr-2" target="_blank" href="https://wa.me/{{ optional($company)->instagram }}">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a class="btn bg-dark text-white btn-square mr-2" target="_blank" href="https://web.wechat.com/{{ optional($company)->linkdin }}">
                   <i class="fab fa-weixin"></i>
                </a>
                <a class="btn bg-dark text-white btn-square" target="_blank" href="{{ optional($company)->twiter }}">
                        <i class="fab fa-twitter"></i>
                </a>
            </div>
        </div>
    </div>
</div>