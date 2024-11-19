<x-new-bookings page-title="Tab 7">

    <x-auth.form form-action="{{ route('tab7s.store') }}" enctype="">

        <h3 style="color: red;">{{ __('Additional Services') }}</h3>

        <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
        <input type="hidden" name="company_id" value="{{ request()->company_id }}">
        <div id="additional-services-wrapper">
            {{-- $booking?->tab7['services'] ?? [] as $index => $service --}}
            @if (!empty($booking?->tab7['services']))
                @foreach ($booking?->tab7['services'] as $index => $service)
                    <div class="row mb-3 additional-service">
                        <div class="col" style="padding-top: 0px">
                            <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>
                            <select name="services[]" class="form-control">
                                <option value="">{{ __('Select Service') }}</option>
                                <option value="furniture_removal_fitting"
                                    {{ $service == 'furniture_removal_fitting' ? 'selected' : '' }}>
                                    {{ __('Remove and fitting of basic furniture') }}
                                </option>
                                <option value="ac_remove_only" {{ $service == 'ac_remove_only' ? 'selected' : '' }}>
                                    {{ __('AC remove only') }}
                                </option>
                                <option value="ac_fitting_only" {{ $service == 'ac_fitting_only' ? 'selected' : '' }}>
                                    {{ __('AC fitting only') }}
                                </option>
                                <option value="ac_remove_fitting" {{ $service == 'ac_remove_fitting' ? 'selected' : '' }}>
                                    {{ __('AC remove and fitting') }}
                                </option>
                                <option value="tv_remove" {{ $service == 'tv_remove' ? 'selected' : '' }}>
                                    {{ __('TV remove') }}
                                </option>
                                <option value="tv_fitting" {{ $service == 'tv_fitting' ? 'selected' : '' }}>
                                    {{ __('TV fitting') }}
                                </option>
                                <option value="tv_remove_fitting" {{ $service == 'tv_remove_fitting' ? 'selected' : '' }}>
                                    {{ __('TV remove and fitting') }}
                                </option>
                                <option value="fan_remove" {{ $service == 'fan_remove' ? 'selected' : '' }}>
                                    {{ __('Fan remove') }}
                                </option>
                                <option value="fan_fitting" {{ $service == 'fan_fitting' ? 'selected' : '' }}>
                                    {{ __('Fan fitting') }}
                                </option>
                                <option value="fan_remove_fitting" {{ $service == 'fan_remove_fitting' ? 'selected' : '' }}>
                                    {{ __('Fan remove and fitting') }}
                                </option>
                                <option value="geaser_remove" {{ $service == 'geaser_remove' ? 'selected' : '' }}>
                                    {{ __('Geaser remove') }}
                                </option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                            <x-auth.input-field type="number" name="amounts[]" id="amounts[]" required=""
                                place="{{ __('Amount') }}" val="{{ $booking?->tab7?->amounts[$index] ?? '' }}"
                                extraclasses="mb-3" />
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                            <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                                place="{{ __('Quantity') }}" val="{{ $booking?->tab7?->quantities[$index] ?? '' }}"
                                extraclasses="mb-3" />
                        </div>
                        <div class="col">
                            <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                            <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                                place="{{ __('Note') }}" val="{{ $booking?->tab7?->notes[$index] ?? '' }}"
                                extraclasses="mb-3" />
                        </div>
                        <div class="col-auto pt-4">
                            <button type="button" class="btn btn-success add-service-btn">+</button>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Fallback when $booking['services'] is null -->
                <div class="row mb-3 additional-service">
                    <div class="col" style="padding-top: 0px">
                        <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>
                        <select name="services[]" class="form-control">
                            <option value="">{{ __('Select Service') }}</option>
                            <option value="furniture_removal_fitting">{{ __('Remove and fitting of basic furniture') }}
                            </option>
                            <option value="ac_remove_only">{{ __('AC remove only') }}</option>
                            <option value="ac_fitting_only">{{ __('AC fitting only') }}</option>
                            <option value="ac_remove_fitting">{{ __('AC remove and fitting') }}</option>
                            <option value="tv_remove">{{ __('TV remove') }}</option>
                            <option value="tv_fitting">{{ __('TV fitting') }}</option>
                            <option value="tv_remove_fitting">{{ __('TV remove and fitting') }}</option>
                            <option value="fan_remove">{{ __('Fan remove') }}</option>
                            <option value="fan_fitting">{{ __('Fan fitting') }}</option>
                            <option value="fan_remove_fitting">{{ __('Fan remove and fitting') }}</option>
                            <option value="geaser_remove">{{ __('Geaser remove') }}</option>
                        </select>
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Amount') }}</label>
                        <x-auth.input-field type="number" name="amounts[]" id="amounts[]" required=""
                            place="{{ __('Amount') }}" val="" extraclasses="mb-3" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Quantity') }}</label>
                        <x-auth.input-field type="number" name="quantities[]" id="quantities[]" required=""
                            place="{{ __('Quantity') }}" val="" extraclasses="mb-3" />
                    </div>
                    <div class="col">
                        <label class="fw-bold" style="color: red;">{{ __('Note') }}</label>
                        <x-auth.input-field type="text" name="notes[]" id="notes[]" required=""
                            place="{{ __('Note') }}" val="" extraclasses="mb-3" />
                    </div>
                    <div class="col-auto pt-4">
                        <button type="button" class="btn btn-success add-service-btn">+</button>
                    </div>
                </div>
            @endif
        </div>


        <div class="d-flex justify-content-end">

            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '6','booking_id' => request()->booking_id]) }}"
                class="mb-3 mx-2 btn btn-secondary">
                {{ __('Previous') }}
            </a>

            <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />

        </div>

    </x-auth.form>
</x-new-bookings>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const serviceWrapper = document.getElementById('additional-services-wrapper');

        function addServiceRow() {
            const newRow = document.querySelector('.additional-service').cloneNode(true);
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
            newRow.querySelector('.add-service-btn').innerText = '-';
            newRow.querySelector('.add-service-btn').classList.remove('btn-success');
            newRow.querySelector('.add-service-btn').classList.add('btn-danger');
            newRow.querySelector('.add-service-btn').setAttribute('onclick', 'removeServiceRow(this)');
            serviceWrapper.appendChild(newRow);
        }

        window.removeServiceRow = function(button) {
            const row = button.closest('.additional-service');
            row.remove();
        };

        // Event listener for the first '+'
        document.querySelector('.add-service-btn').addEventListener('click', function() {
            if (this.innerText === '+') {
                addServiceRow();
            } else {
                removeServiceRow(this);
            }
        });
    });
</script>
