<x-new-bookings page-title="Tab 8" :company="$company">
    @php
        $currentTab = 8;
        $nextTab = 9;
    @endphp
    <x-auth.form
        form-action="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $nextTab]) }}"
        enctype="">
        <h3 style="color: red;">{{ __('Note') }}</h3>


        <x-auth.text-area name="note_for_customer" id="note_for_customer" required=""
            place="{{ __('Note for Customer') }}" val="" extraclasses="mb-3"
            label="{{ __('Note for Customer') }}" />


        <x-auth.text-area name="note_for_company" id="note_for_company" required=""
            place="{{ __('Note for Company') }}" val="" extraclasses="mb-3"
            label="{{ __('Note for Company') }}" />

        <div class="d-flex justify-content-end">
            @if ($currentTab > 1)
                <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $currentTab - 1]) }}"
                    class="mb-3 mx-2 btn btn-secondary">
                    {{ __('Previous') }}
                </a>
            @endif

            @if ($currentTab < 11)
                <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
            @endif
        </div>

    </x-auth.form>
</x-new-bookings>
