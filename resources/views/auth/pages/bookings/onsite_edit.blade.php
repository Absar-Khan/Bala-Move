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

                        <div class="col-md-6">
                            <x-auth.employee-list label="" />
                            @foreach ($data?->representative as $item)
                                <div class="d-flex align-items-center mb-2 representative-item">
                                    <div class="text-muted ">{{ $item?->user?->name }}</div>
                                    <button type="button" class="btn btn-danger btn-sm delete-representative ms-2"
                                        data-url="{{ route('representatives.destroy', $item->id) }}">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endforeach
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

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="address" id="address" required="true"
                                place="{{ __('Full Address') }}" val="{{ $data?->address }}" extraclasses="mb-3"
                                label="{{ __('Full Address') }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-auth.input-field type="date" name="shift_date" id="shift_date" required="true"
                                place="{{ __('Shifting Date') }}"
                                val="{{ \Carbon\Carbon::parse($data?->tab2?->moving_date)->format('Y-m-d') }}"
                                extraclasses="mb-3" label="{{ __('Shifting Date') }}"
                                extra-attributes="min={{ \Carbon\Carbon::today()->toDateString() }}" />
                        </div>

                        <div class="col-md-6">
                            <x-auth.input-field type="date" name="visit_date" id="visit_date" required="true"
                                place="{{ __('Visit Date') }}"
                                val="{{ \Carbon\Carbon::parse($data?->tab2?->visit_date)->format('Y-m-d') }}"
                                extraclasses="mb-3" label="{{ __('Visit Date') }}"
                                extra-attributes="min={{ \Carbon\Carbon::today()->toDateString() }}" />
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.text-area name="note" id="note" required="" place="{{ __('Note') }}"
                                val="{{$data?->note}}" extraclasses="mb-3" label="{{ __('Note') }}" />
                        </div>
                    </div>

                    <h4>Set reminder if any</h4>

                    <div class="row">
                        <div class="col-md-3">
                            {{-- @dd($data?->reminder) --}}
                            @foreach ($data?->reminder as $reminder)
                                <x-auth.input-field type="date" name="reminder_date" id="reminder_date"
                                    required="" place="{{ __('Reminder Date') }}"
                                    val="{{ \Carbon\Carbon::parse($reminder?->date)->format('Y-m-d') }}"
                                    extraclasses="mb-3" label="{{ __('Reminder Date') }}"
                                    extra-attributes="min={{ \Carbon\Carbon::today()->toDateString() }}" />
                            @endforeach

                        </div>

                        <div class="col-md-9">
                            @foreach ($data?->reminder as $reminder)
                                <x-auth.text-area name="reminder_note" id="reminder_note" required=""
                                    place="{{ __('Reminder Note') }}" val="{{ $reminder?->note }}"
                                    extraclasses="mb-3" label="{{ __('Reminder Note') }}" />
                            @endforeach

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
<script>
    // Delete Functionality
    document.addEventListener('click', function(e) {
        if (e.target.matches('.delete-representative')) {
            e.preventDefault();

            const deleteUrl = e.target.dataset.url;

            if (confirm('Are you sure you want to delete this representative?')) {
                fetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content'),
                            'Accept': 'application/json'
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            e.target.closest('.representative-item').remove();
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An unexpected error occurred.');
                    });
            }
        }
    });
</script>
