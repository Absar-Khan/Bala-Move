<header id="ft-header" class="ft-header-section header-style-three">
    <div class="container">
        <div class="ft-header-content position-relative">
            <div class="ft-header-top d-flex justify-content-end ul-li">
                <h6 class="top-head">Packers & Movers Software Solutions</h6>
                @auth
                    <div class="ft-btn-4">
                        <a class="d-flex justify-content-center align-items-center" href="{{ route('auth') }}">Dashboard</a>
                    </div>
                @else
                    <div class="ft-btn-4">
                        <a class="d-flex justify-content-center align-items-center" href="{{ route('login') }}">Login</a>
                    </div>
                    <div class="ft-btn-4">
                        <a class="d-flex justify-content-center align-items-center" href="{{ route('register') }}">Sign
                            Up</a>
                    </div>
                @endauth
            </div>
            <div class="ft-header-main-menu d-flex align-items-center justify-content-between">
                <div class="ft-brand-logo">
                    <x-logo />
                </div>
                <div class="ft-header-main-menu-cta  d-flex align-items-center">
                    <nav class="ft-main-navigation clearfix ul-li">
                        <ul id="ft-main-nav" class="nav navbar-nav clearfix">
                            <li class="">
                                <a href="{{ route('welcome') }}">Home</a>
                            </li>
                            <li><a href="{{ route('welcome') }}#about">About Us</a>
                            <li><a href="{{ route('welcome') }}#service">Services</a>
                        </ul>
                    </nav>
                    <div class="ft-header-cta-btn">
                        <a class="d-flex justify-content-center align-items-center" href="{{ route('bookdemo') }}">Book
                            a Demo</a>
                    </div>
                </div>
            </div>
            <div class="mobile_menu position-relative">
                <div class="mobile_menu_button open_mobile_menu">
                    <i class="fal fa-bars"></i>
                </div>
                <div class="mobile_menu_wrap">
                    <div class="mobile_menu_overlay open_mobile_menu"></div>
                    <div class="mobile_menu_content">
                        <div class="mobile_menu_close open_mobile_menu">
                            <i class="fal fa-times"></i>
                        </div>
                        <div class="m-brand-logo">
                            <x-logo />
                        </div>
                        <nav class="mobile-main-navigation  clearfix ul-li">
                            <ul id="m-main-nav" class="navbar-nav text-capitalize clearfix">
                                <li class="">
                                    <a href="{{ route('welcome') }}">Home</a>
                                </li>
                                <li><a href="#about">About</a></li>
                                <li><a href="#service">Service</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <!-- /Mobile-Menu -->
            </div>
        </div>
    </div>
</header>

<a href="{{ route('bookdemo') }}" class="btn btn-cta-contact">
    <span>Book a Demo</span>
</a>
