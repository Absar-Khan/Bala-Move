  @php
  use App\Helper\BookingStatus;
  @endphp
<x-new-bookings page-title="Tab 10">

    <x-auth.form form-action="{{ route('tab10s.update', ['id' => $data->id, 'company_id' => request()->company_id]) }}"
        enctype="">

        <h3 style="color: red;">{{ __('Save or Quote') }}</h3>
        <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
        <input type="hidden" name="company_id" value="{{ request()->company_id }}">
        <div class="mb-3">
            <input type="radio" id="save_option" name="save_or_quote" value={{BookingStatus::SAVED->value}}>
            <label for="save_option">{{ __('Save') }}</label>

            <input type="radio" id="quote_option" name="save_or_quote" value={{BookingStatus::QUOTED->value}}>
            <label for="quote_option">{{ __('Quote') }}</label>
        </div>

        <div id="quote_form" style="display: block;">
            <h4 style="color: red;">{{ __('Quote') }}</h4>
            <div class="row mb-3">
                <div class="col">
                    <label>{{ __('SR#') }}</label>
                </div>
                <div class="col">
                    <label>{{ __('Particular') }}</label>
                </div>
                <div class="col">
                    <label>{{ __('Amount') }}</label>
                </div>
                <div class="col">
                    <label>{{ __('Unit') }}</label>
                </div>
            </div>

            {{-- Loop through particulars --}}
            @foreach ($data?->particulars as $key => $particular)
                <div class="row mb-3">
                    <div class="col">
                        <input type="text" class="form-control" value="{{ $key + 1 }}" readonly>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="particulars[]" value="{{ $particular }}"
                            readonly>
                    </div>
                    <div class="col">
                        @if ($particular == 'Insurance')
                            <input type="number" class="form-control" name="amounts[]"
                                value="{{ $data->amounts[$key] }}" readonly>
                        @elseif ($particular == 'Total')

                            <input type="number" class="form-control" id="total_amount" name="amounts[]"
                                value="{{ $data->amounts[$key] }}" readonly>
                        @else
                            <input type="number" class="form-control amount-field" name="amounts[]" placeholder="Unit" value="{{ $data->amounts[$key] }}">
                        @endif
                    </div>
                    <div class="col">
                        @if ($particular == 'Insurance')
                            <input type="number" class="form-control" name="units[]"
                                value="{{ $data->units[$key] ?? '' }}" readonly>
                        @elseif ($particular == 'Total')

                            <input type="number" class="form-control" id="total_units" name="units[]"
                                value="{{ $data->units[$key] }}" readonly>
                        @else
                            <input type="number" class="form-control" name="units[]" placeholder="Amount"  value="{{ $data->units[$key] }}">
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />
    </x-auth.form>
</x-new-bookings>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const saveOption = document.getElementById('save_option');
        const quoteOption = document.getElementById('quote_option');
        const quoteForm = document.getElementById('quote_form');
        const dynamicButton = document.getElementById('dynamic_button');
        // const amountFields = document.querySelectorAll('input[name="amounts[]"]');
        const unitFields = document.querySelectorAll('input[name="units[]"]');
        // const totalAmountField = document.getElementById('total_amount');
        const totalUnitsField = document.getElementById('total_units');
        // const totalAmountInput = document.querySelector(
        //     'input[name="amounts[]"][value="{{ $data->amounts[$key] }}"]');
        const totalUnitsInput = document.querySelector(
            'input[name="units[]"][value="{{ $data->units[$key] }}"]');

        toggleFormAndButton();
        // calculateTotalAmounts();
        calculateTotalUnits();
        setTotalRowValues();


        function toggleFormAndButton() {
            if (saveOption.checked) {
                quoteForm.style.display = 'none';
                dynamicButton.innerHTML = 'OK';
                localStorage.setItem('saveOrQuote', 'save');
            } else if (quoteOption.checked) {
                quoteForm.style.display = 'block';
                dynamicButton.innerHTML = 'Next';
                localStorage.setItem('saveOrQuote', 'quote');
            }
        }


        // function calculateTotalAmounts() {
        //     let total = 0;
        //     amountFields.forEach(field => {
        //         if (field.id !== 'total_amount') {
        //             const value = parseFloat(field.value) || 0;
        //             total += value;
        //         }
        //     });
        //     totalAmountField.value = total.toFixed(2);
        // }


        function calculateTotalUnits() {
            let total = 0;
            unitFields.forEach(field => {
                if (field.id !== 'total_units') {
                    const value = parseFloat(field.value) || 0;
                    total += value;
                }
            });
            totalUnitsField.value = total.toFixed(2);
        }


        function setTotalRowValues() {
            // if (totalAmountInput) {
            //     totalAmountInput.value = "{{ $data->amounts[$key] }}";
            // }
            if (totalUnitsInput) {
                totalUnitsInput.value = "{{ $data->units[$key] }}";
            }
        }


        // amountFields.forEach(field => {
        //     field.addEventListener('input', calculateTotalAmounts);
        // });

        unitFields.forEach(field => {
            field.addEventListener('input', calculateTotalUnits);
        });


        const savedChoice = localStorage.getItem('saveOrQuote');
        if (savedChoice === 'save') {
            saveOption.checked = true;
        } else {
            quoteOption.checked = true;
        }

        saveOption.addEventListener('change', toggleFormAndButton);
        quoteOption.addEventListener('change', toggleFormAndButton);
    });
</script>
