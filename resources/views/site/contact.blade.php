<x-layouts.guest page-title="Contact Us">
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
                                <span class="sub-title">Contact Us</span>
                                <form action="{{ route('savecontactrequest') }}" class="mt-4" method="post">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <input type="text" class="form-control" name="name"
                                                        id="name" placeholder="Name*" value="{{ old('name') }}"
                                                        aria-label="" aria-describedby="">
                                                    @error('name')
                                                        <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6">
                                                    <input type="text" class="form-control" name="company_name"
                                                        id="company_name" placeholder="Company Name"
                                                        value="{{ old('company_name') }}" aria-label=""
                                                        aria-describedby="">
                                                    @error('company_name')
                                                        <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <input type="text" class="form-control" name="contact"
                                                        id="contact" placeholder="Contact*"
                                                        value="{{ old('contact') }}" aria-label="" aria-describedby="">
                                                    @error('contact')
                                                        <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6">
                                                    <input type="email" class="form-control" name="email"
                                                        id="email" placeholder="Email" value="{{ old('email') }}"
                                                        aria-label="Email" aria-describedby="email-addon">
                                                    @error('email')
                                                        <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="col-lg-12">
                                                <textarea class="form-control" name="message" id="message" placeholder="Message" rows="4">{{ old('message') }}</textarea>
                                                @error('message')
                                                    <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>

                                    </div>
                                    <div class="mb-3">
                                        <div class="col-lg-3">
                                            <button type="submit"
                                                class="btn btn-register w-100 mt-4 mb-0">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <h4>We will get back to you!</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.guest>
