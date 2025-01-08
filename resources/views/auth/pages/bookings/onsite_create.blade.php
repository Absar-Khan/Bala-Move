 <x-layouts.auth page-title="Onsite bookings" sub-title="Create your onsite visit booking">
     <div class="row">
         <div class="col-md-12 col-xl-12">
             <x-auth.card card-header="Onsite bookings" header-button="">
                 <x-auth.form form-action="{{ route('bookings.onsite_store') }}" enctype="true">
                     <div class="row">
                         <div class="col-md-6">
                             <x-auth.input-field type="text" name="name" id="name" required="true"
                                 place="{{ __('Full name') }}" val="" extraclasses="mb-3"
                                 label="{{ __('Full name') }}" />
                         </div>
                         <div class="col-md-6">
                             <x-auth.input-field type="email" name="email" id="email" required=""
                                 place="{{ __('e-Mail') }}" val="" extraclasses="mb-3"
                                 label="{{ __('e-Mail') }}" />
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-md-6">
                             <x-auth.input-field type="text" name="mobile" id="mobile" required="true"
                                 place="{{ __('Contact Number') }}" val="" extraclasses="mb-3"
                                 label="{{ __('Contact Number') }}" />
                         </div>
                         <div class="col-md-6 mt-2">
                             <x-auth.employee-list label="Select Represantative" />
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-md-6">
                             <x-auth.input-field type="text" name="from" id="from" required="true"
                                 place="{{ __('From') }}" val="" extraclasses="mb-3"
                                 label="{{ __('From') }}" />
                         </div>
                         <div class="col-md-6">
                             <x-auth.input-field type="text" name="to" id="to" required="true"
                                 place="{{ __('To') }}" val="" extraclasses="mb-3"
                                 label="{{ __('To') }}" />
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-md-12">
                             <x-auth.text-area name="address" id="address" required="true"
                                 place="{{ __('Full Address') }}" val="" extraclasses="mb-3"
                                 label="{{ __('Full Address') }}" />
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-md-6">
                             <label for="shift_date" class="form-label">{{ __('Shifting Date') }}</label>
                             <div class="input-group mb-3">
                                 <input type="date" name="shift_date" id="shift_date" class="form-control"
                                     placeholder="{{ __('Shifting Date') }}"
                                     value=""
                                     min="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                                 <span class="input-group-text">
                                     <i class="fas fa-calendar-alt"></i>
                                 </span>
                             </div>
                         </div>


                         <div class="col-md-6">
                             <label for="visit_date" class="form-label">{{ __('Visit Date') }}</label>
                             <div class="input-group mb-3">
                                 <input type="date" name="visit_date" id="visit_date" class="form-control"
                                     placeholder="{{ __('Visit Date') }}"
                                     value=""
                                     min="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                                 <span class="input-group-text">
                                     <i class="fas fa-calendar-alt"></i>
                                 </span>
                             </div>
                         </div>

                     </div>


                     <div class="row">
                         <div class="col-md-12">
                             <x-auth.text-area name="note" id="note" required="" place="{{ __('Note') }}"
                                 val="" extraclasses="mb-3" label="{{ __('Note') }}" />
                         </div>
                     </div>

                     <h4>Set reminder if any</h4>
                     <div class="row">
                         <div class="col-md-3">
                              <label for="reminder_date" class="form-label">{{ __('Reminder Date') }}</label>
                                <div class="input-group mb-3">
                                    <input type="date" name="reminder_date" id="reminder_date"
                                        class="form-control" placeholder="{{ __('Reminder Date') }}" value=""
                                        min="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                </div>
                         </div>
                         <div class="col-md-9">
                             <x-auth.text-area name="reminder_note" id="reminder_note" required=""
                                 place="{{ __('Reminder Note') }}" val="" extraclasses="mb-3"
                                 label="{{ __('Reminder Note') }}" />
                         </div>
                     </div>

                     <div class="">
                         <x-auth.input-button btn-class="mb-3" btn-type="submit" btn-value="{{ __('Create') }}" />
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
