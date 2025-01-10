<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">
    <x-auth.card>

        <x-auth.form form-action="{{ route('moneyreceipts.store') }}" enctype="true">
            <div class="row mb-3">
                <div class="col-md-6">
                    <x-auth.booking-list label="Job Number" existing="{{ request()->booking_id }}" />
                </div>
                @php
                    $data=App\Models\MoneyReceipt::where('booking_id',request()->booking_id)->first();
                    // dd($data);
                @endphp
                <div class="col-md-6 mt-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{$data?->name}}">
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="jobNumber" class="form-label">Move From</label>
                        <input type="text" class="form-control"id="move_from" name="move_from" value="{{$data?->move_from}}">
                    </div>
                    <div class="col-md-6">
                        <label for="jobNumber" class="form-label">Move To</label>
                        <input type="text" class="form-control"id="move_to" name="move_to" value="{{$data?->move_to}}">
                    </div>
                </div>

            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Payment Type</label>
                    <select name="payment_type" class="form-control">
                        <option value="" selected disabled>Select Payment Type</option>
                        <option value="advance"{{$data?->payment_type=='advance'?'selected':''}}>Advance</option>
                        <option value="part" {{$data?->payment_type=='part'?'selected':''}}>Part</option>
                        <option value="full" {{$data?->payment_type=='full'?'selected':''}}>Full</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Payment Amount</label>
                    <input type="number" min="0" class="form-control" name="payment_amount" value="{{$data?->payment_amount}}">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Balance</label>
                    <input type="number" min="0" class="form-control" name="blance" value="{{$data?->blance}}">
                </div>
                <div class="col-md-6">
                    <label for="jobNumber" class="form-label">Total Amount </label>
                    <input type="number" min="0" class="form-control" name="total" value="{{$data?->total}}">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Payment Mode</label>
                    <select name="payment_mode" id="" class="form-control">
                        <option value="" selected disabled>Select Payment Mode</option>
                        <option value="cash" {{$data?->payment_mode=='cash'?'selected':''}}>Cash</option>
                        <option value="card" {{$data?->payment_mode=='card'?'selected':''}}>Card</option>
                        <option value="banktransfer" {{$data?->payment_mode=='banktransfer'?'selected':''}}>Bank Transfer</option>
                        <option value="upi" {{$data?->payment_mode=='upi'?'selected':''}}>UPI</option>
                    </select>
                </div>
                <div class="col-md-6">

                    <label for="shifting_date" class="form-label">Shifting Date</label>
                    <input type="text" name="shifting_date" id="shifting_date" class="form-control"
                        placeholder="{{ __('Shifting Date') }}"
                        value="{{\Carbon\Carbon::parse($data?->shifting_date)->format('d-m-Y')}}" required>
                </div>

            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="mobile_no" class="form-label">Mobile number</label>
                    <input type="text" class="form-control" name="mobile_no" id="mobile_number" value="{{$data?->mobile_no}}">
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
