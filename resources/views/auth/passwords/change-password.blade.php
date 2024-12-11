<x-my-profile title="Change password" sub-title="Change your password with your old and new password">
    <x-auth.card card-header="Change password" header-button="true">
        <x-auth.form form-action="{{ route('update_password') }}">

            {{-- <x-auth.input-field type="password" name="old_password" id="old_password" place="*********" val=""
                required="true" label="Old Password" /> --}}
                <div class="col-md-12">
                    <div class="password-field position-relative">
                        <x-auth.input-field
                            type="password"
                            name="old_password"
                            id="old_password"
                            required="true"
                            place="{{ __('*******') }}"
                            val=""
                            label="{{ __('Password') }}" />
                        <span class="position-absolute end-0 me-3" style="bottom: 6px">
                            <i class="fa fa-eye-slash passwordToggler" data-target="old_password"></i>
                        </span>
                    </div>
                </div>

            {{-- <x-auth.input-field type="password" name="new_password" id="new_password" place="*********" val=""
                required="true" label="New Password" /> --}}
                <div class="col-md-12">
                    <div class="password-field position-relative">
                        <x-auth.input-field
                            type="password"
                            name="new_password"
                            id="new_password"
                            required="true"
                            place="{{ __('*******') }}"
                            val=""
                            label="{{ __('Password') }}" />
                        <span class="position-absolute end-0 me-3" style="bottom: 6px">
                            <i class="fa fa-eye-slash passwordToggler" data-target="new_password"></i>
                        </span>
                    </div>
                </div>

            {{-- <x-auth.input-field type="password" name="new_password_confirmation" id="new_password_confirmation"
                place="*********" val="" required="true" label="Confirm New Password" /> --}}
                <div class="col-md-12">
                    <div class="password-field position-relative">
                        <x-auth.input-field
                            type="password"
                            name="new_password_confirmation"
                            id="new_password_confirmation"
                            required="true"
                            place="{{ __('*******') }}"
                            val=""
                            label="{{ __('Confirm Password') }}" />
                        <span class="position-absolute end-0 me-3" style="bottom: 6px">
                            <i class="fa fa-eye-slash passwordToggler" data-target="new_password_confirmation"></i>
                        </span>
                    </div>
                </div>

            <x-auth.input-button btn-class="mt-3" btn-value="Change Password" btn-type="submit" />

        </x-auth.form>
    </x-auth.card>
</x-my-profile>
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
