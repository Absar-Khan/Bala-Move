<x-layouts.auth page-title="Create Bilty" sub-title="Create Bilty">
    <x-auth.card>

        <x-auth.form form-action="{{ route('bilties.store') }}" enctype="true">
            <div class="row mb-3">
                <div class="col-md-6">
                    <x-auth.booking-list label="Job Number" existing="{{ request()->booking_id }}" />
                </div>
                @php
                    $data=App\Models\Bilty::where('booking_id',request()->booking_id)->first();
                @endphp
                <div class="conatiner mt-4">
                    <ul class="nav nav-tabs" id="billTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="bilty-tab" data-bs-toggle="tab" data-bs-target="#bilty"
                                type="button" role="tab" aria-controls="bilty" aria-selected="true">Bilty</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="consignor-tab" data-bs-toggle="tab" data-bs-target="#consignor"
                                type="button" role="tab" aria-controls="consignor"
                                aria-selected="false">Consignor</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="consignee-tab" data-bs-toggle="tab" data-bs-target="#consignee"
                                type="button" role="tab" aria-controls="consignee"
                                aria-selected="false">Consignee</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="goods-details-tab" data-bs-toggle="tab"
                                data-bs-target="#goods-details" type="button" role="tab"
                                aria-controls="goods-details" aria-selected="false">Goods Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="insurance-tab" data-bs-toggle="tab" data-bs-target="#insurance"
                                type="button" role="tab" aria-controls="insurance"
                                aria-selected="false">Insurance</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="halting-charges-tab" data-bs-toggle="tab"
                                data-bs-target="#halting-charges" type="button" role="tab"
                                aria-controls="halting-charges" aria-selected="false">Halting Charges</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments"
                                type="button" role="tab" aria-controls="payments"
                                aria-selected="false">Payments</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="invoice-tab" data-bs-toggle="tab" data-bs-target="#invoice"
                                type="button" role="tab" aria-controls="invoice"
                                aria-selected="false">Invoice</button>
                        </li>
                    </ul>
                    <div class="tab-content mt-3" id="billTabsContent">
                        <!-- Bilty Tab -->
                        <div class="tab-pane fade show active" id="bilty" role="tabpanel"
                            aria-labelledby="bilty-tab">
                            <div class="mb-3">
                                <label for="lrNumber" class="form-label fs  fw-semibold">
                                    LR/Consignment No: <span
                                        class="badge bg-warning text-dark">{{ $lr_number }}</span>
                                </label>
                            </div>
                            <div class="mb-3">
                                <label for="lrDate" class="form-label">LR Date</label>
                                <input type="text" class="form-control" id="lrDate" name="lr_date">
                            </div>
                            <div class="mb-3">
                                <label for="fromLocation" class="form-label">From</label>
                                <input type="text" class="form-control" id="move_from" name="from_location" value="{{$data?->from_location}}">
                            </div>
                            <div class="mb-3">
                                <label for="toLocation" class="form-label">To</label>
                                <input type="text" class="form-control" id="move_to" name="to_location" value="{{$data?->to_location}}">
                            </div>
                            <div class="mb-3">
                                <label for="vehicleNumber" class="form-label">Vehicle Number</label>
                                <input type="text" class="form-control" id="vehicle_number"
                                    name="vehicle_number" value="{{$data?->vehicle_number}}">
                            </div>
                            <div class="mb-3">
                                <label for="mobileNumber" class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" id="mobile_number" name="mobile_number" value="{{$data?->mobile_number}}">
                            </div>
                            <div class="mb-3">
                                <label for="riskCarrier" class="form-label">Risk</label>
                                <select class="form-select" id="riskCarrier" name="risk_carrier">
                                    <option value="owner" {{$data?->risk_carrier=='owner'?'selected':''}}>Owner</option>
                                    <option value="carrier" {{$data?->risk_carrier=='carrier'?'selected':''}}>Carrier</option>
                                </select>
                            </div>
                        </div>

                        <!-- Consignor Tab -->
                        <div class="tab-pane fade" id="consignor" role="tabpanel" aria-labelledby="consignor-tab">
                            <div class="mb-3">
                                <label for="consignorName" class="form-label">Consignor Name</label>
                                <input type="text" class="form-control" id="consignor_name"
                                    name="consignor_name" value="{{$data?->consignor_name}}">
                                {{-- <select class="form-select" id="consignorName" name="consignor_name">

                                    @foreach (auth()->user()?->company?->employee as $employee)
                                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                        @endforeach
                                </select> --}}
                            </div>
                            <div class="mb-3">
                                <label for="consignorPincode" class="form-label">Consignor Pincode</label>
                                <input type="text" class="form-control" id="consignorPincode"
                                    name="consignor_pincode" value="{{$data?->consignor_pincode}}">
                            </div>
                            <div class="mb-3">
                                <label for="consignorAddress" class="form-label">Consignor Address</label>
                                <textarea class="form-control" id="from_address" name="consignor_address">{{$data?->consignor_address}}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="consignorMobile" class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" id="consignor_mobile_number"
                                    name="consignor_mobile" value="{{$data?->consignor_mobile}}">
                            </div>
                            <div class="mb-3">
                                <label for="consignorGst" class="form-label">Consignor GST Number</label>
                                <input type="text" class="form-control" id="consignorGst" name="consignor_gst" value="{{$data?->consignor_gst}}">
                            </div>
                        </div>

                        <!-- Consignee Tab -->
                        <div class="tab-pane fade" id="consignee" role="tabpanel" aria-labelledby="consignee-tab">
                            <div class="mb-3">
                                <label for="consigneeName" class="form-label">Consignee Name</label>
                                <input type="text" class="form-control" id="consignee_name"
                                    name="consignee_name" value="{{$data?->consignee_name}}">
                            </div>
                            <div class="mb-3">
                                <label for="consigneePincode" class="form-label">Consignee Pincode</label>
                                <input type="text" class="form-control" id="consigneePincode"
                                    name="consignee_pincode" value="{{$data?->consignee_pincode}}">
                            </div>
                            <div class="mb-3">
                                <label for="consigneeAddress" class="form-label">Consignee Address</label>
                                <textarea class="form-control" id="consignee_to_address" name="consignee_address">{{$data?->consignee_address}}</textarea>
                            </div>
                            {{-- <div class="mb-3">
                                <label for="consigneeCity" class="form-label">City</label>
                                <input type="text" class="form-control" id="consigneeCity" name="consignee_city">
                            </div> --}}
                            <div class="mb-3">
                                <label for="consigneeMobile" class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" id="consignee_mobile_number"
                                    name="consignee_mobile" value="{{$data?->consignee_mobile}}">
                            </div>
                            <div class="mb-3">
                                <label for="consigneeGst" class="form-label">Consignee GST Number</label>
                                <input type="text" class="form-control" id="consigneeGst" name="consignee_gst" value="{{$data?->consignee_gst}}">
                            </div>
                        </div>

                        <!-- Goods Details Tab -->
                        <div class="tab-pane fade" id="goods-details" role="tabpanel"
                            aria-labelledby="goods-details-tab">
                            <div class="mb-3">
                                <label for="goodsDescription" class="form-label">Description</label>
                                <textarea class="form-control" id="goodsDescription" name="goods_description">{{ old('goods_description', $data->goods_description ?? 'Old and used household goods. Not for sale. For personal use only') }}</textarea>
                            </div>

                            <div class="mb-3">

                                <label for="actualWeight" class="form-label">Number</label>
                                <input type="text" class="form-control" id="actualWeight" name="number" value="{{$data?->number}}">
                            </div>
                            <div class="mb-3">
                                <label for="actualWeight" class="form-label">Actual Weight</label>
                                <input type="number" class="form-control" id="actualWeight" name="actual_weight" value="{{$data?->actual_weight}}">
                            </div>
                            <div class="mb-3">
                                <label for="chargedWeight" class="form-label">Charged Weight</label>
                                <input type="number" class="form-control" id="chargedWeight" name="charged_weight" value="{{$data?->charged_weight}}">
                            </div>
                            <div class="mb-3">
                                <label for="weightUnit" class="form-label">Weight (kg/m³/ltr/CBM/cft/ftl/None)</label>
                                <select class="form-select" id="weightUnit" name="weight_unit">
                                    <option value="kg" {{$data?->weight_unit=='kg'?'selected':''}}>kg</option>
                                    <option value="m3" {{$data?->weight_unit=='m3'?'selected':''}}>m³</option>
                                    <option value="ltr" {{$data?->weight_unit=='ltr'?'selected':''}}>ltr</option>
                                    <option value="CBM" {{$data?->weight_unit=='CBM'?'selected':''}}>CBM</option>
                                    <option value="cft" {{$data?->weight_unit=='cft'?'selected':''}}>cft</option>
                                    <option value="ftl" {{$data?->weight_unit=='ftl'?'selected':''}}>ftl</option>
                                    <option value="none" {{$data?->weight_unit=='none'?'selected':''}}>None</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="privateMarks" class="form-label">Private Marks</label>
                                <textarea class="form-control" id="privateMarks" name="private_marks">{{$data?->private_marks}}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="privateMarks" class="form-label">Note</label>
                                <textarea class="form-control" id="privateMarks" name="note">{{$data?->note}}</textarea>
                            </div>
                        </div>

                        <!-- Insurance Tab -->
                        <div class="tab-pane fade" id="insurance" role="tabpanel" aria-labelledby="insurance-tab">
                            <div class="mb-3">
                                <label for="insuranceCompany" class="form-label">Insurance Company</label>
                                <input type="text" class="form-control" id="insuranceCompany"
                                    name="insurance_company" value="{{$data?->insurance_company}}">
                            </div>
                            <div class="mb-3">
                                <label for="policyNumber" class="form-label">Policy Number</label>
                                <input type="text" class="form-control" id="policyNumber" name="policy_number" value="{{$data?->policy_number}}">
                            </div>
                            <div class="mb-3">
                                <label for="policyDate" class="form-label">Policy Date</label>
                                <input type="text" class="form-control" id="policyDate" name="policy_date" value="{{$data?->policy_date}}">
                            </div>
                            <div class="mb-3">
                                <label for="insuranceAmount" class="form-label">Insurance Amount</label>
                                <input type="number" class="form-control" id="insuranceAmount"
                                    name="insurance_amount" value="{{$data?->insurance_amount}}">
                            </div>
                        </div>

                        <!-- Halting Charges Tab -->
                        <div class="tab-pane fade" id="halting-charges" role="tabpanel"
                            aria-labelledby="halting-charges-tab">
                            <div class="mb-3">
                                <label for="haltingAmount" class="form-label">
                                    amount <span id="amountDisplay">------</span> per day
                                </label>
                                <input type="number" class="form-control" id="haltingAmount" name="halting_amount" value="{{$data?->halting_amount}}">
                            </div>
                            <div class="mb-3">
                                <label for="haltingPerDay" class="form-label">
                                    after <span id="daysDisplay">------</span> days
                                </label>
                                <input type="text" class="form-control" id="haltingPerDay"
                                    name="halting_per_day" value="{{$data?->halting_per_day}}">
                            </div>
                        </div>

                        <!-- Payments Tab -->
                        <div class="tab-pane fade" id="payments" role="tabpanel" aria-labelledby="payments-tab">
                            <div class="mb-3">
                                <label for="freight" class="form-label">Freight</label>
                                <input type="number" class="form-control" id="freight" name="freight" value="{{$data?->freight}}">
                            </div>
                            <div class="mb-3">
                                <label for="toPay" class="form-label">To Pay</label>
                                <input type="number" class="form-control" id="toPay" name="to_pay" value="{{$data?->to_pay}}">
                            </div>
                            <div class="mb-3">
                                <label for="payableAt" class="form-label">To Be Paid At</label>
                                <input type="number" class="form-control" id="payableAt" name="payable_at" value="{{$data?->payable_at}}">
                            </div>
                            <div class="mb-3">
                                <label for="payableAt" class="form-label">Paid</label>
                                <input type="number" class="form-control" id="payableAt" name="paid" value="{{$data?->paid}}">
                            </div>
                            <div class="mb-3">
                                <label for="packing" class="form-label">Packing</label>
                                <input type="number" class="form-control" id="packing" name="packing" value="{{$data?->packing}}">
                            </div>
                            <div class="mb-3">
                                <label for="loading" class="form-label">Loading</label>
                                <input type="number" class="form-control" id="loading" name="loading" value="{{$data?->loading}}">
                            </div>
                            <div class="mb-3">
                                <label for="unloading" class="form-label">Unloading</label>
                                <input type="number" class="form-control" id="unloading" name="unloading" value="{{$data?->unloading}}">
                            </div>
                            <div class="mb-3">
                                <label for="otherCharges" class="form-label"> ST Charge</label>
                                <input type="number" class="form-control" id="STCharge" name="st_charge" value="{{$data?->st_charge}}">
                            </div>
                            <div class="mb-3">
                                <label for="otherCharges" class="form-label">GST Charge</label>
                                <input type="number" class="form-control" id="GSTCharge" name="gst_charge" value="{{$data?->gst_charge}}">
                            </div>
                            <div class="mb-3">
                                <label for="otherCharges" class="form-label">Other Charges</label>
                                <input type="number" class="form-control" id="otherCharges" name="other_charges" value="{{$data?->other_charges}}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">GST Payable By</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gst_payable"
                                        id="gstConsignor" value="consignor" checked>
                                    <label class="form-check-label" for="gstConsignor">
                                        Consignor
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gst_payable"
                                        id="gstConsignee" value="consignee">
                                    <label class="form-check-label" for="gstConsignee">
                                        Consignee
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- invoice Tab --}}
                        <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="payments-tab">
                            <div class="mb-3">
                                <label for="freight" class="form-label">Invoice Number</label>
                                <input type="number" min="0" class="form-control" id="freight"
                                    name="invoice_number" value="{{$data?->invoice_number}}">
                            </div>
                            <div class="mb-3">
                                <label for="freight" class="form-label">Goods Value</label>
                                <input type="number" min="0" class="form-control" id="freight"
                                    name="goods_value" value="{{$data?->goods_value}}">
                            </div>
                            <div class="mb-3">
                                <label for="freight" class="form-label">Date</label>
                                <input type="text" class="form-control" id="invoice_date" name="date" value="{{\Carbon\Carbon::parse($data?->date)->format('d-m-Y')}}">
                            </div>
                        </div>


                    </div>
                </div>


            </div>
            {{-- <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Save') }}" /> --}}
            <div class="d-flex justify-content-end mb-3">
                <button type="button" class="btn btn-primary me-2" id="previousBtn">Previous</button>
                <button type="button" class="btn btn-primary me-2" id="nextBtn">Next</button>
                <button type="submit" class="btn btn-success d-none" id="saveBtn">Save</button>
            </div>
        </x-auth.form>

    </x-auth.card>

</x-layouts.auth>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#lrDate", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
            defaultDate: new Date()
        });
        flatpickr("#policyDate", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
        });
        flatpickr("#invoice_date", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
        });
    });
</script>
<script>
    const haltingAmountInput = document.getElementById('haltingAmount');
    const haltingPerDayInput = document.getElementById('haltingPerDay');
    const amountDisplay = document.getElementById('amountDisplay');
    const daysDisplay = document.getElementById('daysDisplay');

    haltingAmountInput.addEventListener('input', () => {
        amountDisplay.textContent = haltingAmountInput.value || '------';
    });

    haltingPerDayInput.addEventListener('input', () => {
        daysDisplay.textContent = haltingPerDayInput.value || '------';
    });
</script>

<script>
    const tabs = Array.from(document.querySelectorAll('#billTabs .nav-link'));
    const nextBtn = document.getElementById('nextBtn');
    const previousBtn = document.getElementById('previousBtn');
    const saveBtn = document.getElementById('saveBtn');

    function activateTab(index) {
        if (index >= 0 && index < tabs.length) {
            const tabTrigger = new bootstrap.Tab(tabs[index]);
            tabTrigger.show();
            toggleSaveButton(index);
        }
    }

    function toggleSaveButton(index) {
        if (index === tabs.length - 1) {
            saveBtn.classList.remove('d-none');
            nextBtn.classList.add('d-none');
        } else {
            saveBtn.classList.add('d-none');
            nextBtn.classList.remove('d-none');
        }
    }

    nextBtn.addEventListener('click', () => {
        const activeIndex = tabs.findIndex(tab => tab.classList.contains('active'));
        activateTab(activeIndex + 1);
    });

    previousBtn.addEventListener('click', () => {
        const activeIndex = tabs.findIndex(tab => tab.classList.contains('active'));
        activateTab(activeIndex - 1);
    });

    tabs.forEach((tab, index) => {
        tab.addEventListener('shown.bs.tab', () => {
            toggleSaveButton(index);
        });
    });
</script>
