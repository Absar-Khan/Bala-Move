<x-new-bookings page-title="Tab 9" :company="$company">
    @php
        $currentTab = 9;
        $nextTab = 10;
    @endphp
    <x-auth.form
        form-action="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $nextTab]) }}"
        enctype="multipart/form-data">

        <h3 style="color: red;">{{ __('Insurance Details') }}</h3>

        <div id="additional-services-wrapper">

            <div class="row mb-3 additional-service">

                <div class="col">
                    <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                    <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
                        place="{{ __('Amount') }}" val="" extraclasses="mb-3" />
                </div>
                <div class="col">
                    <label class="fw-bold" style="color: red;">{{ __('
                    Premium') }}</label>
                    <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                        place="{{ __('Premium') }}" val="" extraclasses="mb-3" />
                </div>
                <div class="col">
                    <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                    <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                        place="{{ __('Type') }}" val="" extraclasses="mb-3" />
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end">
            @if ($currentTab > 1)
                <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $currentTab - 1]) }}"
                    class="mb-3 mx-2 btn btn-secondary">
                    {{ __('Previous') }}
                </a>
            @endif

            @if ($currentTab < 10)
                <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
            @endif
        </div>

    </x-auth.form>
</x-new-bookings>
