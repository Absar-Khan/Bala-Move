<x-layouts.auth page-title="Create {{ ucfirst($type) }}" sub-title="Create {{ ucfirst($type) }}">
    <x-auth.card>
        <x-auth.form form-action="{{ route('bills.store') }}" enctype="true">
            <div class="row mb-3">
                <div class="col-md-6">
                    <x-auth.booking-list label="Job Number" existing="{{ request()->booking_id }}" />
                </div>
                @php
                    $data=App\Models\Bill::where('booking_id',request()->booking_id)
                    ->where('type',request()->type)
                    ->first();
                @endphp
                <div class="container mt-4">
                    <ul class="nav nav-tabs" id="billTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="bilty-tab" data-bs-toggle="tab" data-bs-target="#bilty"
                                type="button" role="tab" aria-controls="bilty" aria-selected="true">Bill
                                Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="consignor-tab" data-bs-toggle="tab" data-bs-target="#consignor"
                                type="button" role="tab" aria-controls="consignor" aria-selected="false">From
                                Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="consignee-tab" data-bs-toggle="tab" data-bs-target="#consignee"
                                type="button" role="tab" aria-controls="consignee" aria-selected="false">To
                                Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="charges-tab" data-bs-toggle="tab" data-bs-target="#charges"
                                type="button" role="tab" aria-controls="charges" aria-selected="false">Payment
                                Details</button>
                        </li>
                    </ul>
                    <div class="tab-content mt-3" id="billTabsContent">
                        <!-- Bill Details Tab -->
                        <div class="tab-pane fade show active" id="bilty" role="tabpanel"
                            aria-labelledby="bilty-tab">
                            <div class="mb-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="text" class="form-control" id="date"
                                    name="date">
                            </div>
                            <input type="hidden" class="form-control" id="type" name="type"
                                value="{{ $type }}">

                            <div class="mb-3">
                                <label for="billNumber" class="form-label">Bill Number</label>



                                @if ($type == 'bill')
                                    <input type="text" class="form-control" id="billNumber" name="number" value="{{$data?->number}}">
                                @else
                                    <input type="text" class="form-control" id="billNumber" name="number" disabled>
                                @endif

                            </div>

                            <div class="mb-3">
                                <label for="billName" class="form-label">Name</label>
                                <input type="text" class="form-control"  name="name" id="name" value="{{$data?->name}}">
                            </div>
                            <div class="mb-3">
                                <label for="billCo" class="form-label">C/o</label>
                                <input type="text" class="form-control" id="billCo" name="co" value="{{$data?->co}}">
                            </div>
                            <div class="mb-3">
                                <label for="billMobile" class="form-label">Mobile number</label>
                                <input type="text" class="form-control" name="mobile" id="mobile_number" value="{{$data?->mobile}}">
                            </div>
                            <div class="mb-3">
                                <label for="vehicleNumber" class="form-label">Vehicle number</label>
                                <input type="text" class="form-control" id="vehicle_number" name="vehicle_number" value="{{$data?->vehicle_number}}">
                            </div>
                            @if ($type == 'invoice')
                                <div class="mb-3">
                                    <label for="gstNumber" class="form-label">GST number</label>
                                    <input type="text" class="form-control" id="gstNumber" name="gst_number" value="{{$data?->gst_number}}">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="movingDate" class="form-label">Moving date</label>
                                <input type="text" class="form-control" id="movingDate"
                                    name="moving_date" value="{{\Carbon\Carbon::parse($data?->moving_date)->format('d-m-Y')}}">
                            </div>
                        </div>

                        <!-- From Details Tab -->
                        <div class="tab-pane fade" id="consignor" role="tabpanel" aria-labelledby="consignor-tab">
                            <div class="mb-3">
                                <label for="fromName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="fromname" name="from_name" value="{{$data?->from_name}}">
                            </div>
                            <div class="mb-3">
                                <label for="fromDetails" class="form-label">From Address</label>
                                <textarea class="form-control" id="from_address" name="from_details">{{$data?->from_details}}</textarea>
                            </div>
                        </div>

                        <!-- To Details Tab -->
                        <div class="tab-pane fade" id="consignee" role="tabpanel" aria-labelledby="consignee-tab">
                            <div class="mb-3">
                                <label for="toName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="toname" name="to_name" value="{{$data?->to_name}}">
                            </div>
                            <div class="mb-3">
                                <label for="toDetails" class="form-label">To Address</label>
                                <textarea class="form-control" id="to_address" name="to_details">{{$data?->to_details}}</textarea>
                            </div>
                        </div>

                        <!-- Payment Details -->
                        <div class="tab-pane fade" id="charges" role="tabpanel" aria-labelledby="charges-tab">
                            <div class="row">
                                <!-- Freight -->
                                <div class="col-md-6 mb-3">
                                    <h5>Freight</h5>
                                    <div class="d-flex align-items-center">
                                        <div class="col-md-6 me-3">
                                            <label class="form-label">Include/Exclude/Hide</label>
                                            <select class="form-select freight-visibility" name="freight_visibility">
                                                <option value="include" {{$data?->freight_visibility=='include'?'selected':''}}>Include</option>
                                                <option value="exclude" {{$data?->freight_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                <option value="hide" {{$data?->freight_visibility=='hide'?'selected':''}}>Hide</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Value</label>
                                            <input type="text" class="form-control freight-value"
                                                name="freight_value" placeholder="Enter Value" value="{{$data?->freight_value}}" disabled>
                                        </div>
                                    </div>
                                </div>


                                <!-- Packing -->
                                <div class="col-md-6 mb-3">
                                    <h5>Packing</h5>
                                    <div class="d-flex align-items-center">

                                        <div class="col-md-6 me-3">
                                            <label class="form-label">Include/Exclude/Hide</label>
                                            <select class="form-select freight-visibility" name="packing_visibility">
                                                <option value="include" {{$data?->packing_visibility=='include'?'selected':''}}>Include</option>
                                                <option value="exclude" {{$data?->packing_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                <option value="hide" {{$data?->packing_visibility=='hide'?'selected':''}}>Hide</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Value</label>
                                            <input type="text" class="form-control" name="packing_value"
                                                placeholder="Enter Value" value="{{$data?->packing_value}}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Loading -->
                                <div class="col-md-6 mb-3">
                                    <h5>Loading</h5>
                                    <div class="d-flex align-items-center">

                                        <div class="col-md-6 me-3">
                                            <label class="form-label">Include/Exclude/Hide</label>
                                            <select class="form-select freight-visibility" name="loading_visibility">
                                                <option value="include" {{$data?->loading_visibility=='include'?'selected':''}}>Include</option>
                                                <option value="exclude" {{$data?->loading_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                <option value="hide" {{$data?->loading_visibility=='hide'?'selected':''}}>Hide</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Value</label>
                                            <input type="text" class="form-control" name="loading_value"
                                                placeholder="Enter Value" value="{{$data?->loading_value}}">
                                        </div>
                                    </div>
                                </div>
                                <!-- Unloading -->
                                <div class="col-md-6 mb-3">
                                    <h5>Unloading</h5>
                                    <div class="d-flex align-items-center">

                                        <div class="col-md-6 me-3">
                                            <label class="form-label">Include/Exclude/Hide</label>
                                            <select class="form-select freight-visibility"
                                                name="unloading_visibility">
                                                <option value="include" {{$data?->unloading_visibility=='include'?'selected':''}}>Include</option>
                                                <option value="exclude" {{$data?->unloading_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                <option value="hide" {{$data?->unloading_visibility=='hide'?'selected':''}}>Hide</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Value</label>
                                            <input type="text" class="form-control" name="unloading_value"
                                                placeholder="Enter Value" value="{{$data?->unloading_value}}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Unpacking -->
                                <div class="col-md-6 mb-3">
                                    <h5>Unpacking</h5>
                                    <div class="d-flex align-items-center">

                                        <div class="col-md-6 me-3">
                                            <label class="form-label">Include/Exclude/Hide</label>
                                            <select class="form-select freight-visibility"
                                                name="unpacking_visibility">
                                                <option value="include" {{$data?->unpacking_visibility=='include'?'selected':''}}>Include</option>
                                                <option value="exclude" {{$data?->unpacking_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                <option value="hide" {{$data?->unpacking_visibility=='hide'?'selected':''}}>Hide</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Value</label>
                                            <input type="text" class="form-control" name="unpacking_value"
                                                placeholder="Enter Value" value="{{$data?->unpacking_value}}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Insurance -->
                                <div class="col-md-6 mb-3">
                                    <h5>Insurance</h5>
                                    <div class="d-flex align-items-center">

                                        <div class="col-md-6 me-3">
                                            <label class="form-label">Include/Exclude/Hide</label>
                                            <select class="form-select freight-visibility"
                                                name="insurance_visibility">
                                                <option value="include" {{$data?->insurance_visibility=='include'?'selected':''}}>Include</option>
                                                <option value="exclude" {{$data?->insurance_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                <option value="hide" {{$data?->insurance_visibility=='hide'?'selected':''}}>Hide</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Value</label>
                                            <input type="text" class="form-control" name="insurance_value"
                                                placeholder="Enter Value" value="{{$data?->insurance_value}}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Car -->
                                <div class="col-md-6 mb-3">
                                    <h5>Car</h5>
                                    <div class="d-flex align-items-center">

                                        <div class="col-md-6 me-3">
                                            <label class="form-label">Include/Exclude/Hide</label>
                                            <select class="form-select freight-visibility" name="car_visibility">
                                                <option value="include" {{$data?->car_visibility=='include'?'selected':''}}>Include</option>
                                                <option value="exclude"  {{$data?->car_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                <option value="hide"  {{$data?->car_visibility=='hide'?'selected':''}}>Hide</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Value</label>
                                            <input type="text" class="form-control" name="car_value"
                                                placeholder="Enter Value" value="{{$data?->car_value}}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Storage -->
                                <div class="col-md-6 mb-3">
                                    <h5>Storage</h5>
                                    <div class="d-flex align-items-center">

                                        <div class="col-md-6 me-3">
                                            <label class="form-label">Include/Exclude/Hide</label>
                                            <select class="form-select freight-visibility" name="storage_visibility">
                                                <option value="include" {{$data?->storage_visibility=='include'?'selected':''}}>Include</option>
                                                <option value="exclude" {{$data?->storage_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                <option value="hide" {{$data?->storage_visibility=='hide'?'selected':''}}>Hide</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Value</label>
                                            <input type="text" class="form-control" name="storage_value"
                                                placeholder="Enter Value" value="{{$data?->storage_value}}">
                                        </div>
                                    </div>
                                </div>
                                @if ($type == 'invoice')
                                    <!-- GST Section -->
                                    <div class="col-md-6 mb-3">
                                        <div class="mb-3">
                                            <label class="form-label">GST</label>
                                            <div class="d-flex">

                                                <div class="col-md-6 me-3">
                                                    <label class="form-label">Include/Exclude</label>
                                                    <select class="form-select gst-visibility" name="gst_visibility">
                                                        <option value="include" {{$data?->gst_visibility=='include'?'selected':''}}>Include</option>
                                                        <option value="exclude" {{$data?->gst_visibility=='exclude'?'selected':''}}>Exclude</option>
                                                    </select>
                                                </div>


                                                <div class="col-md-6">
                                                    <label class="form-label">GST (%)</label>
                                                    <select class="form-select gst-percentage" name="gst_percentage">
                                                        <option value="0" {{$data?->gst_percentage==0?'selected':''}}>0%</option>
                                                        <option value="5" {{$data?->gst_percentage==5?'selected':''}}>5%</option>
                                                        <option value="12" {{$data?->gst_percentage==12?'selected':''}}>12%</option>
                                                        <option value="18" {{$data?->gst_percentage==18?'selected':''}}>18%</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-md-6 mb-3">
                                        <div class="mb-3">
                                            <label class="form-label">GST Type</label>
                                            <select class="form-select freight-visibility" name="storage_gst_type">
                                                <option value="cgst_sgst" {{$data?->storage_gst_type=='cgst_sgst'?'selected':''}}>CGST/SGST</option>
                                                <option value="cgst_ugst" {{$data?->storage_gst_type=='cgst_ugst'?'selected':''}}>CGST/UGST</option>
                                                <option value="igst" {{$data?->storage_gst_type=='igst'?'selected':''}}>IGST</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Payment Type</label>
                                        <select name="payment_type" class="form-control form-select">
                                            <option value="" selected disabled>Select Payment Type</option>
                                            <option value="bank" {{$data?->payment_type=='bank'?'selected':''}}>Bank Transfer</option>
                                            <option value="upi" {{$data?->payment_type=='upi'?'selected':''}}>Upi</option>
                                            <option value="cash" {{$data?->payment_type=='cash'?'selected':''}}>Cash</option>
                                        </select>
                                    </div>
                                @endif
                                <div class="mb-3">
                                    <label for="toDetails" class="form-label">Remarks</label>
                                    <textarea class="form-control" id="remarks" name="remarks">{{$data?->remarks}}</textarea>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
            {{-- <x-auth.input-button btn-class="mb-3 btn-primary" btn-type="submit" btn-value="{{ __('Save') }}" /> --}}
            <div class="d-flex justify-content-end mb-3">
                <button type="button" class="btn btn-primary me-2" id="previousBtn">Previous</button>
                <button type="button" class="btn btn-primary me-2"  id="nextBtn" >Next</button>
                <button type="submit" class="btn btn-success d-none" id="saveBtn">Save</button>
            </div>

        </x-auth.form>
    </x-auth.card>
</x-layouts.auth>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
 <script>
     document.addEventListener('DOMContentLoaded', function() {
         flatpickr("#movingDate", {
             dateFormat: "d-m-Y",
             minDate: new Date(),
         });
         flatpickr("#date", {
             dateFormat: "d-m-Y",
             minDate: new Date(),
             defaultDate: new Date()
         });
     });
 </script>
<script>
    const visibilityDropdowns = document.querySelectorAll('.freight-visibility');

    visibilityDropdowns.forEach(dropdown => {
        dropdown.addEventListener('change', function() {
            const valueInput = this.closest('.d-flex').querySelector('input[type="text"]');
            if (this.value === 'exclude') {
                valueInput.disabled = false;
            } else {
                valueInput.disabled = true;
                valueInput.value = '';
            }
        });
        const defaultInput = dropdown.closest('.d-flex').querySelector('input[type="text"]');
        if (defaultInput) {
            defaultInput.disabled = true;
        }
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
