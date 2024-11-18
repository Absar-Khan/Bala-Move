<x-layouts.auth page-title="Onsite bookings" sub-title="Create your onsite visit booking">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="Onsite bookings" header-button="">
                <x-auth.form form-action="{{ route('bookings.onsite_store') }}" enctype="true">
                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="name" id="name" required="true"
                                place="{{ __('Full name') }}" val="" extraclasses="mb-3"
                                label="{{ __('Full name') }}" />
                        </div>

                        <div class="col-md-6">
                            <x-auth.input-field type="email" name="email" id="email" required="true"
                                place="{{ __('e-Mail') }}" val="" extraclasses="mb-3"
                                label="{{ __('e-Mail') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="mobile" id="mobile" required="true"
                                place="{{ __('Contact Number') }}" val="" extraclasses="mb-3"
                                label="{{ __('Contact Number') }}" />
                        </div>

                        <div class="col-md-6">
                                <x-auth.employee-list label="" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="to" id="to" required="true"
                                place="{{ __('To') }}" val="" extraclasses="mb-3"
                                label="{{ __('To') }}" />
                        </div>

                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="from" id="from" required="true"
                                place="{{ __('From') }}" val="" extraclasses="mb-3"
                                label="{{ __('From') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="address" id="address" required="true"
                                place="{{ __('Full Address') }}" val="" extraclasses="mb-3"
                                label="{{ __('Full Address') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="date" name="shift_date" id="shift_date" required="true"
                                place="{{ __('Shifting Date') }}" val="" extraclasses="mb-3"
                                label="{{ __('Shifting Date') }}"
                                extra-attributes="min={{ \Carbon\Carbon::today()->toDateString() }}" />
                        </div>

                        <div class="col-md-6">
                            <x-auth.input-field type="date" name="visit_date" id="visit_date" required="true"
                                place="{{ __('Visit Date') }}" val="" extraclasses="mb-3"
                                label="{{ __('Visit Date') }}"
                                extra-attributes="min={{ \Carbon\Carbon::today()->toDateString() }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="note" id="note" required="true"
                                place="{{ __('Note') }}" val="" extraclasses="mb-3"
                                label="{{ __('Note') }}" />
                        </div>
                    </div>

                    <h4>Set reminder if any</h4>

                    <div class="row">
                        <div class="col-md-3">
                            <x-auth.input-field type="date" name="reminder_date" id="reminder_date"
                                required="" place="{{ __('Shifting Date') }}" val="" extraclasses="mb-3"
                                label="{{ __('Shifting Date') }}"
                                extra-attributes="min={{ \Carbon\Carbon::today()->toDateString() }}" />
                        </div>

                        <div class="col-md-9">
                            <x-auth.text-area name="reminder_note" id="reminder_note" required=""
                                place="{{ __('Reminder Note') }}" val="" extraclasses="mb-3"
                                label="{{ __('Reminder Note') }}" />
                        </div>
                    </div>

                    <div class="">
                        <x-auth.input-button btn-class="mb-3" btn-type="submit" btn-value="{{ __('Create') }}" />
                    </div>
                </x-auth.form>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
