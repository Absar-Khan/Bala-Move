<x-new-bookings page-title="Tab 10" :company="$company">
    @php
        $currentTab = 10;
        $nextTab = 11;
    @endphp
    <x-auth.form
        form-action="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $nextTab]) }}"
        enctype="">

        <h3 style="color: red;">{{ __('Save or Quote') }}</h3>

        <div class="mb-3">
            <input type="radio" id="save_option" name="save_or_quote" value="save">
            <label for="save_option">{{ __('Save') }}</label>

            <input type="radio" id="quote_option" name="save_or_quote" value="quote" checked>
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

            @for ($i = 1; $i <= 9; $i++)
                <div class="row mb-3">
                    <div class="col">
                        <input type="text" class="form-control" value="{{ $i }}" readonly>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="particulars[]" placeholder="Particular">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="units[]" placeholder="Unit">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="amounts[]" placeholder="Amount">
                    </div>
                </div>
            @endfor
        </div>

        <div class="d-flex justify-content-end">
            @if ($currentTab > 1)
                <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $currentTab - 1]) }}"
                    class="mb-3 mx-2 btn btn-secondary" id="previous_button">
                    {{ __('Previous') }}
                </a>
            @endif

            <x-auth.input-button btn-class="mb-3 btn-primary w-100" id="dynamic_button" btn-type="submit"
                btn-value="{{ __('Next') }}" />
        </div>

    </x-auth.form>
</x-new-bookings>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const saveOption = document.getElementById('save_option');
        const quoteOption = document.getElementById('quote_option');
        const quoteForm = document.getElementById('quote_form');
        const dynamicButton = document.getElementById('dynamic_button');
        const previousButton = document.getElementById('previous_button');


        function toggleFormAndButton() {
            if (saveOption.checked) {
                quoteForm.style.display = 'none';
                dynamicButton.value = 'OK';
            } else if (quoteOption.checked) {
                quoteForm.style.display = 'block';
                dynamicButton.value = 'Next';
            }
        }


        toggleFormAndButton();


        saveOption.addEventListener('change', toggleFormAndButton);
        quoteOption.addEventListener('change', toggleFormAndButton);
    });
</script>
