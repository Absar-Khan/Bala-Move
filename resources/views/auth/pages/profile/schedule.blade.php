<x-layouts.auth page-title="My Schedule" sub-title="My complete schedule list">
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <x-auth.card card-header="My Schedule" header-button="">
                <div class="accordion border border-1 rounded-2" id="confirm">
                    <div class="bg-light p-2 rounded-2" for="factivate" data-bs-toggle="collapse"
                        data-bs-target="#confirmAcording" aria-expanded="true" aria-controls="confirmAcording">
                        <h5 class="card-title" style="margin-bottom: 0px !important;"><i
                                class="align-middle me-2 fas fa-fw fa-check"></i> Confirm</h5>
                    </div>

                    <div id="confirmAcording" class="collapse p-2 show" aria-labelledby="headingOne"
                        data-bs-parent="confirm">
                        <div class="row">
                            <div class="col-md-12">
                                <x-auth.datatable table-id="confirmTable">
                                    <thead>
                                        <tr>
                                            <th>SR#</th>
                                            <th>Job Id</th>
                                            <th>From</th>
                                            <th>To</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>sdjkfh</td>
                                            <td>sdf</td>
                                            <td>sdf</td>
                                        </tr>
                                    </tbody>
                                </x-auth.datatable>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion border border-1 rounded-2 mt-3" id="onsite">
                    <div class="bg-light p-2 rounded-2" for="factivate" data-bs-toggle="collapse"
                        data-bs-target="#onsiteAcording" aria-expanded="true" aria-controls="onsiteAcording">
                        <h5 class="card-title" style="margin-bottom: 0px !important;"><i
                                class="align-middle me-2 fas fa-fw fa-sitemap"></i> Onsite</h5>
                    </div>

                    <div id="onsiteAcording" class="collapse p-2 show" aria-labelledby="headingOne"
                        data-bs-parent="onsite">
                        <div class="row">
                            <div class="col-md-12">
                                <x-auth.datatable table-id="onsiteTable">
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
                                        <tr>
                                            <td>1</td>
                                            <td>sdjkfh</td>
                                            <td>sdf</td>
                                            <td>sdf</td>
                                            <td>sdf</td>
                                        </tr>
                                    </tbody>
                                </x-auth.datatable>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion border border-1 rounded-2 mt-3" id="reminder">
                    <div class="bg-light p-2 rounded-2" for="factivate" data-bs-toggle="collapse"
                        data-bs-target="#reminderAcording" aria-expanded="true" aria-controls="reminderAcording">
                        <h5 class="card-title" style="margin-bottom: 0px !important;"><i
                                class="align-middle me-2 fas fa-fw fa-bell"></i> Reminder</h5>
                    </div>

                    <div id="reminderAcording" class="collapse p-2 show" aria-labelledby="headingOne"
                        data-bs-parent="reminder">
                        <div class="row">
                            <div class="col-md-12">
                                <x-auth.datatable table-id="reminderTable">
                                    <thead>
                                        <tr>
                                            <th>SR#</th>
                                            <th>Job Id</th>
                                            <th>Action</th>
                                            <th>Note</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>sdjkfh</td>
                                            <td>sdf</td>
                                            <td>sdf</td>
                                            <td>sdf</td>
                                        </tr>
                                    </tbody>
                                </x-auth.datatable>
                            </div>
                        </div>
                    </div>
                </div>
            </x-auth.card>
        </div>
    </div>
</x-layouts.auth>
