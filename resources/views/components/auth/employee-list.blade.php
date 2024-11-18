<x-auth.select2 label="Represantative" name="represantative[]" id="represantative" :data="$loopData" multiple="true" />
{{-- <div class='required field'>
    @if ($label != null)
        <label for="represantative" class="form-label fs  fw-semibold">{{ $label }}</label>
    @endif

    <select class="select_2 form-control @error('represantative')
    is-invalid
    @enderror" name="represantative"
        id="represantative">

        @if (is_null($loopData))
            <option value="" selected disabled>No {{ $label }}</option>
        @else
            <option value="" selected disabled>Select {{ $label }}</option>

            @foreach ($loopData as $item)
                <option value="{{ $item->id }}" {{ $item->id == $existingId ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        @endif
    </select>

    @if ($errors->has('represantative'))
        <span for="represantative" class="text-danger">{{ $errors->first('represantative') }}</span>
    @endif
</div> --}}
