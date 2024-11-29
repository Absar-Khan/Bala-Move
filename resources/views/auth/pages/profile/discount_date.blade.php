<x-my-profile title="Set Discount Date" sub-title="Set Discount Date">
    <x-auth.card card-header="Set Discount Date" header-button="true">
        <x-auth.form form-action="{{route('discountdates.store')}}" enctype="true">
            <div class="mb-3">
                <input type="hidden" name="company_id" value="{{auth()->user()->company->id}}">
                <label for="startValue" class="form-label">Set Discount Date</label>
                <input
                    type="date"
                    min="1"
                    class="form-control"
                    name="discount_date"
                    value=""
                    placeholder="Enter Discount Date"
                />
            </div>
                <div>
                <x-auth.input-button
                    btn-class="btn btn-primary w-100 mb-3 mt-2"
                    btn-type="submit"
                    btn-value="{{ __('Save') }}"
                />
            </div>
        </x-auth.form>
    </x-auth.card>
</x-my-profile>
