<x-my-profile title="Privacy Policy" sub-title="Privacy Policy">
    <x-auth.card card-header="Privacy Policy" header-button="true">
        <x-auth.form form-action="{{ route('companypolicies.update_privacy') }}" enctype="true">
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
