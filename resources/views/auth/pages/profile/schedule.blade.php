<x-layouts.auth page-title="My Schedule" sub-title="My complete schedule list">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="My Schedule" header-button="">
                <x-slot:header-custom>

                    <x-auth.input-field type="date" name="date" id="datesearch" required="true" place=""
                        val="{{ request()->date == null ? now()->format('Y-m-d') : request()->date }}" label=""
                        extra-attributes="onchange=changeDate()" />

                </x-slot>

                <div class="accordion border border-1 rounded-2" id="confirm">
                    <div class="bg-light p-2 rounded-2" for="factivate" data-bs-toggle="collapse"
                        data-bs-target="#confirmAcording" aria-expanded="true" aria-controls="confirmAcording">
                        <h5 class="card-title text-center" style="margin-bottom: 0px !important; background-color: #ed1c24; color: #ffffff; padding: 10px; border-radius: 5px;"><i
                            class="align-middle me-2 fas fa-fw fa-check"></i> Confirm</h5>
                    </div>

                    <div id="confirmAcording" class="collapse p-2 show" aria-labelledby="headingOne"
                        data-bs-parent="confirm">
                        <div class="row">
                            <div class="col-md-12">
                                <x-auth.datatable datatable="false" table-id="confirmTable">
                                    <thead>
                                        <tr>
                                            <th>SR#</th>
                                            <th>Job Id</th>
                                            <th>From</th>
                                            <th>To</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bookings['confirm'] as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->job_no }}</td>
                                                <td>{{ $item->from }}</td>
                                                <td>{{ $item->to }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </x-auth.datatable>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion border border-1 rounded-2 mt-3" id="onsite">
                    <div class="bg-light p-2 rounded-2" for="factivate" data-bs-toggle="collapse"
                        data-bs-target="#onsiteAcording" aria-expanded="true" aria-controls="onsiteAcording">
                        <h5 class="card-title text-center" style="margin-bottom: 0px !important; background-color: #ed1c24; color: #ffffff; padding: 10px; border-radius: 5px;"><i
                                class="align-middle me-2 fas fa-fw fa-sitemap"></i> Onsite</h5>
                    </div>

                    <div id="onsiteAcording" class="collapse p-2 show" aria-labelledby="headingOne"
                        data-bs-parent="onsite">
                        <div class="row">
                            <div class="col-md-12">
                                <x-auth.datatable datatable="false" table-id="onsiteTable">
                                    <thead>
                                        <tr>
                                            <th>SR#</th>
                                            <th>Job Id</th>
                                            <th>Representative</th>
                                            <th>From</th>
                                            <th>To</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bookings['onsite'] as $onsite)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $onsite->job_no }}</td>
                                                <td>{{ $onsite->representative_name() }}</td>
                                                <td>{{ $onsite->from }}</td>
                                                <td>{{ $onsite->to }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </x-auth.datatable>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion border border-1 rounded-2 mt-3" id="reminder">
                    <div class="bg-light p-2 rounded-2" for="factivate" data-bs-toggle="collapse"
                        data-bs-target="#reminderAcording" aria-expanded="true" aria-controls="reminderAcording">
                        <h5 class="card-title text-center" style="margin-bottom: 0px !important; background-color: #ed1c24; color: #ffffff; padding: 10px; border-radius: 5px;"><i
                                class="align-middle me-2 fas fa-fw fa-bell"></i> Reminder</h5>
                    </div>

                    <div id="reminderAcording" class="collapse p-2 show" aria-labelledby="headingOne"
                        data-bs-parent="reminder">
                        <div class="row">
                            <div class="col-md-12">
                                <x-auth.datatable datatable="false" table-id="reminderTable">
                                    <thead>
                                        <tr>
                                            <th>SR#</th>
                                            <th>Job Id</th>
                                            <th>Representative</th>
                                            <th>Note</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bookings['alerts'] as $alert)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $alert->booking->job_no }}</td>
                                                <td>{{ $alert->booking->representative_name() }}</td>
                                                <td>{{ $alert->note }}</td>
                                                <td>{{ $alert->date }}</td>
                                                <td>{{ $alert->time }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </x-auth.datatable>
                            </div>
                        </div>
                    </div>
                </div>
            </x-auth.card>
        </div>
    </div>

    @section('auth_scripts')
        <script>
            function changeDate() {
                let date = document.getElementById('datesearch').value;
                let baseUrl = "{{ route('schedule', ['date' => '']) }}/";
                let fullUrl = `${baseUrl}${date}`;
                window.location.href = fullUrl;
            }
        </script>
    @endsection
</x-layouts.auth>
