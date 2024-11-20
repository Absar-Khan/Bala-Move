<x-my-profile title="Set Bill Default Value" sub-title="Set Bill Default Value">
    <x-auth.card card-header="Set Bill Default Value" header-button="true">
        <x-auth.form form-action="{{route('start_value')}}" enctype="true">
            <div class="mb-3">
                <label for="startValue" class="form-label">Set Start Value</label>
                <input type="hidden" name="user_id" value="{{auth()->user()->id}}">
                <input
                    type="number"
                    min="1"
                    class="form-control"
                    id="startValue"
                    name="startvalue"
                    value="{{$value?->start_value}}"
                    placeholder="Enter start value"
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
