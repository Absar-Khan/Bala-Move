<x-new-bookings page-title="Tab 8" :company="$company">
    <x-auth.form form-action="{{ route('tab8s.update', ['id' => $data->id , 'company_id'=> request()->company_id]) }}" enctype="">
        @method('POST')
        @csrf
        <x-auth.card card-header="Note">

            <x-auth.text-area name="note_for_customer" id="note_for_customer" required=""
                place="{{ __('Note for Customer') }}" val="{{ $data?->note_for_customer }}" extraclasses="mb-3"
                label="{{ __('Note for Customer') }}" />


            <x-auth.text-area name="note_for_company" id="note_for_company" required=""
                place="{{ __('Note for Company') }}" val="{{ $data?->note_for_company }}" extraclasses="mb-3"
                label="{{ __('Note for Company') }}" />

            <input type="hidden" value="{{ request()->company_id }}" name="company_id">
            <input type="hidden" value="{{ request()->booking_id }}" name="booking_id">

            <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />


        </x-auth.card>
    </x-auth.form>
</x-new-bookings>
