<x-new-bookings page-title="Tab 10" :company="$company">

    <x-auth.form form-action="{{ route('tab10s.update', ['id' => $data->id , 'company_id'=> request()->company_id]) }}" enctype="">

        <h3 style="color: red;">{{ __('Save or Quote') }}</h3>
        <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
        <input type="hidden" name="company_id" value="{{ request()->company_id }}">
        <div class="mb-3">
            <input type="radio" id="save_option" name="save_or_quote" value="save">
            <label for="save_option">{{ __('Save') }}</label>

            <input type="radio" id="quote_option" name="save_or_quote" value="quote">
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
                    <label>{{ __('Unit') }}</label>
                </div>
                <div class="col">
                    <label>{{ __('Amount') }}</label>
                </div>
            </div>

            @foreach ($data->particulars as $index => $particular)
                    <div class="row mb-3">
                        <div class="col">
                            <input type="text" class="form-control" value="{{ $index + 1 }}" readonly>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="particulars[]"
                                placeholder="Particular" value="{{ $particular }}" >
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="units[]" placeholder="Unit"
                                value="{{ $data->units[$index] ?? '' }}" >
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="amounts[]" placeholder="Amount"
                                value="{{ $data->amounts[$index] ?? '' }}" >
                        </div>
                    </div>
                @endforeach

        </div>

        <x-auth.input-button btn-class=" mt-3mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Update') }}" />

        </div>

    </x-auth.form>
</x-new-bookings>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const saveOption = document.getElementById('save_option');
        const quoteOption = document.getElementById('quote_option');
        const quoteForm = document.getElementById('quote_form');
        const dynamicButton = document.getElementById('dynamic_button');
        toggleFormAndButton();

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
