<footer id="ft-footer-3" class="ft-footer-section-3" style="background-color:black;">
    <div class="ft-newslatter-section-3">
        <div class="container">
            <div class="ft-newslatter-content-3 d-flex justify-content-between align-items-center">
                <div class="ft-newslatter-text headline">
                    <h3>Looking for the Packing & Moving CRM?</h3>
                    <span>As a app web crawler expert, We will help to organize.</span>
                </div>
                <div class="ft-newslatter-btn position-relative">
                    <a class="d-flex align-items-center justify-content-center text-uppercase"
                        href="{{ route('bookdemo') }}">Book a Demo</a>
                </div>
            </div>
        </div>
    </div>
    <div class="ft-footer-widget-wrapper-3">
        <div class="container">
            <div class="ft-footer-content-wrap-3">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="ft-footer-widget">
                            <div class="ft-footer-logo-widget headline pera-content">
                                <div class="ft-footer-logo">
                                    <x-logo />
                                </div>
                                <p>We work with a passion of taking challenges and creating new ones in advertising
                                    sector.</p>
                                <a class="footer-logo-btn text-center text-uppercase"
                                    href="{{ route('contact') }}">Contact Us</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="ft-footer-widget">
                            <div class="ft-footer-newslatter-widget pera-content headline">
                                <div class="ft-footer-info-widget ul-li ">
                                    <h3 class="widget-title">Open Hours:</h3>
                                    <ul>
                                        <li>
                                            <i class="fas fa-map-marker-alt"></i>
                                            <a href="">24/7 Support</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="ft-footer-widget">
                            <div class="ft-footer-newslatter-widget pera-content headline">
                                <div class="ft-footer-info-widget ul-li ">
                                    <h3 class="widget-title">Official Info:</h3>
                                    <ul>
                                        <li>
                                            <i class="fas fa-map-marker-alt"></i>
                                            <a href="">{{ $setting->default_country }}</a>
                                        </li>
                                        <br>
                                        <li>
                                            <i class="fa fa-envelope"></i><a
                                                href="mail-to:{{ $setting->email }}">{{ $setting->email }}</a>
                                        </li>
                                    </ul>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ft-footer-copyright text-center">
                    <span>© <?php echo date('Y'); ?> <a href="{{ config('app.url') }}"> {{ config('app.name') }} </a>. All
                        rights reserved.
                        <?php echo config('app.name', 'Multi Vendor Transport'); ?>.</span>
                </div>
            </div>
        </div>
    </div>
</footer>

@include('layouts.guest.scripts')

@yield('scripts')

</body>

</html>
