<x-my-profile title="Terms and Condition" sub-title="Terms and Condition">
    <x-auth.card card-header="Terms and Condition" header-button="true">
        <x-auth.form form-action="{{ route('companypolicies.update_terms') }}" enctype="true">
            @method('PUT')

            @if (auth()->check())
                <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
                <input type="hidden" name="company_id" value="{{ auth()->user()->company->id }}" />
            @endif

            <x-auth.input-field type="text" name="content" id="content" required="true"
                place="{{ __('Add Terms and Condition') }}" val="" extraclasses="mb-3"
                label="Terms and Condition" />

            <x-auth.input-button btn-class="btn btn-primary w-100 mb-3 mt-2" btn-type="submit"
                btn-value="{{ __('Save') }}" />
        </x-auth.form>

        <h4 class="mt-4">All Terms & Conditions</h4>
        <ul class="list-group">
            @foreach ($data->filter(function ($terms) { return $terms->terms !== null; }) as $terms)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>

                        {{ $loop->iteration }}. <strong style="color: red;"> {{ $terms?->company?->name }}:
                        </strong>
                        @if($terms?->terms_update_status==1)
                        <span>{{ $terms?->terms_update }}</span>
                        @else
                        <span>{{ $terms?->terms }}</span>
                        @endif
                    </div>

                    <div class="d-flex align-items-center">
                        @if($terms?->terms_update_status==1)
                        <a href="{{route('companypolicies.reverse_term',$terms->id)}}" class="btn btn-sm btn-outline-warning toggle-status me-2" title="reverse">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-recycle" viewBox="0 0 16 16">
                                <path d="M9.302 1.256a1.5 1.5 0 0 0-2.604 0l-1.704 2.98a.5.5 0 0 0 .869.497l1.703-2.981a.5.5 0 0 1 .868 0l2.54 4.444-1.256-.337a.5.5 0 1 0-.26.966l2.415.647a.5.5 0 0 0 .613-.353l.647-2.415a.5.5 0 1 0-.966-.259l-.333 1.242zM2.973 7.773l-1.255.337a.5.5 0 1 1-.26-.966l2.416-.647a.5.5 0 0 1 .612.353l.647 2.415a.5.5 0 0 1-.966.259l-.333-1.242-2.545 4.454a.5.5 0 0 0 .434.748H5a.5.5 0 0 1 0 1H1.723A1.5 1.5 0 0 1 .421 12.24zm10.89 1.463a.5.5 0 1 0-.868.496l1.716 3.004a.5.5 0 0 1-.434.748h-5.57l.647-.646a.5.5 0 1 0-.708-.707l-1.5 1.5a.5.5 0 0 0 0 .707l1.5 1.5a.5.5 0 1 0 .708-.707l-.647-.647h5.57a1.5 1.5 0 0 0 1.302-2.244z"/>
                              </svg>
                        </a>
                        @endif
                        <button
                        class="btn btn-sm btn-outline-warning toggle-status me-2" data-bs-toggle="modal" data-bs-target="#exampleModal__{{$terms->id}}">
                        Update
                       </button>
                        <button
                            class="btn btn-sm btn-outline-success me-2 toggle-status"
                            data-id="{{ $terms?->id }}"
                            data-status="1"
                            {{ $terms->status == 1 ? 'disabled' : '' }}>
                            Show
                        </button>

                        <button
                            class="btn btn-sm btn-outline-danger toggle-status"
                            data-id="{{ $terms?->id }}"
                            data-status="0"
                            {{ $terms->status == 0 ? 'disabled' : '' }}>
                            Hide
                        </button>
                    </div>
                </li>
                        <!-- Dynamic Modal for Each Term -->
                <div class="modal fade" id="exampleModal__{{ $terms?->id }}" tabindex="-1" aria-labelledby="modalTitle__{{ $terms?->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="modalTitle__{{ $terms?->id }}">Update Term</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{route('companypolicies.term',$terms->id)}}" method="post">
                                    @csrf
                                    <input type="hidden" value="{{ auth()->user()->id }}" name="user_id">
                                    <input type="hidden" name="company_id" value="{{ auth()->user()->company->id }}" />
                                    <div class="mb-3">
                                        <label for="message-text-{{ $terms?->id }}" class="col-form-label">Message:</label>
                                        <textarea class="form-control"  name="terms" id="message-text-{{ $terms?->id }}">{{ $terms?->terms }}</textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" >Save changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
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
                        // alert(data.error);
                    }
                })
                .catch(error => {
                    alert('Something went wrong!');
                });
            });
        });
    });
</script>
