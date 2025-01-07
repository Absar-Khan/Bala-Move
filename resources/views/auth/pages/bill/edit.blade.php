<x-layouts.auth page-title="Edit {{ ucfirst($type) }}" sub-title="Edit {{ ucfirst($type) }}">
    <x-auth.card>
        <x-auth.form form-action="{{ route('bills.update', ['id' => $data->id, 'type' => $type]) }}" enctype="true">
            <div class="row mb-3">
                <div class="col-md-6">
                    <x-auth.booking-list label="Job Number" existing="{{ $data?->booking_id }}" />
                </div>
            </div>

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
                    <input type="hidden" class="form-control" id="type" name="type"
                        value="{{ $type }}">
                        @if ($type== 'invoice')
                        <input type="hidden" name="number" value="{{$data?->number}}">
                        @endif
                    <!-- Bill Details Tab -->
                    <div class="tab-pane fade show active" id="bilty" role="tabpanel" aria-labelledby="bilty-tab">
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="text"
                                value="{{ \Carbon\Carbon::parse($data?->date)->format('d-m-Y') }}"
                                class="form-control" id="date" name="date">
                        </div>

                        <div class="mb-3">
                            <label for="billNumber" class="form-label">Bill Number</label>
                            @if ($type == 'bill')
                                <input type="text" value="{{ $data?->number }}" class="form-control" id="billNumber"
                                    name="number">
                            @else
                                <input type="text" value="{{ $data?->number }}" class="form-control" id="billNumber"
                                    name="number" disabled>
                            @endif

                        </div>
                        <div class="mb-3">
                            <label for="billName" class="form-label">Name</label>
                            <input type="text" value="{{ $data?->name }}" class="form-control" id="billName"
                                name="name">
                        </div>
                        <div class="mb-3">
                            <label for="billCo" class="form-label">C/o</label>
                            <input type="text" value="{{ $data?->co }}" class="form-control" id="billCo"
                                name="co">
                        </div>
                        <div class="mb-3">
                            <label for="billMobile" class="form-label">Mobile number</label>
                            <input type="text" value="{{ $data?->mobile }}" class="form-control" id="billMobile"
                                name="mobile">
                        </div>
                        <div class="mb-3">
                            <label for="vehicleNumber" class="form-label">Vehicle number</label>
                            <input type="text" value="{{ $data?->vehicle_number }}" class="form-control"
                                id="vehicleNumber" name="vehicle_number">
                        </div>
                        @if ($type == 'invoice')
                            <div class="mb-3">
                                <label for="gstNumber" class="form-label">GST number</label>
                                <input type="text" value="{{ $data?->gst_number }}" class="form-control"
                                    id="gstNumber" name="gst_number">
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="movingDate" class="form-label">Moving date</label>
                            <input type="text"
                                value="{{ \Carbon\Carbon::parse($data?->moving_date)->format('d-m-Y') }}"
                                class="form-control" id="movingDate" name="moving_date">
                        </div>

                    </div>

                    <!-- From Details Tab -->
                    <div class="tab-pane fade" id="consignor" role="tabpanel" aria-labelledby="consignor-tab">
                        <div class="mb-3">
                            <label for="fromName" class="form-label">Name</label>
                            <input type="text" value="{{ $data?->from_name }}" class="form-control"
                                id="fromName" name="from_name">
                        </div>
                        <div class="mb-3">
                            <label for="fromDetails" class="form-label">From Address</label>
                            <textarea class="form-control" id="fromDetails" name="from_details">{{ $data?->from_details }}</textarea>
                        </div>
                    </div>

                    <!-- To Details Tab -->
                    <div class="tab-pane fade" id="consignee" role="tabpanel" aria-labelledby="consignee-tab">
                        <div class="mb-3">
                            <label for="toName" class="form-label">Name</label>
                            <input type="text" value="{{ $data?->to_name }}" class="form-control" id="toName"
                                name="to_name">
                        </div>
                        <div class="mb-3">
                            <label for="toDetails" class="form-label">To Address</label>
                            <textarea class="form-control" id="toDetails" name="to_details">{{ $data?->to_details }}</textarea>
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
                                        <select class="form-select freight-visibility" id="freight_visibility"
                                            name="freight_visibility">
                                            <option value="" disabled
                                                {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                {{ __('Select Option') }}</option>
                                            <option value="include"
                                                {{ $data?->freight_visibility == 'include' ? 'selected' : '' }}>Include
                                            </option>
                                            <option value="exclude"
                                                {{ $data?->freight_visibility == 'exclude' ? 'selected' : '' }}>Exclude
                                            </option>
                                            <option value="hide"
                                                {{ $data?->freight_visibility == 'hide' ? 'selected' : '' }}>Hide
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Value</label>
                                        <input type="number" id="freight_value" value="{{ $data?->freight_value }}"
                                            class="form-control freight-value" name="freight_value"
                                            placeholder="Enter Value">
                                    </div>
                                </div>
                            </div>


                            <!-- Packing -->
                            <div class="col-md-6 mb-3">
                                <h5>Packing</h5>
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 me-3">
                                        <label class="form-label">Include/Exclude/Hide</label>
                                        <select class="form-select freight-visibility" name="packing_visibility"
                                            id="packing_visibility"
                                            onchange="toggleInput('packing_visibility', 'packing_value')">
                                            <option value="" disabled
                                                {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                {{ __('Select Option') }}</option>
                                            <option value="include"
                                                {{ $data?->packing_visibility == 'include' ? 'selected' : '' }}>Include
                                            </option>
                                            <option value="exclude"
                                                {{ $data?->packing_visibility == 'exclude' ? 'selected' : '' }}>Exclude
                                            </option>
                                            <option value="hide"
                                                {{ $data?->packing_visibility == 'hide' ? 'selected' : '' }}>Hide
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Value</label>
                                        <input type="number" value="{{ $data?->packing_value }}"
                                            class="form-control" name="packing_value" id="packing_value"
                                            placeholder="Enter Value" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Loading -->
                            <div class="col-md-6 mb-3">
                                <h5>Loading</h5>
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 me-3">
                                        <label class="form-label">Include/Exclude/Hide</label>
                                        <select class="form-select freight-visibility" name="loading_visibility"
                                            id="loading_visibility"
                                            onchange="toggleInput('loading_visibility', 'loading_value')">
                                            <option value="" disabled
                                                {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                {{ __('Select Option') }}</option>
                                            <option value="include"
                                                {{ $data?->loading_visibility == 'include' ? 'selected' : '' }}>Include
                                            </option>
                                            <option value="exclude"
                                                {{ $data?->loading_visibility == 'exclude' ? 'selected' : '' }}>Exclude
                                            </option>
                                            <option value="hide"
                                                {{ $data?->loading_visibility == 'hide' ? 'selected' : '' }}>Hide
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Value</label>
                                        <input type="number" value="{{ $data?->loading_value }}"
                                            class="form-control" name="loading_value" id="loading_value"
                                            placeholder="Enter Value" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Unloading -->
                            <div class="col-md-6 mb-3">
                                <h5>Unloading</h5>
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 me-3">
                                        <label class="form-label">Include/Exclude/Hide</label>
                                        <select class="form-select freight-visibility" name="unloading_visibility"
                                            id="unloading_visibility"
                                            onchange="toggleInput('unloading_visibility', 'unloading_value')">
                                            <option value="" disabled
                                                {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                {{ __('Select Option') }}</option>
                                            <option value="include"
                                                {{ $data?->unloading_visibility == 'include' ? 'selected' : '' }}>
                                                Include</option>
                                            <option value="exclude"
                                                {{ $data?->unloading_visibility == 'exclude' ? 'selected' : '' }}>
                                                Exclude</option>
                                            <option value="hide"
                                                {{ $data?->unloading_visibility == 'hide' ? 'selected' : '' }}>Hide
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Value</label>
                                        <input type="number" value="{{ $data?->unloading_value }}"
                                            class="form-control" name="unloading_value" id="unloading_value"
                                            placeholder="Enter Value" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Unpacking -->
                            <div class="col-md-6 mb-3">
                                <h5>Unpacking</h5>
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 me-3">
                                        <label class="form-label">Include/Exclude/Hide</label>
                                        <select class="form-select freight-visibility" name="unpacking_visibility"
                                            id="unpacking_visibility"
                                            onchange="toggleInput('unpacking_visibility', 'unpacking_value')">
                                            <option value="" disabled
                                                {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                {{ __('Select Option') }}</option>
                                            <option value="include"
                                                {{ $data?->unpacking_visibility == 'include' ? 'selected' : '' }}>
                                                Include</option>
                                            <option value="exclude"
                                                {{ $data?->unpacking_visibility == 'exclude' ? 'selected' : '' }}>
                                                Exclude</option>
                                            <option value="hide"
                                                {{ $data?->unpacking_visibility == 'hide' ? 'selected' : '' }}>Hide
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Value</label>
                                        <input type="number" value="{{ $data?->unpacking_value }}"
                                            class="form-control" name="unpacking_value" id="unpacking_value"
                                            placeholder="Enter Value" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Insurance -->
                            <div class="col-md-6 mb-3">
                                <h5>Insurance</h5>
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 me-3">
                                        <label class="form-label">Include/Exclude/Hide</label>
                                        <select class="form-select freight-visibility" name="insurance_visibility"
                                            id="insurance_visibility"
                                            onchange="toggleInput('insurance_visibility', 'insurance_value')">
                                            <option value="" disabled
                                                {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                {{ __('Select Option') }}</option>
                                            <option value="include"
                                                {{ $data?->insurance_visibility == 'include' ? 'selected' : '' }}>
                                                Include</option>
                                            <option value="exclude"
                                                {{ $data?->insurance_visibility == 'exclude' ? 'selected' : '' }}>
                                                Exclude</option>
                                            <option value="hide"
                                                {{ $data?->insurance_visibility == 'hide' ? 'selected' : '' }}>Hide
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Value</label>
                                        <input type="number" value="{{ $data?->insurance_value }}"
                                            class="form-control" name="insurance_value" id="insurance_value"
                                            placeholder="Enter Value" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Car -->
                            <div class="col-md-6 mb-3">
                                <h5>Car</h5>
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 me-3">
                                        <label class="form-label">Include/Exclude/Hide</label>
                                        <select class="form-select freight-visibility" name="car_visibility"
                                            id="car_visibility" onchange="toggleInput('car_visibility', 'car_value')">
                                            <option value="" disabled
                                                {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                {{ __('Select Option') }}</option>
                                            <option value="include"
                                                {{ $data?->car_visibility == 'include' ? 'selected' : '' }}>Include
                                            </option>
                                            <option value="exclude"
                                                {{ $data?->car_visibility == 'exclude' ? 'selected' : '' }}>Exclude
                                            </option>
                                            <option value="hide"
                                                {{ $data?->car_visibility == 'hide' ? 'selected' : '' }}>Hide</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Value</label>
                                        <input type="number" value="{{ $data?->car_value }}" class="form-control"
                                            name="car_value" id="car_value" placeholder="Enter Value" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Storage -->
                            <div class="col-md-6 mb-3">
                                <h5>Storage</h5>
                                <div class="d-flex align-items-center">
                                    <div class="col-md-6 me-3">
                                        <label class="form-label">Include/Exclude/Hide</label>
                                        <select class="form-select freight-visibility" name="storage_visibility"
                                            id="storage_visibility"
                                            onchange="toggleInput('storage_visibility', 'storage_value')">
                                            <option value="" disabled
                                                {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                {{ __('Select Option') }}</option>
                                            <option value="include"
                                                {{ $data?->storage_visibility == 'include' ? 'selected' : '' }}>Include
                                            </option>
                                            <option value="exclude"
                                                {{ $data?->storage_visibility == 'exclude' ? 'selected' : '' }}>Exclude
                                            </option>
                                            <option value="hide"
                                                {{ $data?->storage_visibility == 'hide' ? 'selected' : '' }}>Hide
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Value</label>
                                        <input type="number" value="{{ $data?->storage_value }}"
                                            class="form-control" name="storage_value" id="storage_value"
                                            placeholder="Enter Value" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- GST Section -->
                            @if ($type == 'invoice')
                                <div class="col-md-6 mb-3">
                                    <div class="mb-3">
                                        <label class="form-label">GST (%)</label>
                                        <div class="d-flex">
                                            <!-- GST Include/Exclude -->
                                            <div class="col-md-6 me-3">
                                                <label class="form-label">Include/Exclude</label>
                                                <select class="form-select freight-visibility" name="gst_visibility">
                                                    <option value="" disabled
                                                        {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                        {{ __('Select Option') }}</option>
                                                    <option value="include"
                                                        {{ $data?->gst_visibility == 'include' ? 'selected' : '' }}>
                                                        Include
                                                    </option>
                                                    <option value="exclude"
                                                        {{ $data?->gst_visibility == 'exclude' ? 'selected' : '' }}>
                                                        Exclude
                                                    </option>
                                                </select>
                                            </div>

                                            <!-- GST Percentage -->
                                            <div class="col-md-6">
                                                <label class="form-label">Percentage</label>
                                                <select class="form-select freight-visibility" name="gst_percentage">
                                                    <option value="" disabled
                                                        {{ !$data?->freight_visibility ? 'selected' : '' }}>
                                                        {{ __('Select Option') }}</option>
                                                    <option value="0"
                                                        {{ $data?->gst_percentage == '0' ? 'selected' : '' }}>0%
                                                    </option>
                                                    <option value="5"
                                                        {{ $data?->gst_percentage == '5' ? 'selected' : '' }}>5%
                                                    </option>
                                                    <option value="12"
                                                        {{ $data?->gst_percentage == '12' ? 'selected' : '' }}>12%
                                                    </option>
                                                    <option value="18"
                                                        {{ $data?->gst_percentage == '18' ? 'selected' : '' }}>18%
                                                    </option>

                                                </select>
                                            </div>
                                            {{-- Payment Type --}}
                                            <div class="col-md-6 mb-3">
                                                <label for="name" class="form-label">Payment Type</label>
                                                <select name="payment_type" class="form-control form-select">
                                                    <option value="" selected disabled>Select Payment Type
                                                    </option>
                                                    <option value="bank"
                                                        {{ $data?->payment_type == 'bank' ? 'selected' : '' }}>Bank
                                                        Transfer</option>
                                                    <option value="upi"
                                                        {{ $data?->payment_type == 'upi' ? 'selected' : '' }}>UPI
                                                    </option>
                                                    <option value="cash"
                                                        {{ $data?->payment_type == 'cash' ? 'selected' : '' }}>Cash
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label for="toDetails" class="form-label">Remarks</label>
                                <textarea class="form-control" id="remarks" name="remarks">{{ $data?->remarks }}</textarea>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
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
         });
     });
 </script>
<script>
    function toggleInput(selectId, inputId) {
        var selectElement = document.getElementById(selectId);
        var inputElement = document.getElementById(inputId);

        if (!selectElement) {
            console.warn(`Select element with id ${selectId} not found.`);
            return;
        }

        if (!inputElement) {
            console.warn(`Input element with id ${inputId} not found.`);
            return;
        }

        if (selectElement.value === 'exclude') {
            inputElement.disabled = false;
        } else {
            inputElement.disabled = true;
            inputElement.value = '';
        }
    }

    function initializeToggle() {
        const fieldMappings = [{
                select: 'freight_visibility',
                input: 'freight_value'
            },
            {
                select: 'packing_visibility',
                input: 'packing_value'
            },
            {
                select: 'loading_visibility',
                input: 'loading_value'
            },
            {
                select: 'unloading_visibility',
                input: 'unloading_value'
            },
            {
                select: 'unpacking_visibility',
                input: 'unpacking_value'
            },
            {
                select: 'insurance_visibility',
                input: 'insurance_value'
            },
            {
                select: 'car_visibility',
                input: 'car_value'
            },
            {
                select: 'storage_visibility',
                input: 'storage_value'
            }

        ];

        fieldMappings.forEach(field => {
            toggleInput(field.select, field.input);

            var selectElement = document.getElementById(field.select);
            if (selectElement) {
                selectElement.addEventListener('change', function() {
                    toggleInput(field.select, field.input);
                });
            }
        });
    }

    window.addEventListener('DOMContentLoaded', initializeToggle);
</script>
