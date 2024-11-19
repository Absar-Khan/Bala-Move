<x-new-bookings page-title="Tab 8">
    <x-auth.form form-action="{{ route('tab8s.store') }}" enctype="">
        <h3 style="color: red;">{{ __('Note') }}</h3>

        <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
        <input type="hidden" name="company_id" value="{{ request()->company_id }}">
        <x-auth.text-area name="note_for_customer" id="note_for_customer" required=""
            place="{{ __('Note for Customer') }}" val="{{ $booking?->tab8?->note_for_customer }}" extraclasses="mb-3"
            label="{{ __('Note for Customer') }}" />


        <x-auth.text-area name="note_for_company" id="note_for_company" required=""
            place="{{ __('Note for Company') }}" val="{{ $booking?->tab8?->note_for_company }}" extraclasses="mb-3"
            label="{{ __('Note for Company') }}" />

        <div class="d-flex justify-content-end">

            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '7','booking_id' => request()->booking_id]) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>

            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />

        </div>

    </x-auth.form>
</x-new-bookings>
