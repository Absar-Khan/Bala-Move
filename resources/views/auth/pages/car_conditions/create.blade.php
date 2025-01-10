<x-layouts.auth page-title="Car Condition" sub-title="Car Condition">
    <x-auth.card>

        <x-auth.form form-action="{{ route('carconditions.store') }}" enctype="true">
            <div class="row mb-3">
                <div class="col-md-6">
                    <x-auth.booking-list label="Job Number" existing="{{ request()->booking_id }}" />
                </div>
            </div>
            @php
                $data=App\Models\CarCondition::where('booking_id',request()->booking_id)->first();
                // dd($data);
            @endphp
            <!-- Owner Details -->
            <div class="mb-3">
                <label for="name" class="form-label">Lr Number</label>
                <input type="text" class="form-control" id="lr_number" name="lr_number" value="{{ request()->lr_number ?? $data?->lr_number ?? '' }}">
            </div>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{old('name',$data?->name??'')}}">
            </div>
            <div class="mb-3">
                <label for="from" class="form-label">From</label>
                <input type="text" class="form-control" id="move_from" name="from" value="{{ old('from',$data?->from??'') }}">
            </div>
            <div class="mb-3">
                <label for="to" class="form-label">To</label>
                <input type="text" class="form-control" id="move_to" name="to" value="{{ old('to',$data?->to??'') }}">
            </div>
            <div class="mb-3">
                <label for="mobile" class="form-label">Mobile Number</label>
                <input type="text" class="form-control" id="mobile_number" name="mobile_number"
                    value="{{ old('mobile_number',$data?->mobile_number??'')}}" >
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email ID</label>
                <input type="email" class="form-control" id="email" name="email_id" value="{{ old('email_id',$data?->email_id??'') }}">
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="text" class="form-control" id="cardate" placeholder="select date" name="date" value="{{ old('date',\Carbon\Carbon::parse($data?->date)->format('d-m-Y')??'') }}">
            </div>
            <div class="mb-3">
                <label for="number" class="form-label">Number</label>
                <input type="number" class="form-control" id="number" min="0" name="number"  value="{{ old('number',$data?->number??'') }}">
            </div>

            <!-- Vehicle Details -->
            <h5 class="mt-4">Vehicle Details</h5>
            <div class="mb-3">
                <label for="vehicle_type" class="form-label">Vehicle Type</label>
                <input type="text" class="form-control" id="vehicle_type" name="vehicle_type"
                    value="{{ old('vehicle_type', $data?->vehicle_type ?? '') }}" >
            </div>
            <div class="mb-3">
                <label for="brand_name" class="form-label">Brand Name</label>
                <input type="text" class="form-control" id="brand_name" name="brand_name"
                    value="{{ old('brand_name', $data?->brand_name ?? '') }}"  >
            </div>
            <div class="mb-3">
                <label for="vehicle_number" class="form-label">Vehicle Number</label>
                <input type="text" class="form-control" id="vehicle_number" name="vehicle_number"
                    value="{{ old('vehicle_number', $data?->vehicle_number ?? '') }}" >
            </div>
            <div class="mb-3">
                <label for="colour" class="form-label">Colour</label>
                <input type="text" class="form-control" id="color" name="color" value="{{ old('color', $data?->color ?? '') }}" >
            </div>
            <div class="mb-3">
                <label for="kilometres" class="form-label">Kilometres</label>
                <input type="number" class="form-control" id="kilometres" name="kilometres"
                    value="{{ old('kilometres', $data?->kilometres ?? '') }}" >
            </div>

            <!-- Documents -->
            <h5 class="mt-4">Documents</h5>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="puc" name="puc" value="1"
                {{ old('puc', $data?->puc ?? false) ? 'checked' : '' }}>
                <label for="puc" class="form-check-label">PUC</label>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="rc" name="rc" value="1"
                {{ old('rc', $data?->rc ?? false) ? 'checked' : '' }}>
                <label for="rc" class="form-check-label">RC</label>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="insurance" name="insurance" value="1"
                {{ old('insurance', $data?->insurance ?? false) ? 'checked' : '' }}>
                <label for="insurance" class="form-check-label">Insurance</label>
            </div>


            <!-- Accessories -->
            <h5 class="mt-4">Accessories</h5>
            @php
                $accessories = [
                    'Stepney',
                    'Tool kit',
                    'Jack',
                    'Wheel cap',
                    'Left rear view',
                    'Right rear view',
                    'Music player',
                    'Parking sensor',
                    'Car camera',
                    'Lighter',
                    'Speaker',
                    'Car cover',
                    'Mobile holder',
                    'Floor mat',
                    'Neck rest',
                    'Cushion pillow',
                    'Vacuum cleaner',
                ];
            @endphp
            <input type="hidden" name="accessories[]" value="null">
            @foreach ($accessories as $accessory)
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input"
                        id="{{ strtolower(str_replace(' ', '_', $accessory)) }}" name="accessories[]"
                        value="{{ $accessory }}"
                        {{ in_array($accessory, old('accessories', is_array($data?->accessories) ? $data?->accessories : json_decode($data?->accessories, true) ?? [])) ? 'checked' : '' }}>
                    <label for="{{ strtolower(str_replace(' ', '_', $accessory)) }}"
                        class="form-check-label">{{ $accessory }}</label>
                </div>
            @endforeach


            <!-- Dents or Other Details -->
            <div class="mb-3">
                <label for="dent_details" class="form-label">Dent or Other Details</label>
                <textarea class="form-control" id="dent_details" name="dent_details" rows="3">{{ old('dent_details', $data?->dent_or_other_details ?? '') }}</textarea>
            </div>

            <!-- Owner's Notes -->
            <div class="mb-3">
                <label for="owner_notes" class="form-label">Owner's Notes</label>
                <textarea class="form-control" id="owner_notes" name="owner_notes" rows="3">{{ old('owner_notes', $data?->owner_note ?? '') }}</textarea>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </x-auth.form>
    </x-auth.card>
</x-layouts.auth>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#cardate", {
            dateFormat: "d-m-Y",
            minDate: new Date(),
        });
    });
</script>
