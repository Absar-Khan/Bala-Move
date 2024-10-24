<x-new-bookings page-title="Tab 11" :company="$company">
    @php
        $currentTab = 11;
        $nextTab = 12;
    @endphp
    <x-auth.form
        form-action="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $nextTab]) }}"
        enctype="">

        <h3 style="color: red;">{{ __('Kindly Review Your Booking Details') }}</h3>


        <x-auth.input-button btn-class="mb-3 btn-primary w-100" btn-type="submit" btn-value="{{ __('Submit') }}" />




    </x-auth.form>
</x-new-bookings>
