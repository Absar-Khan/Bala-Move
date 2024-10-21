@include('layouts.guest.links')

@include('layouts.guest.navigation')

<section id="ft-contact-page" class="ft-contact-page-section page-padding">
    <div class="container">
        <div class="ft-contact-page-content" style="margin-top:8rem;">
            <div class="row">
                <div class="col-lg-3"></div>

                <div class="col-lg-6">
                    @if (Session::has('error'))
                        <div class="mt-3  alert alert-primary alert-dismissible fade show" role="alert">
                            <span class="alert-text text-white">
                                {{ session('error') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                <i class="fa fa-close" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endif

                    <div class="ft-contact-page-form-wrapper headline">
                        <div class="card-header pb-0 text-left bg-transparent">
                            <h1 class="h2">{{ $pageTitle }}</h1>
                            <p class="lead">{{ $subTitle }}</p>
                        </div>

                        {{ $slot }}
                    </div>
                </div>

                <div class="col-lg-3"> </div>
            </div>
        </div>
    </div>
</section>

@include('layouts.guest.footer')
