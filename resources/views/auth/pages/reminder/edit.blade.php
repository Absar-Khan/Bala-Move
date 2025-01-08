<x-layouts.auth page-title="Edit reminder" sub-title="Create your new reminder or alert">
    <div class="row">
        <div class="col-md-6 col-xl-6">
            <x-auth.card card-header="Edit reminder" header-button="">

                <x-auth.form form-action="{{ route('reminder.update', $data?->id) }}" enctype="true">
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.booking-list label="Job Number" existing="{{ $data?->booking_id }}" />
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <x-auth.employee-list label="Select Represantative" :existingId="$data?->represantative" />
                        </div>
                    </div>
                    {{-- @dd($data->date) --}}
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <x-auth.input-field type="date" name="reminder_date" id="date" required=""
                                place="{{ __('Reminder Date') }}" val="{{\Carbon\Carbon::parse($data->date)->format('Y-m-d')}}" extraclasses=""
                                label="{{ __('Reminder Date') }}" />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label for="status" class="form-label fs  fw-semibold">Action</label>
                            <select name="action" id="action" class="form-control">
                                <option value="" selected disabled>Select Action</option>
                                <option value="Visit" {{ $data?->status == 'Visit' ? 'selected' : '' }}>Visit</option>
                                <option value="FollowUp" {{ $data?->status == 'FollowUp' ? 'selected' : '' }}>FollowUp
                                </option>
                                <option value="Reminder" {{ $data?->status == 'Reminder' ? 'selected' : '' }}>Reminder
                                </option>
                                <option value="Payment Alert" {{ $data?->status == 'Payment Alert' ? 'selected' : '' }}>
                                    Payment Alert
                                </option>
                                <option value="Other" {{ $data?->status == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="reminder_note" id="note" required=""
                                place="{{ __('Note') }}" val="{{ $data?->note }}" extraclasses=""
                                label="{{ __('Note') }}" />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <x-auth.input-field type="time" name="time" id="time" required=""
                                place="{{ __('Reminder Time') }}" val="{{ $data?->time }}" extraclasses=""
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
