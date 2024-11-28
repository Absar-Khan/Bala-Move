<x-layouts.auth page-title="Edit company details" sub-title="Update company details">

    <div class="row">
        <div class="col-md-7 mx-auto">
            <x-auth.card card-header="Update" header-button="true">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                @if (
                                    !in_array($error, $errors->get('username')) &&
                                        !in_array($error, $errors->get('owner_name')) &&
                                        !in_array($error, $errors->get('company_name')) &&
                                        !in_array($error, $errors->get('tag_line')) &&
                                        !in_array($error, $errors->get('email')) &&
                                        !in_array($error, $errors->get('contact_number')) &&
                                        !in_array($error, $errors->get('address')) &&
                                        !in_array($error, $errors->get('domain')))
                                    <li>{{ $error }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                <x-auth.form form-action="{{ route('companies.update', $data?->id) }}" enctype="true">
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="text" name="username" id="username" required="true"
                                place="{{ __('username') }}" val="{{ $data?->username }}" extraclasses="mb-3"
                                label="{{ __('Username') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="owner_name" id="owner_name" required="true"
                                place="{{ __('Owner Name') }}" val="{{ $data?->company?->owner_name }}"
                                extraclasses="mb-3" label="{{ __('Owner Name') }}" />
                        </div>
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="company_name" id="company_name" required="true"
                                place="{{ __('Company Name') }}" val="{{ $data?->company?->name }}" extraclasses="mb-3"
                                label="{{ __('Company Name') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="text" name="tag_line" id="tag_line" required="true"
                                place="{{ __('Enter Your Tagline Here') }}" val="{{ $data?->company?->tag_line }}"
                                extraclasses="mb-3" label="{{ __('Tag Line') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="email" name="email" id="email" required="true"
                                place="{{ __('e-Mail') }}" val="{{ $data?->company?->email }}" extraclasses="mb-3"
                                label="{{ __('Contact e-Mail') }}" />
                        </div>
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="contact_number" id="contact_number" required="true"
                                place="{{ __('Contact Number') }}" val="{{ $data?->company?->ph_no }}"
                                extraclasses="mb-3" label="{{ __('Contact Number') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="address" id="address" required="true" place="{{ __('Address') }}"
                                val="{{ $data?->company?->address }}" extraclasses="mb-3"
                                label="{{ __('Address') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="url" name="domain" id="domain" required="true"
                                place="{{ __('Domain') }}" val="{{ $data?->company?->domain }}" extraclasses="mb-3"
                                label="{{ __('Domain') }}" />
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
