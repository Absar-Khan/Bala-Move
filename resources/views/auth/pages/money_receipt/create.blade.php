<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">
    <x-auth.card>

        <x-auth.form form-action="{{ route('moneyreceipts.store') }}" enctype="true">
            <div class="row mb-3">
                <div class="col-md-6">
                    <x-auth.booking-list label="Job Number" existing="{{ request()->booking_id }}" />
                </div>
                @php
                    $data=App\Models\Booking::where('id',request()->booking_id)->first();
                    // dd($data);
                @endphp
                <div class="col-md-6 mt-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{$data?->name}}">
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="jobNumber" class="form-label">Move From</label>
                        <input type="text" class="form-control"id="move_from" name="move_from" value="{{$data?->from}}">
                    </div>
                    <div class="col-md-6">
                        <label for="jobNumber" class="form-label">Move To</label>
                        <input type="text" class="form-control"id="move_to" name="move_to" value="{{$data?->to}}">
                    </div>
                </div>

            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Payment Type</label>
                    <select name="payment_type" class="form-control">
                        <option value="" selected disabled>Select Payment Type</option>
                        <option value="advance">Advance</option>
                        <option value="part" >Part</option>
                        <option value="full" >Full</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Payment Amount</label>
                    <input type="number" min="0" class="form-control" name="payment_amount" value="">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Balance</label>
                    <input type="number" min="0" class="form-control" name="blance" value="">
                </div>
                <div class="col-md-6">
                    <label for="jobNumber" class="form-label">Total Amount </label>
                    <input type="number" min="0" class="form-control" name="total" value="">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Payment Mode</label>
                    <select name="payment_mode" id="" class="form-control">
                        <option value="" selected disabled>Select Payment Mode</option>
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="banktransfer">Bank Transfer</option>
                        <option value="upi">UPI</option>
                    </select>
                </div>
                <div class="col-md-6">

                    <label for="shifting_date" class="form-label">Shifting Date</label>
                    <input type="text" name="shifting_date" id="shifting_date" class="form-control"
                        placeholder="{{ __('Shifting Date') }}"
                        value="{{\Carbon\Carbon::parse($data?->tab2?->moving_date)->format('d-m-Y')}}" required>
                </div>

            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="mobile_no" class="form-label">Mobile number</label>
                    <input type="text" class="form-control" name="mobile_no" id="mobile_number" value="{{$data?->mobile_number}}">
                </div>
                <div class="col-md-6">

                </div>
            </div>


            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </x-auth.form>
    </x-auth.card>
</x-layouts.auth>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#shift_date", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
        });
    });
</script>
