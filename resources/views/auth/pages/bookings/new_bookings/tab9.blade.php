<x-new-bookings page-title="Tab 9">
    <x-auth.form form-action="{{ route('tab9s.store') }}" enctype="">

        <h3 style="color: red;">{{ __('Insurance Details') }}</h3>
        <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
        <input type="hidden" name="company_id" value="{{ request()->company_id }}">
        <div id="additional-services-wrapper">

            <div class="row mb-3 additional-service">
                {{-- @dd( $booking?->tab9?->amount ) --}}
                <div class="col">
                    <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                    <x-auth.input-field type="number" name="amount" id="amount" required=""
                        place="{{ __('Amount') }}" val="{{ $booking?->tab9?->amount }}" extraclasses="mb-3" />
                </div>
                <div class="col">
                    <label class="fw-bold"
                        style="color: red;">{{ __('
                                                                Premium') }}</label>
                    <x-auth.input-field type="number" name="premium" id="premium" required=""
                        place="{{ __('Premium') }}" val="{{ $booking?->tab9?->premium }}" extraclasses="mb-3" />
                </div>
                <div class="col">
                    <label class="fw-bold" style="color: red;">{{ __('Type') }}</label>
                    <x-auth.input-field type="text" name="type" id="type" required=""
                        place="{{ __('Type') }}" val="{{ $booking?->tab9?->type }}" extraclasses="mb-3" />
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end">

            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '8','booking_id' => request()->booking_id]) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>

            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />

        </div>
    </x-auth.form>
</x-new-bookings>
