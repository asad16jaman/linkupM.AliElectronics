<div class="container-fluid mb-3">
         <!-- px-xl-5 -->
        <div class="row">
            <div class="col-lg-12" style="padding-left:0px!important;padding-right:0px!important">
                <div id="header-carousel" class="carousel slide carousel-fade mb-30 mb-lg-0" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#header-carousel" data-slide-to="0" class="active"></li>
                        <li data-target="#header-carousel" data-slide-to="1"></li>
                        <li data-target="#header-carousel" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        @foreach ($sliders as $slider)

                            <div class="carousel-item position-relative {{ ($loop->index == 0) ? 'active' : '' }}" style="height: 520px;">
                                <img class="position-absolute w-100 h-100" src="{{ $slider->img ? asset('storage/'.$slider->img) : asset('assets/user/img/carousel-1.jpg') }}" style="object-fit: cover;">
                                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                    <div class="p-3" style="max-width: 700px;">
                                        <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown">{{ $slider->title }}</h1>
                                        <p class="mx-md-5 px-5 animate__animated animate__bounceIn">
                                            {{ $slider->description }}
                                        </p>
                                        <!-- <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="#">Shop Now</a> -->
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
        </div>
    </div>