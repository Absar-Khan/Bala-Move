<x-layouts.guest page-title="Book Demo">
    <section id="ft-about-2" class="ft-demo-section">
        <div class="container">
            <div class="ft-about-content-2">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="ft-about-img-2-wrapper position-relative">
                            <div class="ft-about-img-2">
                                <img src="{{ asset('website/assets/img/Demo-image.webp') }}" style="max-width: 70%;"
                                    alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-4">
                        @include('common.alert')
                        <div class="ft-about-text-wrapper-2">
                            <div class="ft-section-title-2 headline pera-content">
                                <span class="sub-title">Book A Demo</span>
                                <h2>Let's get started!</h2>
                                <p>Subscribe our newsletter to get our
                                    latest update & news
                                </p>
                                <form action="{{ route('savedemorequest') }}" class="mt-4" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3">
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" name="name" id="name"
                                                    placeholder="Name*" value="" aria-label=""
                                                    aria-describedby="">
                                                @error('name')
                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="col-lg-8">
                                                <input type="email" class="form-control" name="email" id="email"
                                                    placeholder="Email*" value="" aria-label="Email"
                                                    aria-describedby="email-addon">
                                                @error('email')
                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" name="company_name"
                                                    id="company_name" placeholder="Company Name" value=""
                                                    aria-label="" aria-describedby="">

                                                @error('company_name')
                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="mb-3">
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control" name="contact" id="contact"
                                                    placeholder="Contact*" value="" aria-label=""
                                                    aria-describedby="">

                                                @error('contact')
                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>

                                        </div>


                                    </div>
                                    <div class="mb-3">
                                        <div class="col-lg-8">
                                            <button type="submit"
                                                class="btn btn-register w-100 mt-4 mb-0">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.guest>
