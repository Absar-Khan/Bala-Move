<x-new-bookings page-title="Tab 10" :company="$company">
    @php
        $currentTab = 10;
        $nextTab = 11;
    @endphp
    <x-auth.form
        form-action="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $nextTab]) }}"
        enctype="">

        <h3 style="color: red;">{{ __('Save or Quote') }}</h3>

        <!-- Radio Buttons for Save or Quote -->
        <div class="mb-3">
            <input type="radio" id="save_option" name="save_or_quote" value="save">
            <label for="save_option">{{ __('Save') }}</label>

            <input type="radio" id="quote_option" name="save_or_quote" value="quote" checked>
            <label for="quote_option">{{ __('Quote') }}</label>
        </div>

        <!-- Quote Section -->
        <div id="quote_form">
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

            <!-- Example rows for Quote input -->
            @for ($i = 1; $i <= 4; $i++)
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

        <!-- Next and Previous Button Section -->
        <div class="d-flex justify-content-end">
            @if ($currentTab > 1)
                <a href="{{ route('create_booking', ['company_id' => auth()->user()->company_id, 'tab' => $currentTab - 1]) }}"
                    class="mb-3 mx-2 btn btn-secondary">
                    {{ __('Previous') }}
                </a>
            @endif

            @if ($currentTab < 10)
                <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit"
                    btn-value="{{ __('Next') }}" />
            @endif

            <!-- Save Button -->
            <x-auth.input-button btn-class="mb-3 btn-primary" id="save_button" btn-type="submit"
                    btn-value="{{ __('Save') }}" />
        </div>

    </x-auth.form>
</x-new-bookings>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const saveOption = document.getElementById('save_option');
        const quoteOption = document.getElementById('quote_option');
        const quoteForm = document.getElementById('quote_form');
        const saveButton = document.getElementById('save_button');

        // Initial state (Quote is selected by default)
        quoteForm.style.display = 'block';
        saveButton.style.display = 'block'; // Show Save button initially since Quote is checked by default

        // Listen for changes to radio buttons
        saveOption.addEventListener('change', function () {
            if (saveOption.checked) {
                saveButton.style.display = 'block'; // Show Save button when "Save" option is clicked
                quoteForm.style.display = 'none';   // Hide the quote form
            }
        });

        quoteOption.addEventListener('change', function () {
            if (quoteOption.checked) {
                quoteForm.style.display = 'block';  // Show Quote form when "Quote" option is clicked
                saveButton.style.display = 'block'; // Keep the Save button visible
            }
        });
    });
</script>
