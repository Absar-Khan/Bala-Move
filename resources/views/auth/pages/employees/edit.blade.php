<x-layouts.auth page-title="Edit company details" sub-title="Update company details">

    <div class="row">
        <div class="col-md-7 mx-auto">
            <x-auth.card card-header="Edit employee" header-button="true">
                <x-auth.form form-action="{{ route('employee.update', $data?->id) }}" enctype="true">
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="text" name="username" id="username" required="true"
                                place="{{ __('username') }}" val="{{ $data?->username }}" extraclasses="mb-3"
                                label="{{ __('Username') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="text" name="owner_name" id="owner_name" required="true"
                                place="{{ __('Full name') }}" val="{{ $data?->name }}" extraclasses="mb-3"
                                label="{{ __('Full name') }}" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="file" name="file" id="file" required=""
                                place="{{ __('Profile') }}" val="" extraclasses="mb-3"
                                label="{{ __('Upload Signature') }}" onchange="previewFile(event, 'logo-preview')" />

                            @if ($data?->profile())
                                <img id="logo-preview" src="{{ $data?->profile() }}" alt="Logo Preview"
                                    style="display:block; width: 100px; height: auto; margin-top: 10px;" />
                            @else
                                <p>No profile image available.</p>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="email" name="email" id="email" required="true"
                                place="{{ __('e-Mail') }}" val="{{ $data?->email }}" extraclasses="mb-3"
                                label="{{ __('e-Mail') }}" />
                        </div>
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="contact_number[]" id="contact_number" required="true"
                                place="{{ __('Contact Number') }}"
                                val="{{ json_decode($data?->mobile_number)[0] ?? '' }}" extraclasses="mb-3"
                                label="{{ __('Contact Number') }}" />
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="tag_line" id="tag_line" required="true"
                                place="{{ __('About Me') }}" val="{{ $data?->about }}" extraclasses="mb-3"
                                label="{{ __('About Me') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-button btn-class="" btn-type="submit"
                                btn-value="{{ __('Update') }}" />
                        </div>
                    </div>
                </x-auth.form>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
