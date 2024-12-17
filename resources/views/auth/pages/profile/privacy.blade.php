<x-my-profile title="Privacy Policy" sub-title="Privacy Policy">
    <x-auth.card card-header="Privacy Policy" header-button="true">
        <x-auth.form form-action="{{ route('companypolicies.update_privacy') }}" enctype="true">
            @method('PUT')
            @if (auth()->check())
                <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
                <input type="hidden" name="company_id" value="{{ auth()->user()->company->id }}" />
            @endif

            <x-auth.input-field type="text" name="content" id="content" required="true"
                place="{{ __('add privacy policy') }}" val="" extraclasses="mb-3"
                label="Privacy Policy" />

            <x-auth.input-button btn-class="btn btn-primary w-100 mb-3 mt-2" btn-type="submit"
                btn-value="{{ __('Save') }}" />
        </x-auth.form>

        <h4 class="mt-4">All Privacy Policy</h4>
        <ul class="list-group">
          @foreach ($data->filter(function ($terms) { return $terms->privacy !== null; }) as $terms)

                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $terms?->company?->name }}: </strong>{{ $terms?->privacy }}
                    </div>
                    <div>
                        <button class="btn btn-sm btn-success me-1 toggle-status" data-id="{{ $terms->id }}"
                            data-status="1" {{ $terms?->status == 1 ? 'disabled' : '' }}>Show</button>
                        <button class="btn btn-sm btn-danger toggle-status" data-id="{{ $terms->id }}"
                            data-status="0" {{ $terms?->status == 0 ? 'disabled' : '' }}>Hide</button>
                    </div>
                </li>
            @endforeach
        </ul>
    </x-auth.card>

</x-my-profile>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.toggle-status');
        buttons.forEach(button => {
            button.addEventListener('click', function() {
                const status = this.getAttribute('data-status');
                const id = this.getAttribute('data-id');

                const url = `{{ route('companypolicies.update_status', ['id' => '__id__', 'status' => '__status__']) }}`;
                const routeUrl = url.replace('__id__', id).replace('__status__', status);

                fetch(routeUrl, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.success);

                        if (status === '1') {
                            this.classList.remove('btn-danger');
                            this.classList.add('btn-success');
                            this.textContent = 'Show';
                            this.disabled = true;

                            this.parentElement.querySelector('.btn-danger').disabled = false;
                        } else {
                            this.classList.remove('btn-success');
                            this.classList.add('btn-danger');
                            this.textContent = 'Hide';
                            this.disabled = true;

                            this.parentElement.querySelector('.btn-success').disabled = false;
                        }
                    } else {
                        alert(data.error);
                    }
                })
                .catch(error => {
                    alert('Something went wrong!');
                });
            });
        });
    });
</script>

