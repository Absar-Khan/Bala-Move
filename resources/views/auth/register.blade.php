<x-layouts.login page-title="{{ __('register.register') }}">

    <x-auth.form form-action="{{ route('register') }}" enctype="true">

        <div class="row">
            <div class="col-md-12">
                <x-auth.input-field type="text" name="username" id="username" required="true"
                    place="{{ __('username') }}" val="" extraclasses="mb-3" label="{{ __('Username') }}" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <x-auth.input-field type="text" name="owner_name" id="owner_name" required="true"
                    place="{{ __('Owner Name') }}" val="" extraclasses="mb-3" label="{{ __('Owner Name') }}" />
            </div>
            <div class="col-md-6">
                <x-auth.input-field type="text" name="company_name" id="company_name" required="true"
                    place="{{ __('Company Name') }}" val="" extraclasses="mb-3"
                    label="{{ __('Company Name') }}" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <x-auth.input-field type="file" name="company_logo" id="company_logo" required="true"
                    place="{{ __('Company Logo') }}" val="" extraclasses="mb-3" label="{{ __('Company Logo') }}"
                    onchange="previewFile(event, 'logo-preview')" />
                <img id="logo-preview" src="#" alt="Logo Preview"
                    style="display:none; width: 100px; height: auto; margin-top: 10px;" />
            </div>
            <div class="col-md-6">
                <x-auth.input-field type="file" name="stamp_sign" id="stamp_sign" required="true"
                    place="{{ __('Stamp with Sign') }}" val="" extraclasses="mb-3"
                    label="{{ __('Stamp with Sign') }}" onchange="previewFile(event, 'stamp-preview')" />
                <img id="stamp-preview" src="#" alt="Stamp Preview"
                    style="display:none; width: 100px; height: auto; margin-top: 10px;" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <x-auth.input-field type="text" name="tag_line" id="tag_line" required="true"
                    place="{{ __('Enter Your Tagline Here') }}" val="" extraclasses="mb-3"
                    label="{{ __('Tag Line') }}" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <x-auth.input-field type="email" name="email" id="email" required="true"
                    place="{{ __('e-Mail') }}" val="" extraclasses="mb-3" label="{{ __('Contact') }}" />
            </div>
            <div class="col-md-6">
                <x-auth.input-field type="text" name="contact_number" id="contact_number" required="true"
                    place="{{ __('Contact Number') }}" val="" extraclasses="mb-3"
                    label="{{ __('Contact Number') }}" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <x-auth.text-area name="address" id="address" required="true" place="{{ __('Address') }}"
                    val="" extraclasses="mb-3" label="{{ __('Address') }}" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <x-auth.input-field type="url" name="domain" id="domain" required="true"
                    place="{{ __('Domain') }}" val="" extraclasses="mb-3" label="{{ __('Domain') }}" />
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="password-field position-relative">
                    <x-auth.input-field
                        type="password"
                        name="password"
                        id="password"
                        required="true"
                        place="{{ __('*******') }}"
                        val=""
                        label="{{ __('Password') }}" />
                    <span class="position-absolute end-0 me-3" style="bottom: 12px">
                        <i class="fa fa-eye-slash passwordToggler" data-target="password"></i>
                    </span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="password-field position-relative">
                    <x-auth.input-field
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required="true"
                        place="{{ __('*******') }}"
                        val=""
                        label="{{ __('Confirm Password') }}" />
                    <span class="position-absolute end-0 me-3" style="bottom: 12px">
                        <i class="fa fa-eye-slash passwordToggler" data-target="password_confirmation"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="form-check form-check-info text-left">
            <input class="form-check-input" type="checkbox" name="agreement" id="flexCheckDefault" checked required>
            <label class="form-check-label" for="flexCheckDefault">
                I agree the <a href="javascript:;" class="text-dark font-weight-bolder">Terms and
                    Conditions</a>
            </label>
            @error('agreement')
                <p class="text-danger text-xs mt-2">First, agree to the Terms and Conditions, then try
                    register again.</p>
            @enderror
        </div>

        <div class="d-grid">
            <x-auth.input-button btn-class="mb-3" btn-type="submit"
                btn-value="{{ __('register.create_account_button') }}" />
        </div>

    </x-auth.form>

    <div class="text-center ">
        <p class="mb-0">
            {{ __('register.already_have_account') }}
            <x-auth.href-link link-href="{{ route('login') }}" link-value="{{ __('register.sign_in') }}" />
        </p>
    </div>
</x-layouts.login>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const togglers = document.querySelectorAll(".passwordToggler");

        togglers.forEach(toggler => {
            toggler.addEventListener("click", function () {
                const targetId = this.getAttribute("data-target");
                const passwordField = document.getElementById(targetId);

                if (passwordField) {
                    const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
                    passwordField.setAttribute("type", type);
                    this.classList.toggle("fa-eye-slash");
                    this.classList.toggle("fa-eye");
                }
            });
        });
    });
</script>
