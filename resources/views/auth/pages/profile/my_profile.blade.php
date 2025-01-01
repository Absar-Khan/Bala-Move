<x-my-profile title="My Profile" sub-title="Complete detail about my profile">
    <style>
        .add-address-btn {
    margin-bottom: 20px;
    }
    </style>
    <x-auth.card card-header="My Profile" header-button="true">
        <x-auth.form form-action="{{ route('updatemyprofile') }}" enctype="true">
            @method('PUT')

            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-12">
                            <x-auth.input-field type="text" name="username" id="username" required="true"
                                place="{{ __('login.username_placeholder') }}" val="{{ auth()->user()->username }}"
                                extraclasses="mb-3" label="{{ __('User Name') }}" />
                        </div>

                        <div class="col-md-12">
                            <x-auth.input-field type="text" name="owner_name" id="owner_name" required="true"
                                place="{{ __('login.first_name_placeholder') }}" val="{{ auth()->user()->name }}"
                                extraclasses="mb-3" label="{{ __('First Name') }}" />
                        </div>

                        <div class="col-md-12">
                            <x-auth.input-field type="email" name="email" id="email" required="true"
                                place="{{ __('login.email_placeholder') }}" val="{{ auth()->user()->email }}"
                                extraclasses="mb-3 disabled" label="{{ __('Email') }}" />
                        </div>
                        <div class="col-md-12">
                            <x-auth.input-field type="number" name="gst_number" id="gst_number" required="true"
                                place="{{ __('gst_number') }}" val="{{ auth()->user()->gst_number }}"
                                extraclasses="mb-3 disabled" label="{{ __('Gst Number') }}" />
                        </div>
                        <div class="row" id="input-number-field-container">
                            <label for=""class="form-label fs  fw-semibold mb-3 disabled">Number</label>

                            <div class="col-11">
                                <input type="number" class="form-control" min="0" name="number[]" id="number" placeholder="{{ __('number') }}" required>
                            </div>
                            <div class="col-1">
                                <button type="button" class="btn btn-success add-number-field-btn btn-sm">+</button>
                            </div>

                            @if(!empty($numbers))
                                @foreach($numbers as $number)
                                    <div class="row g-3 mt-2">
                                        <div class="col-11">
                                            <input type="number" class="form-control" name="number[]" value="{{ $number }}" required>
                                        </div>
                                        <div class="col-1">
                                            <button type="button" class="btn btn-danger remove-number-field-btn">-</button>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                        </div>

                        <div class="row" id="input-number-container">
                            <label for="" class="form-label fs  fw-semibold mb-3 disabled">Contact Number</label>
                            @php
                                $contactnumbers=json_decode($data?->mobile_number,true);
                            @endphp
                            <div class="col-11">
                                <input type="number" class="form-control" min="0" name="contact_number[]" id="contact_number" placeholder="{{ __('contact_number') }}" required>
                            </div>
                            <div class="col-1">
                                <button type="button" class="btn btn-success add-number-btn btn-sm">+</button>
                            </div>

                            @if(!empty($contactnumbers))
                                @foreach($contactnumbers as $number)
                                    <div class="row g-3 mt-2">
                                        <div class="col-11">
                                            <input type="number" class="form-control" name="contact_number[]" value="{{ $number }}" required>
                                        </div>
                                        <div class="col-1">
                                            <button type="button" class="btn btn-danger remove-number-btn">-</button>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="row" id="input-container">
                            <label for="" class="form-label fs  fw-semibold mb-3 disabled">City Name</label>
                            @php
                            $cities=json_decode($data?->city,true);
                            @endphp
                            <div class="col-11">
                                <input type="text" class="form-control" name="city[]" id="city" placeholder="{{ __('City') }}" required>
                            </div>
                            <div class="col-1">
                                <button type="button" class="btn btn-success add-city-btn btn-sm">+</button>
                            </div>

                            @if(!empty($cities))
                            @foreach($cities as $city)
                                <div class="row g-3 mt-2">
                                    <div class="col-11">
                                        <input type="text" class="form-control" name="city[]" value="{{ $city }}" required>
                                    </div>
                                    <div class="col-1">
                                        <button type="button" class="btn btn-danger remove-city-btn">-</button>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                        </div>
                        <div class="row align-items-end" id="input-address-container">
                            <label for="" class="form-label fs  fw-semibold mb-3 disabled">Address</label>
                            @php
                            $address=json_decode($data?->company?->address,true);
                            @endphp
                            <div class="col-md-11">
                                    <textarea name="address[]" id="address" class="form-control" required></textarea>
                            </div>
                            <div class="col-1 text-end">
                                <button type="button" class="btn btn-success add-address-btn btn-sm">+</button>
                            </div>

                            @if(!empty($address))
                            @foreach($address as $adress)
                                <div class="row g-3 mt-2">
                                    <div class="col-11">
                                        <textarea name="address[]" id="address" class="form-control" required>{{$adress}}</textarea>
                                    </div>
                                    <div class="col-1">
                                        <button type="button" class="btn btn-danger remove-address-btn">-</button>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                        </div>
                        <div class="col-md-12">

                            <x-auth.text-area type="text" name="about" id="about" required="true"
                                place="{{ __('login.username_placeholder') }}" val="{{ auth()->user()->about }}"
                                extraclasses="mb-3" label="{{ __('Biography') }}" />


                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <x-auth.upload-file image="{{ auth()->user()->profile() }}" />
                </div>
            </div>
            <div class="row">
                <h3 class="form-label fs  fw-semibold mb-3 disabled text-danger">UPI DETAILS</h3>
                <div class="row" id="input-upi-number-container">
                    <label for="" class="form-label fs fw-semibold mb-3 disabled">UPI Number</label>
                    @php
                    $upinumbers = json_decode($data?->upinumber, true);
                    @endphp
                    <div class="col-10">
                        <input type="number" class="form-control" min="0" name="upinumber[]" id="upinumber" placeholder="{{ __('upi number') }}">
                    </div>
                    <div class="col-1">
                        <a href="javascript:void(0)"
                            class="btn btn-outline-primary btn-sm copy-button" data-input="upinumber" style="width: 71px;margin-bottom: 8px;">
                            <i class="fas fa-clipboard"></i> Copy
                        </a>
                    </div>
                    <div class="col-1">
                        <button type="button" class="btn btn-success add-upi-number-btn btn-sm mx-4">+</button>
                    </div>

                    @if(!empty($upinumbers))
                        @foreach($upinumbers as $number)
                            <div class="row g-3 mt-2">
                                <div class="col-10">
                                    <input type="number" class="form-control" min="0" name="upinumber[]" id="upinumber" placeholder="{{ __('upi number') }}">
                                </div>
                                <div class="col-1">
                                    <a href="javascript:void(0)"
                                        class="btn btn-outline-primary btn-sm copy-button" data-input="upinumber" style="width: 71px;margin-bottom: 8px;">
                                        <i class="fas fa-clipboard"></i> Copy
                                    </a>
                                </div>
                                <div class="col-1">
                                    <button type="button" class="btn btn-danger remove-upi-number-btn mx-4">-</button>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                        <div class="row align-items-end">
                            <div class="col-11">
                                <x-auth.input-field
                                    type="number"
                                    name="phone_pay_number"
                                    id="phone_pay_number"
                                    required=""
                                    place="{{ __('phone_pay_number') }}"
                                    val="{{$data?->phone_pay_number}}"
                                    extraclasses="mb-1"
                                    label="{{ __('Phone Pay Number') }}" />
                            </div>
                            <div class="col-1">
                                <a href="javascript:void(0)"
                                class="btn btn-outline-primary btn-sm copy-button" data-input="phone_pay_number" style="width: 71px;margin-bottom: 8px;">
                                    <i class="fas fa-clipboard"></i> Copy
                                </a>
                            </div>
                        </div>

                <div class="col-md-11">
                    <x-auth.input-field type="number" name="gpay_number" id="gpay_number" required=""
                        place="{{ __('gpay_number') }}" val="{{$data?->gpay_number}}"
                        extraclasses="mb-3 disabled" label="{{ __('Gpay Number') }}" />
                </div>

                <div class="col-md-11">
                    <x-auth.input-field type="number" name="paytm_number" id="Paytm number" required=""
                        place="{{ __('Paytm number') }}" val="{{$data?->paytm_number}}"
                        extraclasses="mb-3 disabled" label="{{ __('Paytm Number') }}" />
                </div>

                {{-- <div class="row" id=input-image-container>
                    <label for="" class="form-label fs fw-semibold mb-3 disabled">Scanner Pic</label>
                    <div class="col-11">
                        <input type="file" class="form-control" name="file[]" id="file" placeholder="{{ __('Image') }}" required>
                    </div>
                    <div class="col-1">
                        <button type="button" class="btn btn-success add-image-btn btn-sm">+</button>
                    </div>
                </div> --}}

            </div>
            <div class="row">
                <h3 class="form-label fs  fw-semibold mb-3 disabled text-danger">BANK DETAILS</h3>
                <div class="col-md-11">
                    <x-auth.input-field type="text" name="bank_user_name" id="bank_user_name" required=""
                        place="{{ __('name') }}" val="{{$data?->bank_user_name}}"
                        extraclasses="mb-3 disabled" label="{{ __('Name') }}" />
                </div>

                <div class="row align-items-end">
                    <div class="col-11">
                        <x-auth.input-field
                            type="text"
                            name="bank_name"
                            id="bank_name"
                            required=""
                            place="{{ __('Bank Name') }}"
                            val="{{$data?->bank_name}}"
                            extraclasses="mb-1"
                            label="{{ __('Bank Name') }}" />
                    </div>
                    <div class="col-1">
                        <a href="javascript:void(0)"
                           class="btn btn-outline-primary btn-sm copy-button"  data-input="bank_name" style="width: 71px;margin-bottom: 8px;">
                            <i class="fas fa-clipboard"></i> Copy
                        </a>
                    </div>
                </div>

                <div class="row align-items-end">
                    <div class="col-11">
                        <x-auth.input-field
                            type="text"
                            name="branch"
                            id="branch"
                            required=""
                            place="{{ __('Branch') }}"
                            val="{{$data?->branch}}"
                            extraclasses="mb-1"
                            label="{{ __('Branch') }}" />
                    </div>
                    <div class="col-1">
                        <a href="javascript:void(0)"
                           class="btn btn-outline-primary btn-sm copy-button"  data-input="branch" style="width: 71px;margin-bottom: 8px;">
                            <i class="fas fa-clipboard"></i> Copy
                        </a>
                    </div>
                </div>
                <div class="col-md-11">
                    <x-auth.input-field type="number" name="ac_number" id="ac_number" required=""
                        place="{{ __('AC number ') }}" val="{{$data?->ac_number}}"
                        extraclasses="mb-3 disabled" label="{{ __('AC Number ') }}" />
                </div>

                <div class="row align-items-end">
                    <div class="col-11">
                        <x-auth.input-field
                            type="text"
                            name="ifsc_code"
                            id="ifsc_code"
                            required=""
                            place="{{ __('IFSC Code') }}"
                            val="{{$data?->ifsc_code}}"
                            extraclasses="mb-1"
                            label="{{ __('IFSC Code') }}" />
                    </div>
                    <div class="col-1">
                        <a href="javascript:void(0)"
                           class="btn btn-outline-primary btn-sm copy-button"  data-input="ifsc_code" style="width: 71px;margin-bottom: 8px;">
                            <i class="fas fa-clipboard"></i> Copy
                        </a>
                    </div>
                </div>
            </div>
            <x-auth.input-button btn-class="mt-2" btn-type="submit" btn-value="Update Profile" />
        </x-auth.form>
    </x-auth.card>
</x-my-profile>
<script>
     function setupCopyButton(button) {
        button.addEventListener('click', () => {
            const inputId = button.getAttribute('data-input');
            const input = button.closest('.row').querySelector(`#${inputId}`);

            if (input && input.value) {
                input.select();
                navigator.clipboard.writeText(input.value)
                    .then(() => {
                        alert(`${input.name.replace('_', ' ')} copied to clipboard!`);
                    })
                    .catch(err => {
                        console.error('Failed to copy: ', err);
                    });
            } else {
                alert('No value to copy!');
            }
        });
     }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const numberfieldContainer = document.getElementById('input-number-field-container');
        const addNumberfieldButton = document.querySelector('.add-number-field-btn');

        addNumberfieldButton.addEventListener('click', function() {
            const newRow = document.createElement('div');
            newRow.classList.add('row', 'g-3', 'mt-2');
            newRow.innerHTML = `
                <div class="col-11">
                    <input type="number" class="form-control" name="number[]" placeholder="{{ __('number') }}" required>
                </div>
                <div class="col-1">
                    <button type="button" class="btn btn-danger remove-number-field-btn">-</button>
                </div>
            `;
            numberfieldContainer.appendChild(newRow);

            newRow.querySelector('.remove-number-field-btn').addEventListener('click', function() {
                newRow.remove();
            });
        });

        document.querySelectorAll('.remove-number-field-btn').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.row').remove();
            });
        });

        // Contact Number Field
        const numberContainer = document.getElementById('input-number-container');
        const addNumberButton = document.querySelector('.add-number-btn');

        addNumberButton.addEventListener('click', function() {
            const newRow = document.createElement('div');
            newRow.classList.add('row', 'g-3', 'mt-2');
            newRow.innerHTML = `
                <div class="col-11">
                    <input type="number" class="form-control" name="contact_number[]" placeholder="{{ __('contact_number') }}" required>
                </div>
                <div class="col-1">
                    <button type="button" class="btn btn-danger remove-number-btn">-</button>
                </div>
            `;
            numberContainer.appendChild(newRow);

            newRow.querySelector('.remove-number-btn').addEventListener('click', function() {
                newRow.remove();
            });
        });
        document.querySelectorAll('.remove-number-btn').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.row').remove();
            });
        });

        // City Field
        const cityContainer = document.getElementById('input-container');
        const addCityButton = document.querySelector('.add-city-btn');

        addCityButton.addEventListener('click', function() {
            const newRow = document.createElement('div');
            newRow.classList.add('row', 'g-3', 'mt-2');
            newRow.innerHTML = `
                <div class="col-10">
                    <input type="text" class="form-control" name="city[]" placeholder="{{ __('City') }}" required>
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-danger remove-city-btn">-</button>
                </div>
            `;
            cityContainer.appendChild(newRow);

            newRow.querySelector('.remove-city-btn').addEventListener('click', function() {
                newRow.remove();
            });
        });
        document.querySelectorAll('.remove-city-btn').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.row').remove();
            });
        });

         // Address Field
        const addressContainer = document.getElementById('input-address-container');
        const addAddressButton = document.querySelector('.add-address-btn');

        addAddressButton.addEventListener('click', function() {
            const newRow = document.createElement('div');
            newRow.classList.add('row', 'g-3', 'mt-2');
            newRow.innerHTML = `
                <div class="col-md-10">
                    <textarea name="address[]" class="form-control" required></textarea>
                </div>
                <div class="col-2 text-end">
                    <button type="button" class="btn btn-danger remove-address-btn">-</button>
                </div>
            `;
            addressContainer.appendChild(newRow);

            newRow.querySelector('.remove-address-btn').addEventListener('click', function() {
                newRow.remove();
            });
        });
        document.querySelectorAll('.remove-address-btn').forEach(button => {
            button.addEventListener('click', function() {
                button.closest('.row').remove();
            });
        });

    // Add new UPI number field when the "+" button is clicked
            const upinumberContainer = document.getElementById('input-upi-number-container');
            const upiaddNumberButton = document.querySelector('.add-upi-number-btn');

            upiaddNumberButton.addEventListener('click', function() {
                const newRow = document.createElement('div');
                newRow.classList.add('row', 'g-3', 'mt-2');
                newRow.innerHTML = `
                    <div class="col-10">
                        <input type="number" class="form-control" min="0" name="upinumber[]" id="upinumber" placeholder="{{ __('upi number') }}">
                    </div>
                    <div class="col-1">
                        <a href="javascript:void(0)"
                            class="btn btn-outline-primary btn-sm copy-button" data-input="upinumber" style="width: 71px;margin-bottom: 8px;">
                            <i class="fas fa-clipboard"></i> Copy
                        </a>
                    </div>
                    <div class="col-1">
                        <button type="button" class="btn btn-danger remove-upi-number-btn mx-4">-</button>
                    </div>
                `;
                upinumberContainer.appendChild(newRow);

                const copyButton = newRow.querySelector('.copy-button');
                setupCopyButton(copyButton);

                newRow.querySelector('.remove-upi-number-btn').addEventListener('click', function() {
                    newRow.remove();
                });
            });

            document.querySelectorAll('.copy-button').forEach(setupCopyButton);

            document.querySelectorAll('.remove-upi-number-btn').forEach(button => {
                button.addEventListener('click', function() {
                    button.closest('.row').remove();
                });
            });


        // Scanner Pic
        // const imageContainer = document.getElementById('input-image-container');
        // const addimageButton = document.querySelector('.add-image-btn');

        // addimageButton.addEventListener('click', function() {
        //     const newRow = document.createElement('div');
        //     newRow.classList.add('row', 'g-3', 'mt-2');
        //     newRow.innerHTML = `
        //         <div class="col-11">
        //                 <input type="file" class="form-control" name="file[]" id="city" placeholder="{{ __('Image') }}" required>
        //             </div>
        //         <div class="col-1">
        //             <button type="button" class="btn btn-danger remove-image-btn">-</button>
        //         </div>
        //     `;
        //     imageContainer.appendChild(newRow);

        //     newRow.querySelector('.remove-image-btn').addEventListener('click', function() {
        //         newRow.remove();
        //     });
        // });
    });
</script>
