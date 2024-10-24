<x-new-bookings page-title="Tab 7" :company="$company">
    @php
        $currentTab = 7;
        $nextTab = 8;
    @endphp
    <x-auth.form
        form-action="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $nextTab]) }}"
        enctype="multipart/form-data">

        <h3 style="color: red;">{{ __('Additional Services') }}</h3>

        <div id="additional-services-wrapper">

            <div class="row mb-3 additional-service">
                <div class="col" style="padding-top: 14px">
                    <label class="fw-bold" style="color: red;">{{ __('Service') }}</label>
                    <select name="services[]" class="form-control">
                        <option value="">{{ __('Select Service') }}</option>
                        <option value="furniture_removal_fitting">{{ __('Remove and fitting of basic furniture') }}</option>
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
                    <x-auth.input-field type="text" name="amounts[]" id="amounts[]" required=""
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
                <div class="col-auto pt-5">
                    <button type="button" class="btn btn-success add-service-btn">+</button>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            @if ($currentTab > 1)
                <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $currentTab - 1]) }}"
                    class="mb-3 mx-2 btn btn-secondary">
                    {{ __('Previous') }}
                </a>
            @endif

            @if ($currentTab < 11)
                <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Next') }}" />
            @endif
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
