<div class="container-fluid bg-dark mb-0 sticky-top">
    <div class="row px-xl-5">

        <div class="col-lg-3 d-none d-lg-block">
            <a class="btn d-flex align-items-center justify-content-between bg-primary w-100" data-toggle="collapse"
                href="#navbar-vertical" style="height: 45px; padding: 0 30px;">
                <h6 class="text-dark m-0"><i class="fa fa-bars mr-2"></i>Categories</h6>
                <i class="fa fa-angle-down text-dark"></i>
            </a>
            <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0 bg-light"
                id="navbar-vertical" style="width: calc(100% - 30px); z-index: 999;">
                <div class="navbar-nav w-100">
                    @if (count($categories) > 0)
                        @foreach ($categories as $category)
                            <a href="{{ route('all_products', ['catname' => $category->name]) }}"
                                class="nav-item nav-link">{{ $category->name }}</a>
                        @endforeach
                    @else
                        <p style="text-align: center;margin-top: 6px;margin-bottom: 6px;">There is no Category</p>
                    @endif
                </div>
            </nav>
        </div>
        <div class="col-lg-9">
            <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">
                <a href="{{ route('home') }}" class="text-decoration-none d-block d-lg-none">
                    <span>
                        <img style="height: 40px;margin-right:7px"
                            src="{{ asset('storage') . "/" . optional($company)->logo }}"
                            alt="{{ optional($company)->name }}">
                    </span>
                    <!-- Navbar Company Name Is Showing From hare -->
                    <span class="h5 text-uppercase lll" style="color:#ffffff"></span>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="{{ route('home') }}"
                            class="nav-item nav-link {{ ($page == 'home') ? "active" : "" }}">Home</a>
                        <a href="{{ route('all_products') }}"
                            class="nav-item nav-link {{ ($page == 'product') ? "active" : "" }}">Products</a>

                        {{--
                        <div class="nav-item dropdown ">
                            <a href="#" class="nav-link dropdown-toggle {{ ($page=='service') ? " active" : "" }}"
                                data-toggle="dropdown">Services <i class="fa fa-angle-down mt-1"></i></a>
                            <div class="dropdown-menu  rounded-0 border-0 m-0 submenu bg-dark" style="color#fff">
                                @if(count($allservices) > 0)
                                @foreach ($allservices as $service)
                                <a href="{{ route('service_detail',['uid'=>$service->uid]) }}" class="dropdown-item">{{
                                    $service->name }}</a>
                                @endforeach
                                @else
                                <p style="color: #fff; text-align: center;margin-bottom: 5px;">There is No Service</p>
                                @endif
                            </div>
                        </div>
                        --}}

                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle {{ ($page == 'page') ? "active" : "" }}"
                                data-toggle="dropdown">Pages <i class="fa fa-angle-down mt-1"></i></a>
                            <div class="dropdown-menu  rounded-0 border-0 m-0 submenu bg-dark" style="color#fff">
                                <a href="{{ route('misionvision') }}" class="dropdown-item">Mission & Vision</a>
                                <a href="{{ route('chairmanMessage') }}" class="dropdown-item">Chairman Statement</a>
                                <a href="{{ route('allfaq') }}" class="dropdown-item">FAQ</a>
                            </div>
                        </div>

                        <a href="{{ route('about') }}"
                            class="nav-item nav-link {{ ($page == 'about') ? "active" : "" }}">About</a>
                        <a href="{{ route('contact') }}"
                            class="nav-item nav-link {{ ($page == 'contact') ? "active" : "" }}">Contact</a>
                    </div>

                </div>
            </nav>
        </div>
    </div>
</div>