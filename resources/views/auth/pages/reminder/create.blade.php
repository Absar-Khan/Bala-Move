<x-layouts.auth page-title="My reminder" sub-title="Create your new reminder or alert">
    <div class="row">
        <div class="col-md-6 col-xl-6">
            <x-auth.card card-header="My reminder" header-button="">
                <x-auth.form form-action="{{ route('reminder.store') }}" enctype="true">
                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.booking-list label="Job Number" existing="{{ $booking_id }}" />
                        </div>
                    </div>

                    {{-- <div class="row mt-3">
                        <div class="col-md-12">
                            <x-auth.input-field type="date" name="reminder_date" id="date" required="true"
                                place="{{ __('Reminder Date') }}" val="" extraclasses=""
                                label="{{ __('Reminder Date') }}" />
                        </div>
                    </div> --}}
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <x-auth.employee-list label="Select Represantative" />
                        </div>
                    </div>
                      <div class="row mt-3">
                        <div class="col-md-12">
                            <label for="date"><strong>{{ __('Reminder Date') }}</strong></label>
                            <input type="date" class="form-control" id="date" name="reminder_date"
                                placeholder="{{ __('Reminder Date') }}" onclick="this.showPicker()" value="">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label for="status" class="form-label fs  fw-semibold">Action</label>
                            <select name="action" id="action" class="form-control">
                                <option value="" selected disabled>Select Action</option>
                                <option value="Visit">Visit</option>
                                <option value="FollowUp">FollowUp</option>
                                <option value="Reminder">Reminder</option>
                                <option value="Payment Alert">Payment Alert</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="reminder_note" id="note" required=""
                                place="{{ __('Note') }}" val="" extraclasses=""
                                label="{{ __('Note') }}" />
                        </div>
                    </div>


                    {{-- <div class="row mt-3">
                        <div class="col-md-12">
                            <x-auth.input-field type="time" name="time" id="time" required="true"
                                place="{{ __('Reminder Time') }}" val="" extraclasses=""
                                label="{{ __('Reminder Time') }}" />
                        </div>
                    </div> --}}
                      <div class="row mt-3">
                        <div class="col-md-12">
                            <label for="time"><strong>{{ __('Reminder Time') }}</strong></label>
                            <input type="time" class="form-control" id="time" name="time"
                                placeholder="{{ __('Reminder Time') }}" value="" onclick="this.showPicker()">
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
