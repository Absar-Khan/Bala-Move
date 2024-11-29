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
                                <option value="" disabled>Select Service</option>
                                <option value="remove-fitting-basic-furniture"
                                    {{ $service == 'remove-fitting-basic-furniture' ? 'selected' : '' }}>Remove
                                    and fitting of basic furniture</option>
                                <option value="ac-remove-only" {{ $service == 'ac-remove-only' ? 'selected' : '' }}>AC
                                    remove only</option>
                                <option value="ac-fitting-only" {{ $service == 'ac-fitting-only' ? 'selected' : '' }}>AC
                                    fitting only</option>
                                <option value="ac-remove-fitting"
                                    {{ $service == 'ac-remove-fitting' ? 'selected' : '' }}>AC remove and fitting
                                </option>
                                <option value="tv-remove" {{ $service == 'tv-remove' ? 'selected' : '' }}>TV
                                    remove</option>
                                <option value="tv-fitting" {{ $service == 'tv-fitting' ? 'selected' : '' }}>TV
                                    fitting</option>
                                <option value="tv-remove-fitting"
                                    {{ $service == 'tv-remove-fitting' ? 'selected' : '' }}>TV remove and fitting
                                </option>
                                <option value="fan-remove" {{ $service == 'fan-remove' ? 'selected' : '' }}>Fan
                                    remove</option>
                                <option value="fan-fitting" {{ $service == 'fan-fitting' ? 'selected' : '' }}>Fan
                                    fitting</option>
                                <option value="fan-remove-fitting"
                                    {{ $service == 'fan-remove-fitting' ? 'selected' : '' }}>Fan remove and
                                    fitting</option>
                                <option value="geaser-remove" {{ $service == 'geaser-remove' ? 'selected' : '' }}>
                                    Geaser remove</option>
                                <option value="geaser-fitting" {{ $service == 'geaser-fitting' ? 'selected' : '' }}>
                                    Geaser fitting</option>
                                <option value="geaser-remove-fitting"
                                    {{ $service == 'geaser-remove-fitting' ? 'selected' : '' }}>Geaser remove and
                                    fitting</option>
                                <option value="ro-remove" {{ $service == 'ro-remove' ? 'selected' : '' }}>RO
                                    remove</option>
                                <option value="ro-remove-fitting"
                                    {{ $service == 'ro-remove-fitting' ? 'selected' : '' }}>RO remove and fitting
                                </option>
                                <option value="bed-remove" {{ $service == 'bed-remove' ? 'selected' : '' }}>Bed
                                    remove</option>
                                <option value="bed-fitting" {{ $service == 'bed-fitting' ? 'selected' : '' }}>Bed
                                    fitting</option>
                                <option value="bed-remove-fitting"
                                    {{ $service == 'bed-remove-fitting' ? 'selected' : '' }}>Bed remove and
                                    fitting</option>
                                <option value="wardrobe-remove" {{ $service == 'wardrobe-remove' ? 'selected' : '' }}>
                                    Wardrobe remove
                                </option>
                                <option value="wardrobe-fitting"
                                    {{ $service == 'wardrobe-fitting' ? 'selected' : '' }}>Wardrobe fitting
                                </option>
                                <option value="wardrobe-remove-fitting"
                                    {{ $service == 'wardrobe-remove-fitting' ? 'selected' : '' }}>Wardrobe remove
                                    and fitting</option>
                                <option value="carpenter" {{ $service == 'carpenter' ? 'selected' : '' }}>
                                    Carpenter</option>
                                <option value="electrician" {{ $service == 'electrician' ? 'selected' : '' }}>
                                    Electrician</option>
                                <option value="others" {{ $service == 'others' ? 'selected' : '' }}>Others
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
                            <option value="remove-fitting-basic-furniture">Remove and fitting of basic furniture
                            </option>
                            <option value="ac-remove-only">AC remove only</option>
                            <option value="ac-fitting-only">AC fitting only</option>
                            <option value="ac-remove-fitting">AC remove and fitting</option>
                            <option value="tv-remove">TV remove</option>
                            <option value="tv-fitting">TV fitting</option>
                            <option value="tv-remove-fitting">TV remove and fitting</option>
                            <option value="fan-remove">Fan remove</option>
                            <option value="fan-fitting">Fan fitting</option>
                            <option value="fan-remove-fitting">Fan remove and fitting</option>
                            <option value="geaser-remove">Geaser remove</option>
                            <option value="geaser-fitting">Geaser fitting</option>
                            <option value="geaser-remove-fitting">Geaser remove and fitting</option>
                            <option value="ro-remove">RO remove</option>
                            <option value="ro-remove-fitting">RO remove and fitting</option>
                            <option value="bed-remove">Bed remove</option>
                            <option value="bed-fitting">Bed fitting</option>
                            <option value="bed-remove-fitting">Bed remove and fitting</option>
                            <option value="wardrobe-remove">Wardrobe remove</option>
                            <option value="wardrobe-fitting">Wardrobe fitting</option>
                            <option value="wardrobe-remove-fitting">Wardrobe remove and fitting</option>
                            <option value="carpenter">Carpenter</option>
                            <option value="electrician">Electrician</option>
                            <option value="others">Others</option>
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

            <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '6', 'booking_id' => request()->booking_id]) }}"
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
