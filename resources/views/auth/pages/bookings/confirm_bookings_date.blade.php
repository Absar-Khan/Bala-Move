<x-layouts.auth page-title="Confirm bookings" sub-title="All confirm bookings acourding to date">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="Confirm bookings" header-button="">
                <x-auth.datatable>
                    @if (request()->date == \Carbon\Carbon::today()->format('Y-m-d'))
                        <h1>Today's Date: <strong>{{ \Carbon\Carbon::today()->toFormattedDateString() }}</strong></h1>
                    @else
                        <h1>Date Selected:
                            <strong>{{ \Carbon\Carbon::parse(request()->date)->toFormattedDateString() }}</strong></h1>
                    @endif
                    <thead>
                        <tr>
                            <th>SR#</th>
                            <th>Job Id</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['all'] as $key => $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ route('bookings.show', $item->id) }}">{{ $item->job_no }}</a></td>
                                <td>{{ $item->from }}</td>
                                <td>{{ $item->to }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modal-{{ $item->id }}">
                                        {{ $item->status }}
                                    </button>
                                </td>
                                <td style="display: flex; justify-content: space-between; align-items: center;">
                                    <a href="{{ route('bookings.show', $item->id) }}" class="btn btn-info btn-sm"> <i
                                            class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Change Status Modal -->
                            <div class="modal fade" id="modal-{{ $item->id }}" data-bs-backdrop="static"
                                data-bs-keyboard="false" tabindex="-1"
                                aria-labelledby="modalLabel-{{ $item->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <x-auth.form form-action="{{ route('bookings.change_status') }}"
                                            formId="changeStatusForm-{{ $item->id }}">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="modalLabel-{{ $item->id }}">Change
                                                    status for {{ $item->job_no }}</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="booking_id" value="{{ $item->id }}">
                                                <x-booking-status :status="$item->status" />
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="changeStatusButton-{{ $item->id }}"
                                                    class="btn btn-primary">Change Status</button>
                                            </div>
                                        </x-auth.form>
                                    </div>
                                </div>
                            </div>
                            <!-- Confirmation Modal -->
                            <div class="modal fade" id="confirmChangeModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Confirm Shifting Date Change</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to change the Shifting date?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">No</button>
                                            <button type="button" id="confirmChangeButton"
                                                class="btn btn-primary">Yes</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Moving Date Modal -->
                            <div class="modal fade" id="changeMovingDateModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Change Shifting Date</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="date" name="moving_date" class="form-control" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save Date</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </x-auth.datatable>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
