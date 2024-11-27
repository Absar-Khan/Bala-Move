<x-my-profile title="Terms and Condition" sub-title="Terms and Condition">
    <x-auth.card card-header="Terms and Condition" header-button="true">
        <x-auth.form form-action="{{ route('companypolicies.update_terms') }}" enctype="true">
            @method('PUT')

             @if (auth()->check())
                <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
               <input type="hidden" name="company_id" value="{{ auth()->user()->company->id }}" />
            @endif
            <x-auth.text-editor name="content" value="{{ old('content', $data ?? '') }}" />

            <x-auth.input-button btn-class="btn btn-primary w-100 mb-3 mt-2" btn-type="submit"
                btn-value="{{ __('Save') }}" />

        </x-auth.form>

    </x-auth.card>

</x-my-profile>
