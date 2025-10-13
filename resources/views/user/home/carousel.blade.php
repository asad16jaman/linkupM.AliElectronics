<style>
    .carouselheight{
        height: 520px;
    }

    @media screen and (max-width:500px){
        .carouselheight{
        height: 200px;
    }
    }


</style>
<div class="container-fluid">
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

                            <div class="carousel-item carouselheight position-relative {{ ($loop->index == 0) ? 'active' : '' }}" style="">
                                <img class="position-absolute w-100 h-100" src="{{ $slider->img ? asset('storage/'.$slider->img) : asset('assets/user/img/carousel-1.jpg') }}" style="object-fit: fill;">
                                
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
        </div>
    </div>