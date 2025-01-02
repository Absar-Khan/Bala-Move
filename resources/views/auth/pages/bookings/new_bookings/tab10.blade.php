  @php
      use App\Helper\BookingStatus;
  @endphp
  <x-new-bookings page-title="Tab 10">
      <x-auth.form form-action="{{ route('tab10s.store') }}" enctype="">

          <h3 style="color: red;">{{ __('Save or Quote') }}</h3>
          <input type="hidden" name="booking_id" value="{{ request()->booking_id }}">
          <input type="hidden" name="company_id" value="{{ request()->company_id }}">
          <div class="mb-3">
              <input type="radio" id="save_option" name="save_or_quote" value="{{ BookingStatus::SAVED->value }}"
                  {{ $booking?->tab10?->save_or_quote == 'save' ? 'checked' : '' }}>
              <label for="save_option">{{ __('Save') }}</label>

              <input type="radio" id="quote_option" name="save_or_quote" value="{{ BookingStatus::QUOTED->value }}"
                  {{ $booking?->tab10?->save_or_quote == 'quote' ? 'checked' : '' }}>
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
              @php
                  $particulars = [
                      'Freight',
                      'Packing',
                      'Loading',
                      'Unloading',
                      'Unpacking',
                      'Insurance',
                      'Car',
                      'Storage',
                      'GST',
                      'Total',
                  ];

              @endphp
              @if ($booking?->tab10?->particulars)
                  @foreach ($booking?->tab10?->particulars as $key => $particular)
                      <div class="row mb-3">
                          <div class="col">
                              <input type="text" class="form-control" value="{{ $key + 1 }}" readonly>
                          </div>
                          <div class="col">
                              <input type="text" class="form-control" name="particulars[]"
                                  value="{{ $particular }}" readonly>
                          </div>


                          <div class="col">
                              @if ($particular == 'Insurance')
                                  <input type="text" class="form-control" name="amounts[]"
                                      value="{{ $booking?->tab10?->amounts[$key] }}">
                              @elseif ($particular == 'Total')

                              @else
                                  <input type="text" class="form-control" name="amounts[]"
                                      value="{{ $booking?->tab10?->amounts[$key] ?? '0' }}" placeholder="Unit">
                              @endif
                          </div>

                          <div class="col">
                              @if ($particular == 'Insurance')
                                  <input type="number" class="form-control" name="units[]"
                                      @if ($key == 9) id="total_units" @endif
                                      value="{{ $booking?->tab10?->units[$key] }}">
                              @else
                                  <input type="number" class="form-control"
                                      @if ($key == 9) id="total_units" @endif name="units[]"
                                      value="{{ $booking?->tab10?->units[$key] }}" placeholder="Amount">
                              @endif
                          </div>
                      </div>
                  @endforeach
              @else
                  @foreach ($particulars as $key => $particular)
                      <div class="row mb-3">
                          <div class="col">
                              <input type="text" class="form-control" value="{{ $key + 1 }}" readonly>
                          </div>
                          <div class="col">
                              <input type="text" class="form-control" name="particulars[]"
                                  value="{{ $particular }}" readonly>
                          </div>
                          <div class="col">
                              @if ($particular == 'Insurance')
                                  <input type="text" class="form-control" name="amounts[]"
                                      value="{{ $booking?->tab9?->amount ?? 0 }}">
                              @elseif ($particular == 'Total')

                              @else
                                  <input type="text" class="form-control amount-field" name="amounts[]"
                                      placeholder="Unit">
                              @endif
                          </div>
                          <div class="col">
                              @if ($particular == 'Insurance')
                                  <input type="number" class="form-control" name="units[]"
                                      value="{{ $booking?->tab9?->premium ?? '' }}">
                              @elseif ($particular == 'Total')
                                  <input type="number" class="form-control" id="total_units" name="units[]"
                                      value="0">
                              @else
                                  <input type="number" class="form-control" name="units[]" placeholder="Amount">
                              @endif
                          </div>
                      </div>
                  @endforeach
              @endif

          </div>



          <div class="d-flex justify-content-end">
              <a href="{{ route('create_booking', ['company_id' => request()->company_id, 'tab' => '9', 'booking_id' => request()->booking_id]) }}"
                  class="mb-3 mx-2 btn btn-secondary">
                  {{ __('Previous') }}
              </a>

              <x-auth.input-button btn-class="mb-3 btn-primary" id="dynamic_button" btn-type="submit"
                  btn-value="{{ __('OK') }}" />

          </div>

      </x-auth.form>
  </x-new-bookings>

  <script>
      document.addEventListener('DOMContentLoaded', function() {
          const saveOption = document.getElementById('save_option');
          const quoteOption = document.getElementById('quote_option');
          const quoteForm = document.getElementById('quote_form');
          const dynamicButton = document.getElementById('dynamic_button');
          const unitFields = document.querySelectorAll('input[name="units[]"]');
          const totalUnitsField = document.getElementById('total_units');

          toggleFormAndButton();
          calculateTotalUnits();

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

          function calculateTotalUnits() {
              let total = 0;

              unitFields.forEach(field => {
                  if (field.id !== 'total_units') {
                      const value = parseFloat(field.value) ||
                          0;
                      // alert(value)
                      total += value;
                  }
              });

              totalUnitsField.value = total.toFixed(2);
          }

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
