{{-- @dd($existingId) --}}

{{-- <x-auth.select2 label="Represantative" name="represantative[]" id="represantative" :data="$loopData" multiple="true" :existingId="$existingId" /> --}}
@section('auth_styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

<div class='required field'>
    @if ($label != null)
        <label for="represantative" class="form-label fs  fw-semibold">{{ $label }}</label>
    @endif

    @php
        $existingId = $existingId ?? [];
    @endphp
    <select class="select_2 form-control @error('represantative')
    is-invalid
    @enderror" name="represantative[]"
        id="represantative" multiple>

        @if (is_null($loopData))
            <option value="" disabled>No {{ $label }}</option>
        @else
            <option value="" disabled>{{ $label }}</option>

            @foreach ($loopData as $item)
                <option value="{{ $item->id }}" {{ in_array($item->id, $existingId)  ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        @endif
    </select>

    @if ($errors->has('represantative'))
        <span for="represantative" class="text-danger">{{ $errors->first('represantative') }}</span>
    @endif
</div>

@section('auth_scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select_2').select2();
        });
    </script>
@endsection
