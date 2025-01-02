<x-layouts.login page-title="{{ __('register.register') }}">
    <style>
        .add-address-btn {
    margin-bottom: 50px;
    }
    </style>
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

        <div class="row" id="input-container">
            <label for="" class="form-label fs  fw-semibold mb-3 disabled">City Name</label>
            <div class="col-11">
                <input type="text" class="form-control" name="city[]" id="city" value="" placeholder="{{ __('City') }}" required>
            </div>
            <div class="col-11 mt-2">
                <input type="number" class="form-control" min="0" name="city_number[]" value="" id="number" placeholder="{{ __('number') }}" required>
            </div>
            <div class="col-1">
                <button type="button" class="btn btn-success add-city-btn btn-sm">+</button>
            </div>
        </div>
        <div class="row align-items-end" id="input-address-container">
            <label for="" class="form-label fs  fw-semibold mb-3 disabled">Address</label>
            <div class="col-md-11">
              <textarea name="address[]" rows="1" id="address" class="form-control"  placeholder="{{ __('address')}}" required></textarea>
            </div>
            <div class="col-11">
                <input type="number" class="form-control" min="0" name="address_number[]" id="number" value="" placeholder="{{ __('number') }}" required>
            </div>
            <div class="col-1 text-end">
                <button type="button" class="btn btn-success add-address-btn btn-sm">+</button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <x-auth.input-field type="email" name="email" id="email" required="true"
                    place="{{ __('e-Mail') }}" val="" extraclasses="mb-3" label="{{ __('E Mail') }}" />
            </div>
            <div class="col-md-12">
                <x-auth.input-field type="number" name="gst_number" id="gst_number" required="true"
                    place="{{ __('gst number') }}" val="" extraclasses="mb-3" label="{{ __('Gst Number') }}" />
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <x-auth.input-field type="url" name="domain" id="domain" required="true"
                    place="{{ __('Domain') }}" val="" extraclasses="mb-3" label="{{ __('Website') }}" />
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
    document.addEventListener('DOMContentLoaded', function() {
                // City Field
                const cityContainer = document.getElementById('input-container');
        const addCityButton = document.querySelector('.add-city-btn');

        addCityButton.addEventListener('click', function() {
            const newRow = document.createElement('div');
            newRow.classList.add('row', 'g-3', 'mt-2');
            newRow.innerHTML = `
                <div class="col-11">
                    <input type="text" class="form-control" name="city[]" placeholder="{{ __('City') }}" required>
                </div>
                <div class="col-11">
                 <input type="number" class="form-control" min="0" name="city_number[]" id="city_number" placeholder="{{ __('number') }}" required>
                </div>
                <div class="col-1">
                    <button type="button" class="btn btn-danger remove-city-btn">-</button>
                </div>
            `;
            cityContainer.appendChild(newRow);

            newRow.querySelector('.remove-city-btn').addEventListener('click', function() {
                newRow.remove();
            });
        });
        document.querySelectorAll('.remove-city-btn').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.row').remove();
            });
        });

         // Address Field
        const addressContainer = document.getElementById('input-address-container');
        const addAddressButton = document.querySelector('.add-address-btn');

        addAddressButton.addEventListener('click', function() {
            const newRow = document.createElement('div');
            newRow.classList.add('row', 'g-3', 'mt-2');
            newRow.innerHTML = `
                <div class="col-md-11">
                    <textarea name="address[]" rows="1" class="form-control" placeholder="{{ __('address')}}" required></textarea>
                </div>
                 <div class="col-11">
                        <input type="number" class="form-control" min="0" name="address_number[]" id="address_number" placeholder="{{ __('number') }}" required>
                </div>
                <div class="col-1 text-end">
                    <button type="button" class="btn btn-danger remove-address-btn">-</button>
                </div>
            `;
            addressContainer.appendChild(newRow);

            newRow.querySelector('.remove-address-btn').addEventListener('click', function() {
                newRow.remove();
            });
        });
    });
</script>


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
