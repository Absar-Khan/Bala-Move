<x-layouts.auth page-title="Money Receipt" sub-title="Money Receipt">
    <x-auth.card>

        <x-auth.form form-action="{{ route('bills.store') }}" enctype="true">
            <div class="row mb-3">
                <div class="col-md-6">
                    <x-auth.booking-list label="Job Number" />
                </div>
                <div class="col-md-6 mt-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" >
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="jobNumber" class="form-label">Move From</label>
                        <input type="text" class="form-control"id="move_from" name="move_from">
                    </div>
                    <div class="col-md-6">
                        <label for="jobNumber" class="form-label">Move To</label>
                        <input type="text" class="form-control"id="move_to" name="move_to">
                    </div>
                </div>

            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Payment Type</label>
                    <select name="payment_type" class="form-control">
                        <option value="" selected disabled>Select Payment Type</option>
                        <option value="advance">Advance</option>
                        <option value="part">Part</option>
                        <option value="full">Full</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Payment Amount</label>
                    <input type="number" min="0" class="form-control" name="payment_amount">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Blance</label>
                    <input type="number" min="0" class="form-control" name="blance">
                </div>
                <div class="col-md-6">
                    <label for="jobNumber" class="form-label">Total Amount </label>
                    <input type="number" min="0" class="form-control" name="total">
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
                    <input type="date" class="form-control" name="shifting_date" id="shifting_date"  onclick="this.showPicker()">
                </div>

            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="co" class="form-label">C/O</label>
                    <input type="text" class="form-control" name="co" id="co">
                </div>
                <div class="col-md-6">
                    <label for="mobile_no" class="form-label">Mobile number</label>
                    <input type="text" class="form-control" name="mobile_no" id="mobile_no">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="vehicle_no" class="form-label">Vehicle number</label>
                    <input type="number" class="form-control" name="vehicle_no" id="vehicle_no">
                </div>
                <div class="col-md-6">
                    <label for="gst_no" class="form-label">GST number</label>
                    <input type="number" class="form-control" name="gst_no" id="gst_no">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="from" class="form-label">From address</label>
                    <input type="text" class="form-control" name="from" id="from">
                </div>
                <div class="col-md-6">
                    <label for="to" class="form-label">To address</label>
                    <input type="text" class="form-control" name="to" id="to">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </x-auth.form>
    </x-auth.card>
</x-layouts.auth>
