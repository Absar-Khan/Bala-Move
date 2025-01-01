<x-layouts.auth page-title="New Employee" sub-title="Add your new employee">
    <div class="row">
        <div class="col-md-7 mx-auto">
            <x-auth.card card-header="New Employee" header-button="true">
                <x-auth.form form-action="{{ route('employee.store') }}" enctype="true">
                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="text" name="username" id="username" required="true"
                                place="{{ __('username') }}" val="" extraclasses="mb-3"
                                label="{{ __('User Name') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="text" name="owner_name" id="owner_name" required="true"
                                place="{{ __('Full name') }}" val="" extraclasses="mb-3"
                                label="{{ __('Full Name') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="file" name="file" id="file" required="true"
                                place="{{ __('Profile') }}" val="" extraclasses="mb-3"
                                label="{{ __('Upload Signature') }}" onchange="previewFile(event, 'logo-preview')" />
                            <img id="logo-preview" src="#" alt="Logo Preview"
                                style="display:none; width: 100px; height: auto; margin-top: 10px;" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="email" name="email" id="email" required="true"
                                place="{{ __('e-Mail') }}" val="" extraclasses="mb-3"
                                label="{{ __('E-Mail') }}" />
                        </div>
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="contact_number[]" id="contact_number" required="true"
                                place="{{ __('Contact Number') }}" val="" extraclasses="mb-3"
                                label="{{ __('Contact Number') }}" />
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="tag_line" id="tag_line" required="true"
                                place="{{ __('About') }}" val="" extraclasses="mb-3"
                                label="{{ __('About') }}" />
                        </div>
                    </div> --}}

                    <div class="row mb-3">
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
                                <span class="position-absolute end-0 me-3" style="bottom: 6px">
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
                                <span class="position-absolute end-0 me-3" style="bottom: 6px">
                                    <i class="fa fa-eye-slash passwordToggler" data-target="password_confirmation"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-button btn-class="" btn-type="submit"
                                btn-value="{{ __('Create Company') }}" />
                        </div>
                    </div>
                </x-auth.form>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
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
