<x-layouts.auth page-title="My reminder" sub-title="Create your new reminder or alert">
    <div class="row">
        <div class="col-md-6 col-xl-6">
            <x-auth.card card-header="My reminder" header-button="">

                <x-auth.form form-action="{{ route('reminder.store') }}" enctype="true">
                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.booking-list label="Repersentative" />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <x-auth.input-field type="date" name="date" id="date" required="true"
                                place="{{ __('Reminder Date') }}" val="" extraclasses=""
                                label="{{ __('Reminder Date') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="note" id="note" required="true" place="{{ __('Note') }}"
                                val="" extraclasses="" label="{{ __('Note') }}" />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <x-auth.input-field type="time" name="time" id="time" required="true"
                                place="{{ __('Reminder Time') }}" val="" extraclasses=""
                                label="{{ __('Reminder Time') }}" />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="d-grid">
                                <x-auth.input-button btn-class="mb-3" btn-type="submit"
                                    btn-value="{{ __('Create Alert/Reminder') }}" />
                            </div>
                        </div>
                    </div>
                </x-auth.form>

            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
