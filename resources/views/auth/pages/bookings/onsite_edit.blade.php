<x-layouts.auth page-title="Onsite Edit bookings" sub-title="Edit your onsite visit booking">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            {{-- @dd($data->reminder) --}}
            <x-auth.card card-header="Onsite bookings" header-button="">
                <x-auth.form form-action="{{ route('bookings.onsite_update', ['id' => $data->id]) }}" enctype="true">
                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="name" id="name" required="true"
                                place="{{ __('Full name') }}" val="{{ $data?->name }}" extraclasses="mb-3"
                                label="{{ __('Full name') }}" />
                        </div>

                        <div class="col-md-6">
                            <x-auth.input-field type="email" name="email" id="email" required=""
                                place="{{ __('e-Mail') }}" val="{{ $data?->email }}" extraclasses="mb-3"
                                label="{{ __('e-Mail') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="mobile" id="mobile" required="true"
                                place="{{ __('Contact Number') }}" val="{{ $data?->mobile_number }}" extraclasses="mb-3"
                                label="{{ __('Contact Number') }}" />
                        </div>
                        <div class="col-md-6 mt-2">
                            <x-auth.employee-list label="Select Represantative" :existingId="$data?->representative->pluck('represantative')->toArray()" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="from" id="from" required="true"
                                place="{{ __('From') }}" val="{{ $data?->from }}" extraclasses="mb-3"
                                label="{{ __('From') }}" />
                        </div>

                        <div class="col-md-6">
                            <x-auth.input-field type="text" name="to" id="to" required="true"
                                place="{{ __('To') }}" val="{{ $data?->to }}" extraclasses="mb-3"
                                label="{{ __('To') }}" />
                        </div>


                    </div>
                    @if(is_array($data?->tab4?->full_address_from))
                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="address" id="address" required="true"
                                place="{{ __('Full Address') }}" val="{{ $data?->tab4?->full_address_from[0] }}" extraclasses="mb-3"
                                label="{{ __('Full Address') }}" />
                        </div>
                    </div>
                    @else
                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="address" id="address" required="true"
                                place="{{ __('Full Address') }}" val="{{ $data?->address }}" extraclasses="mb-3"
                                label="{{ __('Full Address') }}" />
                        </div>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <label for="shift_date" class="form-label">{{ __('Shifting Date') }}</label>
                            <div class="input-group mb-3">
                                <input type="text" name="shift_date" id="shift_date" class="form-control"
                                    placeholder="{{ __('Shifting Date') }}"
                                    value="{{ \Carbon\Carbon::parse($data?->tab2?->moving_date)->format('d-m-Y') }}"
                                    required>
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="visit_date" class="form-label">{{ __('Visit Date') }}</label>
                            <div class="input-group mb-3">
                                <input type="text" name="visit_date" id="visit_date" class="form-control"
                                    placeholder="{{ __('Visit Date') }}"
                                    value="{{ \Carbon\Carbon::parse($data?->tab2?->visit_date)->format('d-m-Y') }}"
                                    required>
                                <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="note" id="note" required="" place="{{ __('Note') }}"
                                val="{{ $data?->note }}" extraclasses="mb-3" label="{{ __('Note') }}" />
                        </div>
                    </div>

                    <h4>Set reminder if any</h4>

                    <div class="row">
                        <div class="col-md-3">
                            @if ($data?->reminder && $data->reminder->isNotEmpty())
                                <label for="reminder_date" class="form-label">{{ __('Reminder Date') }}</label>
                                <div class="input-group mb-3">
                                    <input type="text" name="reminder_date" id="reminder_date"
                                        class="form-control" placeholder="{{ __('Reminder Date') }}"
                                        value="{{ \Carbon\Carbon::parse($data->reminder->first()->date)->format('d-m-Y') }}"
                                        min="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                </div>
                            @else
                                <label for="reminder_date" class="form-label">{{ __('Reminder Date') }}</label>
                                <div class="input-group mb-3">
                                    <input type="text" name="reminder_date" id="reminder_date"
                                        class="form-control" placeholder="{{ __('Reminder Date') }}" value=""
                                        min="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                </div>
                            @endif
                        </div>


                        <div class="col-md-9">
                            {{-- @dd($data) --}}
                            @if ($data?->reminder && $data->reminder->isNotEmpty())
                                @php
                                    $firstReminder =  $data->reminder->sortByDesc('created_at')->first();
                                @endphp

                                <label for="reminder_note_{{ $firstReminder->id }}"
                                    class="form-label">{{ __('Reminder Note') }}</label>
                                <textarea name="reminder_note" id="reminder_note_{{ $firstReminder->id }}"
                                    class="form-control mb-3" placeholder="{{ __('Reminder Note') }}" rows="3">{{ $firstReminder->note }}</textarea>

                        @else
                            <!-- If no reminder exists, show one textarea -->
                            <label for="reminder_note" class="form-label">{{ __('Reminder Note') }}</label>
                            <textarea name="reminder_note" id="reminder_note" class="form-control mb-3" placeholder="{{ __('Reminder Note') }}"
                                rows="3"></textarea>
                            @endif


                        </div>
                    </div>

                    <div class="">
                        <x-auth.input-button btn-class="mb-3" btn-type="submit" btn-value="{{ __('Update') }}" />
                    </div>
                </x-auth.form>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#shift_date", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
        });

        flatpickr("#visit_date", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
        });

        flatpickr("#reminder_date", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
        });
    });
</script>
