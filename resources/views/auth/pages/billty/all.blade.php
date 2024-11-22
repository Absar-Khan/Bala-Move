<x-layouts.auth page-title="Bilty" sub-title="Bilty">
    <x-auth.card>
        <div class="d-flex justify-content-between align-items-center">
            <h5>Bills Details</h5>
            <a href="{{ route('bilties.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Create
            </a>
        </div>
        <x-auth.datatable>
            <thead>
                <tr>
                    <th>LR Number</th>
                    <th>LR Date</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Vehicle Number</th>


                    <th>More Option</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['all'] as $key => $item)
                    <tr>
                        <td><span class="badge bg-warning text-dark">{{ $item?->lr_number }}</span></td>
                        <td><span class="badge bg-primary">{{ $item?->lr_date }}</span></td>

                        <td>{{ $item?->from_location }}</td>
                        <td>{{ $item?->to_location }}</td>
                        <td>{{ $item?->vehicle_number }}</td>

                        <td>
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#moreOptionsModal__{{ $item->id }}">
                                <i class="fa fa-plus"></i>
                                MORE OPTIONS
                            </button>
                        </td>
                    </tr>
                    {{-- ------------ More Option Modal --------------------- --}}
                    <div class="modal fade" id="moreOptionsModal__{{ $item->id }}" tabindex="-1"
                        aria-labelledby="moreOptionsLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="moreOptionsLabel">Options</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-wrap justify-content-center"
                                        style="background-color: #ffff; padding: 20px;">
                                        <a href="{{ route('bilties.edit', $item->id) }}" class="btn btn-light m-2">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a href="{{ route('bilties.destroy', $item->id) }}" class="btn btn-light m-2">
                                            <i class="fa fa-trash"></i>
                                            DELETE</a>
                                     <a href="{{ route('bilties.receipt', $item->id) }}"target="_blank"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i>
                                            View Bill</a>
                                        <a href="{{ route('bilties.viewPdf', $item->id) }}"target="_blank"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-eye"></i> View PDF
                                        </a>
                                        <a href="{{ route('bilties.downloadPdf', $item->id) }}"
                                            class="btn btn-light m-2">
                                            <i class="fa fa-download"></i> Download PDF
                                        </a>
                                        <button type="button" class="btn btn-light m-2" data-bs-toggle="modal"
                                            data-bs-target="#signatureModal__{{ $item->id }}">
                                            <i class="fa fa-signature"></i>
                                            CUSTOMER SIGN</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- signature modal --}}
                    <div class="modal fade" id="signatureModal__{{ $item->id }}" tabindex="-1"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Upload Stamp with Signature</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('bilties.uploadSignature', $item->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <label for="signature">Please Upload Signature<span>*</span></label><br><br>
                                        <input type="file" name="file" id="file" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>


        </x-auth.datatable>
    </x-auth.card>

</x-layouts.auth>
