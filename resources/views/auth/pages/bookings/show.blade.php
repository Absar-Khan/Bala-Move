@php
    use App\Helper\BookingStatus;
@endphp

<x-layouts.auth page-title="Booking Details" sub-title="This is the booking details of Mr./Miss {{ $data?->name }}">

    {{-- Header --}}
    <div class="bg-light border-bottom py-2 mt-5">
        <div class="container d-flex justify-content-center gap-3">
            <button class="btn btn-primary d-flex align-items-center gap-2"
                onclick="scrollToSection('tagging-representatives')">
                <i class="bi bi-person-plus"></i> Tagging Representatives
            </button>
            <button class="btn btn-primary d-flex align-items-center gap-2" onclick="scrollToSection('moving-date')">
                <i class="bi bi-calendar2-date"></i> Moving Date
            </button>
            @if ($data->status === BookingStatus::ONSITE->value)
                <button class="btn btn-primary d-flex align-items-center gap-2" onclick="scrollToSection('visit-date')">
                    <i class="bi bi-geo-alt"></i> Visit Date
                </button>
            @endif
            <button class="btn btn-primary d-flex align-items-center gap-2"
                onclick="scrollToSection('booking-reminder')">
                <i class="bi bi-alarm"></i> Booking Reminder
            </button>
            @if ($data->status === BookingStatus::SAVED->value || $data->status === BookingStatus::QUOTED->value)
                <button class="btn btn-primary d-flex align-items-center gap-2" onclick="scrollToSection('discount')">
                    <i class="bi bi-tags"></i> Discount
                </button>
            @endif
        </div>
    </div>

    <x-auth.card card-header="{{ $data?->company?->name }}" card-title-class="text-danger">

        <x-slot:header-custom>
            <div class="d-flex justify-content-start gap-2">
                <x-booking-status :itemdata="$data" />

                <x-share-with-customer-modal :itemdatacustomer="$data" />
                <x-share-with-team-modal :itemdatateam="$data" />
            </div>
        </x-slot>

        <div class="row">
            <div class="col-md-6">
                <div class="text-muted">Job No.</div>
                <strong class="text-black">{{ $data?->job_no }}</strong>
            </div>

            <div class="col-md-6 text-md-end">
                <div class="text-muted">Request Date</div>
                <strong class="text-black">{{ $data?->created_date }}</strong>
            </div>
        </div>
        <hr>

        <div class="row">
            <div class="col-md-6">
                <p class="mt-2"><i class="me-2 fa fa-user" aria-hidden="true"></i> {{ $data?->name }}
                </p>
                <p class="mt-2"><i class="me-2 fa fa-phone" aria-hidden="true"></i> {{ $data?->mobile_number }}
                </p>
                <p class="mt-2"><i class="me-2 fab fa-fw fa-whatsapp" aria-hidden="true"></i>
                    {{ $data?->whatsaap }}</p>
                <p class="mt-2"><i class="me-2 fa fa-envelope" aria-hidden="true"></i> {{ $data?->email }}</p>
            </div>
            <div class="col-md-6 text-end">

                <p class="mt-2">
                    <i class="me-2 fa fa-building" aria-hidden="true"></i>From
                    <strong class="text-black">{{ $data?->from }}</strong>
                </p>

                <p class="mt-2">
                    <i class="me-2 fa fa-building" aria-hidden="true"></i>To
                    <strong class="text-black">{{ $data?->to }}</strong>
                </p>
            </div>
        </div>
    </x-auth.card>
    <div id="tagging-representatives">

        <x-auth.card card-header="Tagging Representatives" card-title-class="text-danger">
            @foreach ($data?->representative as $item)
                <div class="d-flex align-items-center mb-2 representative-item">
                    <div class="text-muted ">{{ $item?->user?->name }}</div>
                    <button type="button" class="btn btn-danger btn-sm delete-representative ms-2"
                        data-url="{{ route('representatives.destroy', $item->id) }}">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endforeach



            <x-slot:header-custom>
                <form id="representativeForm">
                    <input type="hidden" name="booking_id" value="{{ $data->id }}">
                    <x-auth.employee-list label="" />
                    {{-- <x-auth.input-button btn-class="mb-3 mt-2" btn-type="button" btn-value="{{ __('Tag') }}"
                    id="submitBtn" /> --}}
                    <button class=" btn btn-primary mb-3 mt-2" type="button"
                        id="submitBtn"><i class="bi bi-person-plus"></i>{{ __('Tag') }}</button>

                </form>
            </x-slot>

        </x-auth.card>
    </div>
    <div id="moving-date">
        <div id="visit-date">
            <x-auth.card card-header="Shifting Date" card-title-class="text-danger">
                <div class="row">
                    @if ($data->status !== BookingStatus::ONSITE->value)
                        <div class="col-md-3">
                            <div class="text-muted">Service Type</div>
                            <strong
                                class="text-black">{{ is_array($data?->service_type) ? implode(', ', $data?->service_type) : $data?->service_type }}</strong>

                        </div>
                        <div class="col-md-3 text-md-end">
                            <div class="text-muted">Time</div>
                            <strong class="text-black">{{ $data?->tab2?->time }}</strong>
                        </div>
                    @endif

                    <div class="col-md-3 text-center">
                        <div class="text-muted"><i class="bi bi-calendar2-date"></i> Moving Date</div>
                        <strong class="text-black"><x-booking-status :itemdata="$data" changedate="true" /> </strong>
                    </div>

                    @if ($data->status === BookingStatus::ONSITE->value)
                        <div class="col-md-3 text-md-end">
                            <div class="text-muted" style="font-size: 20px;"> <i class="bi bi-geo-alt"></i> Visit Date</div>
                            <strong style="font-size: 20px;"><x-change-visit-date :itemdata="$data"
                                    changevisitdate="true" /></strong>
                        </div>
                    @endif
                </div>
                @if ($data->status === BookingStatus::ONSITE->value)
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="text-muted">Full Address</div>
                            <strong class="text-black">
                                {{ $data?->address ?? '-' }}
                            </strong>
                        </div>
                    </div>
                @endif
            </x-auth.card>
        </div>
    </div>
    @if ($data->status !== BookingStatus::ONSITE->value)


        <x-auth.card card-header="Inventory" card-title-class="text-danger">
            @if (
                $data?->sofa?->twoseatersofa > 0 ||
                    $data?->sofa?->threeseatersofa > 0 ||
                    $data?->sofa?->fourseatersofa > 0 ||
                    $data?->sofa?->fiveseatersofa > 0 ||
                    $data?->sofa?->sixseatersofa > 0 ||
                    $data?->sofa?->reclinersofa > 0 ||
                    $data?->sofa?->sofa_cum_bed > 0 ||
                    $data?->sofa?->l_shape_sofa > 0 ||
                    $data?->sofa?->puffy > 0 ||
                    $data?->sofa?->settee > 0 ||
                    ($data?->bed?->double_bed_dismantallable > 0 ||
                        $data?->bed?->double_bed_non_dismantallable > 0 ||
                        $data?->bed?->single_bed_dismantallable > 0 ||
                        $data?->bed?->single_bed_non_dismantallable > 0 ||
                        $data?->bed?->bunk_bed > 0 ||
                        $data?->bed?->folding_cot > 0 ||
                        $data?->bed?->diwan > 0 ||
                        $data?->bed?->hospital_bed > 0 ||
                        $data?->bed?->diwan_cum_bed > 0 ||
                        $data?->bed?->baby_bed > 0 ||
                        $data?->bed?->cradle > 0) ||
                    ($data?->materess?->single_mattress_foldable > 0 ||
                        $data?->materess?->single_mattress_non_foldable > 0 ||
                        $data?->materess?->double_mattress_foldable > 0 ||
                        $data?->materess?->double_mattress_non_foldable > 0) ||
                    ($data?->almirah?->half_size_almirah > 0 ||
                        $data?->almirah?->double_door_metal_almirah > 0 ||
                        $data?->almirah?->double_door_wooden_almirah > 0 ||
                        $data?->almirah?->double_door_plastic_almirah > 0 ||
                        $data?->almirah?->three_door_wooden_almirah > 0 ||
                        $data?->almirah?->three_door_metal_almirah > 0 ||
                        $data?->almirah?->three_door_plastic_almirah > 0 ||
                        $data?->almirah?->four_door_wooden_almirah > 0 ||
                        $data?->almirah?->four_door_metal_almirah > 0))
                <div class="container my-4">
                    <div class="container mb-4">
                        <h5 class="heading text-danger" style="font-size: 1.5em; font-weight: bold; ">Furniture</h5>
                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <!-- Sofa Section -->
                                @if (
                                    $data?->sofa?->twoseatersofa > 0 ||
                                        $data?->sofa?->threeseatersofa > 0 ||
                                        $data?->sofa?->fourseatersofa > 0 ||
                                        $data?->sofa?->fiveseatersofa > 0 ||
                                        $data?->sofa?->sixseatersofa > 0 ||
                                        $data?->sofa?->reclinersofa > 0 ||
                                        $data?->sofa?->sofa_cum_bed > 0 ||
                                        $data?->sofa?->l_shape_sofa > 0 ||
                                        $data?->sofa?->puffy > 0 ||
                                        $data?->sofa?->settee > 0)
                                    <div class="furniture-section">
                                        <h6 class="subheading font-weight-bold"
                                            style="font-size: 1.2em; color: #dc3545;">
                                            Sofa:</h6>
                                        <ul class="list-unstyled pl-4">
                                            @if ($data?->sofa?->single_seater_sofa > 0)
                                                <li><i class="fas fa-couch"></i> Single seater sofa:
                                                    {{ $data?->sofa?->single_seater_sofa }}</li>
                                            @endif
                                            @if ($data?->sofa?->twoseatersofa > 0)
                                                <li><i class="fas fa-couch"></i> 2 Seater:
                                                    {{ $data?->sofa?->twoseatersofa }}</li>
                                            @endif
                                            @if ($data?->sofa?->threeseatersofa > 0)
                                                <li><i class="fas fa-couch"></i> 3 Seater:
                                                    {{ $data?->sofa?->threeseatersofa }}</li>
                                            @endif
                                            @if ($data?->sofa?->fourseatersofa > 0)
                                                <li><i class="fas fa-couch"></i> 4 Seater:
                                                    {{ $data?->sofa?->fourseatersofa }}</li>
                                            @endif
                                            @if ($data?->sofa?->fiveseatersofa > 0)
                                                <li><i class="fas fa-couch"></i> 5 Seater:
                                                    {{ $data?->sofa?->fiveseatersofa }}</li>
                                            @endif
                                            @if ($data?->sofa?->sixseatersofa > 0)
                                                <li><i class="fas fa-couch"></i> 6 Seater:
                                                    {{ $data?->sofa?->sixseatersofa }}</li>
                                            @endif
                                            @if ($data?->sofa?->reclinersofa > 0)
                                                <li><i class="fas fa-couch"></i> Recliner:
                                                    {{ $data?->sofa?->reclinersofa }}</li>
                                            @endif
                                            @if ($data?->sofa?->sofa_cum_bed > 0)
                                                <li><i class="fas fa-couch"></i> Sofa cum bed:
                                                    {{ $data?->sofa?->sofa_cum_bed }}</li>
                                            @endif
                                            @if ($data?->sofa?->l_shape_sofa > 0)
                                                <li><i class="fas fa-couch"></i> L shape sofa:
                                                    {{ $data?->sofa?->l_shape_sofa }}</li>
                                            @endif
                                            @if ($data?->sofa?->puffy > 0)
                                                <li><i class="fas fa-couch"></i> Puffy: {{ $data?->sofa?->puffy }}
                                                </li>
                                            @endif
                                            @if ($data?->sofa?->settee > 0)
                                                <li><i class="fas fa-couch"></i> Settee/Setty:
                                                    {{ $data?->sofa?->settee }}
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <!-- Bed Section -->
                            <div class="col-md-6">
                                @if (
                                    $data?->bed?->double_bed_dismantallable > 0 ||
                                        $data?->bed?->double_bed_non_dismantallable > 0 ||
                                        $data?->bed?->single_bed_dismantallable > 0 ||
                                        $data?->bed?->single_bed_non_dismantallable > 0 ||
                                        $data?->bed?->bunk_bed > 0 ||
                                        $data?->bed?->folding_cot > 0 ||
                                        $data?->bed?->diwan > 0 ||
                                        $data?->bed?->hospital_bed > 0 ||
                                        $data?->bed?->diwan_cum_bed > 0 ||
                                        $data?->bed?->baby_bed > 0 ||
                                        $data?->bed?->cradle > 0)
                                    <div class="furniture-section">
                                        <h6 class="subheading font-weight-bold"
                                            style="font-size: 1.2em; color: #dc3545;">
                                            Bed:</h6>
                                        <ul class="list-unstyled pl-4">
                                            @if ($data?->bed?->double_bed_dismantallable > 0)
                                                <li><i class="fas fa-bed"></i> Double bed (Dismantallable):
                                                    {{ $data?->bed?->double_bed_dismantallable }}</li>
                                            @endif
                                            @if ($data?->bed?->double_bed_non_dismantallable > 0)
                                                <li><i class="fas fa-bed"></i> Double bed (Non -Dismantallable):
                                                    {{ $data?->bed?->double_bed_non_dismantallable }}</li>
                                            @endif
                                            @if ($data?->bed?->single_bed_dismantallable > 0)
                                                <li><i class="fas fa-bed"></i> Single bed (Dismantallable):
                                                    {{ $data?->bed?->single_bed_dismantallable }}</li>
                                            @endif
                                            @if ($data?->bed?->single_bed_non_dismantallable > 0)
                                                <li><i class="fas fa-bed"></i> Single bed (Non -Dismantallable):
                                                    {{ $data?->bed?->single_bed_non_dismantallable }}</li>
                                            @endif
                                            @if ($data?->bed?->bunk_bed > 0)
                                                <li><i class="fas fa-bed"></i> Bunk bed:
                                                    {{ $data?->bed?->bunk_bed }}
                                                </li>
                                            @endif
                                            @if ($data?->bed?->folding_cot > 0)
                                                <li><i class="fas fa-bed"></i> Folding cot:
                                                    {{ $data?->bed?->folding_cot }}
                                                </li>
                                            @endif
                                            @if ($data?->bed?->diwan > 0)
                                                <li><i class="fas fa-bed"></i> Diwan: {{ $data?->bed?->diwan }}
                                                </li>
                                            @endif
                                            @if ($data?->bed?->hospital_bed > 0)
                                                <li><i class="fas fa-bed"></i> Hospital bed:
                                                    {{ $data?->bed?->hospital_bed }}</li>
                                            @endif
                                            @if ($data?->bed?->diwan_cum_bed > 0)
                                                <li><i class="fas fa-bed"></i> Diwan cum bed:
                                                    {{ $data?->bed?->diwan_cum_bed }}</li>
                                            @endif
                                            @if ($data?->bed?->baby_bed > 0)
                                                <li><i class="fas fa-bed"></i> Baby Bed:
                                                    {{ $data?->bed?->baby_bed }}
                                                </li>
                                            @endif
                                            @if ($data?->bed?->cradle > 0)
                                                <li><i class="fas fa-bed"></i> Cradle: {{ $data?->bed?->cradle }}
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                            </div>


                            <!-- Chairs Section -->
                            <div class="col-md-6">
                                @if (
                                    $data?->chair?->plastic_chair > 0 ||
                                        $data?->chair?->dinning_table_chair > 0 ||
                                        $data?->chair?->office_chair > 0 ||
                                        $data?->chair?->computer_chair > 0 ||
                                        $data?->chair?->rocking_chair > 0 ||
                                        $data?->chair?->bean_bag > 0 ||
                                        $data?->chair?->puffy > 0 ||
                                        $data?->chair?->folding_chair > 0 ||
                                        $data?->chair?->bench > 0 ||
                                        $data?->chair?->wooden_chair > 0 ||
                                        $data?->chair?->cane_chair > 0)
                                    <div class="furniture-section">
                                        <h6 class="subheading font-weight-bold"
                                            style="font-size: 1.2em; color: #dc3545;">
                                            chairs:</h6>
                                        <ul class="list-unstyled pl-4">
                                            @if ($data?->chair?->plastic_chair > 0)
                                                <li><i class="fas fa-chair"></i> Plastic chair:
                                                    {{ $data?->chair?->plastic_chair }}</li>
                                            @endif
                                            @if ($data?->chair?->dinning_table_chair > 0)
                                                <li><i class="fas fa-chair"></i> Dinning table chair:
                                                    {{ $data?->chair?->dinning_table_chair }}</li>
                                            @endif
                                            @if ($data?->chair?->office_chair > 0)
                                                <li><i class="fas fa-chair"></i> Office chair:
                                                    {{ $data?->chair?->office_chair }}</li>
                                            @endif
                                            @if ($data?->chair?->computer_chair > 0)
                                                <li><i class="fas fa-chair"></i> Computer chair:
                                                    {{ $data?->chair?->computer_chair }}</li>
                                            @endif
                                            @if ($data?->chair?->rocking_chair > 0)
                                                <li><i class="fas fa-chair"></i> Rocking chair:
                                                    {{ $data?->chair?->rocking_chair }}</li>
                                            @endif
                                            @if ($data?->chair?->bean_bag > 0)
                                                <li><i class="fas fa-chair"></i> Bean bag:
                                                    {{ $data?->chair?->bean_bag }}</li>
                                            @endif
                                            @if ($data?->chair?->puffy > 0)
                                                <li><i class="fas fa-chair"></i> Puffy:
                                                    {{ $data?->chair?->puffy }}</li>
                                            @endif
                                            @if ($data?->chair?->folding_chair > 0)
                                                <li><i class="fas fa-chair"></i> Folding chair:
                                                    {{ $data?->chair?->folding_chair }}</li>
                                            @endif
                                            @if ($data?->chair?->bench > 0)
                                                <li><i class="fas fa-chair"></i> Bench:
                                                    {{ $data?->chair?->bench }}</li>
                                            @endif
                                            @if ($data?->chair?->wooden_chair > 0)
                                                <li><i class="fas fa-chair"></i> wooden chair:

                                                    {{ $data?->chair?->wooden_chair }}</li>
                                            @endif
                                            @if ($data?->chair?->cane_chair > 0)
                                                <li><i class="fas fa-chair"></i> Cane chair

                                                    {{ $data?->chair?->cane_chair }}</li>
                                            @endif

                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <!-- Almirah/Wardrobe Section -->
                            <div class="col-md-6">
                                @if (
                                    $data?->almirah?->half_size_almirah > 0 ||
                                        $data?->almirah?->double_door_metal_almirah > 0 ||
                                        $data?->almirah?->double_door_wooden_almirah > 0 ||
                                        $data?->almirah?->double_door_plastic_almirah > 0 ||
                                        $data?->almirah?->three_door_wooden_almirah > 0 ||
                                        $data?->almirah?->three_door_metal_almirah > 0 ||
                                        $data?->almirah?->three_door_plastic_almirah > 0 ||
                                        $data?->almirah?->four_door_wooden_almirah > 0 ||
                                        $data?->almirah?->four_door_metal_almirah > 0)
                                    <div class="furniture-section">
                                        <h6 class="subheading font-weight-bold"
                                            style="font-size: 1.2em; color: #dc3545;">
                                            Almirah/Wardrobe:</h6>
                                        <ul class="list-unstyled pl-4">
                                            @if ($data?->almirah?->half_size_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> Half size almirah:
                                                    {{ $data?->almirah?->half_size_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->double_door_metal_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> Double door almirah (metal):
                                                    {{ $data?->almirah?->double_door_metal_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->double_door_wooden_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> Double door almirah (wooden):
                                                    {{ $data?->almirah?->double_door_wooden_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->double_door_plastic_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> Double door almirah (plastic):
                                                    {{ $data?->almirah?->double_door_plastic_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->sliding_door_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> Sliding door almirah:
                                                    {{ $data?->almirah?->sliding_door_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->triple_door_wooden_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> Three door almirah (wooden):
                                                    {{ $data?->almirah?->triple_door_wooden_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->triple_door_metal_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> Three door almirah (metal):
                                                    {{ $data?->almirah?->triple_door_metal_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->four_door_metal_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> four door metal almirah:
                                                    {{ $data?->almirah?->four_door_metal_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->four_door_wooden_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> Four door almirah (wooden):
                                                    {{ $data?->almirah?->four_door_wooden_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->five_door_metal_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> five door metal almirah
                                                    (metal):
                                                    {{ $data?->almirah?->five_door_metal_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->five_door_wooden_almirah > 0)
                                                <li><i class="fas fa-warehouse"></i> five door wooden almirah
                                                    (metal):
                                                    {{ $data?->almirah?->five_door_wooden_almirah }}</li>
                                            @endif
                                            @if ($data?->almirah?->small_chest_of_drawer > 0)
                                                <li><i class="fas fa-warehouse"></i> Small chest of drawer:

                                                    {{ $data?->almirah?->small_chest_of_drawer }}</li>
                                            @endif
                                            @if ($data?->almirah?->medium_chest_of_drawer > 0)
                                                <li><i class="fas fa-warehouse"></i> Medium chest of drawer:
                                                    {{ $data?->almirah?->medium_chest_of_drawer }}</li>
                                            @endif
                                            @if ($data?->almirah?->cloth_wardrobe > 0)
                                                <li><i class="fas fa-warehouse"></i> Cloth wardrobe:
                                                    {{ $data?->almirah?->cloth_wardrobe }}</li>
                                            @endif
                                            @if ($data?->almirah?->sliding_door_wardrobe > 0)
                                                <li><i class="fas fa-warehouse"></i> Sliding door wardrobe:
                                                    {{ $data?->almirah?->sliding_door_wardrobe }}</li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <!-- tables Section -->
                            <div class="col-md-6">
                                @if (
                                    $data?->table?->office_table > 0 ||
                                        $data?->table?->study_table > 0 ||
                                        $data?->table?->office_table > 0 ||
                                        $data?->table?->computer_table > 0 ||
                                        $data?->table?->center_table > 0 ||
                                        $data?->table?->teapoy_table > 0 ||
                                        $data?->table?->dinning_table > 0 ||
                                        $data?->table?->bed_side_table > 0 ||
                                        $data?->table?->side_table > 0 ||
                                        $data?->table?->corner_table > 0 ||
                                        $data?->table?->folding_table_small > 0 ||
                                        $data?->table?->folding_table_big > 0 ||
                                        $data?->table?->console_table > 0 ||
                                        $data?->table?->plastic_table > 0)
                                    <div class="furniture-section">
                                        <h6 class="subheading font-weight-bold"
                                            style="font-size: 1.2em; color: #dc3545;">
                                            Tables:</h6>
                                        <ul class="list-unstyled pl-4">
                                            @if ($data?->table?->office_table > 0)
                                                <li><i class="fas fa-table"></i> Office table:
                                                    {{ $data?->table?->office_table }}</li>
                                            @endif
                                            @if ($data?->table?->study_table > 0)
                                                <li><i class="fas fa-table"></i> Study table:
                                                    {{ $data?->table?->study_table }}</li>
                                            @endif
                                            @if ($data?->table?->computer_table > 0)
                                                <li><i class="fas fa-table"></i> Computer table:
                                                    {{ $data?->table?->computer_table }}</li>
                                            @endif
                                            @if ($data?->table?->center_table > 0)
                                                <li><i class="fas fa-table"></i> Center table:
                                                    {{ $data?->table?->center_table }}</li>
                                            @endif
                                            @if ($data?->table?->teapoy_table > 0)
                                                <li><i class="fas fa-table"></i> Teapoy table:
                                                    {{ $data?->table?->teapoy_table }}</li>
                                            @endif
                                            @if ($data?->table?->dinning_table > 0)
                                                <li><i class="fas fa-table"></i> Dinning table:
                                                    {{ $data?->table?->dinning_table }}</li>
                                            @endif
                                            @if ($data?->table?->bed_side_table > 0)
                                                <li><i class="fas fa-table"></i> Bed side table:
                                                    {{ $data?->table?->bed_side_table }}</li>
                                            @endif
                                            @if ($data?->table?->side_table > 0)
                                                <li><i class="fas fa-table"></i> Side table:
                                                    {{ $data?->table?->side_table }}</li>
                                            @endif
                                            @if ($data?->table?->corner_table > 0)
                                                <li><i class="fas fa-table"></i> Corner table:
                                                    {{ $data?->table?->corner_table }}</li>
                                            @endif
                                            @if ($data?->table?->folding_table_small > 0)
                                                <li><i class="fas fa-table"></i> Folding table small:

                                                    {{ $data?->table?->folding_table_small }}</li>
                                            @endif
                                            @if ($data?->table?->folding_table_big > 0)
                                                <li><i class="fas fa-table"></i> Folding table big :

                                                    {{ $data?->table?->folding_table_big }}</li>
                                            @endif
                                            @if ($data?->table?->console_table > 0)
                                                <li><i class="fas fa-table"></i> Console table :

                                                    {{ $data?->table?->console_table }}</li>
                                            @endif
                                            @if ($data?->table?->plastic_table > 0)
                                                <li><i class="fas fa-table"></i> Plastic table :

                                                    {{ $data?->table?->plastic_table }}</li>
                                            @endif

                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <!-- Others Section -->
                            <div class="col-md-6">
                                @if (
                                    $data?->others?->wall_unit > 0 ||
                                        $data?->others?->tv_unit > 0 ||
                                        $data?->others?->small_bookshelf > 0 ||
                                        $data?->others?->big_bookshelf > 0 ||
                                        $data?->others?->crockery_unit > 0 ||
                                        $data?->others?->glass_showcase > 0 ||
                                        $data?->others?->showcase > 0 ||
                                        $data?->others?->marble_mandir_big > 0 ||
                                        $data?->others?->marble_mandir_medium > 0 ||
                                        $data?->others?->wooden_mandir > 0 ||
                                        $data?->others?->dressing_table > 0 ||
                                        $data?->others?->shoe_rack > 0 ||
                                        $data?->others?->bar_unit > 0 ||
                                        $data?->others?->mirror > 0 ||
                                        $data?->others?->corner_stand > 0 ||
                                        $data?->others?->bar_trolley > 0 ||
                                        $data?->others?->file_rack > 0)
                                    <div class="furniture-section">
                                        <h6 class="subheading font-weight-bold"
                                            style="font-size: 1.2em; color: #dc3545;">
                                            others/Wardrobe:</h6>
                                        <ul class="list-unstyled pl-4">
                                            @if ($data?->others?->wall_unit > 0)
                                                <li><i class="fas fa-cogs"></i> Wall unit:
                                                    {{ $data?->others?->wall_unit }}</li>
                                            @endif
                                            @if ($data?->others?->tv_unit > 0)
                                                <li><i class="fas fa-tv"></i> TV unit:
                                                    {{ $data?->others?->tv_unit }}</li>
                                            @endif
                                            @if ($data?->others?->small_bookshelf > 0)
                                                <li><i class="fas fa-book"></i> Small bookshelf:
                                                    {{ $data?->others?->small_bookshelf }}</li>
                                            @endif
                                            @if ($data?->others?->big_bookshelf > 0)
                                                <li><i class="fas fa-book-open"></i> Big bookshelf:
                                                    {{ $data?->others?->big_bookshelf }}</li>
                                            @endif
                                            @if ($data?->others?->crockery_unit > 0)
                                                <li><i class="fas fa-utensils"></i> Crockery unit:
                                                    {{ $data?->others?->crockery_unit }}</li>
                                            @endif
                                            @if ($data?->others?->glass_showcase > 0)
                                                <li><i class="fas fa-glass"></i> Glass showcase:
                                                    {{ $data?->others?->glass_showcase }}</li>
                                            @endif
                                            @if ($data?->others?->showcase > 0)
                                                <li><i class="fas fa-cocktail"></i> Showcase:
                                                    {{ $data?->others?->showcase }}</li>
                                            @endif
                                            @if ($data?->others?->marble_mandir_big > 0)
                                                <li><i class="fas fa-warehouse"></i> Marble mandir big:
                                                    {{ $data?->others?->marble_mandir_big }}</li>
                                            @endif
                                            @if ($data?->others?->marble_mandir_medium > 0)
                                                <li><i class="fas fa-warehouse"></i> Marble mandir medium:
                                                    {{ $data?->others?->marble_mandir_medium }}</li>
                                            @endif
                                            @if ($data?->others?->wooden_mandir > 0)
                                                <li><i class="fas fa-warehouse"></i> Wooden mandir:
                                                    {{ $data?->others?->wooden_mandir }}</li>
                                            @endif
                                            @if ($data?->others?->dressing_table > 0)
                                                <li><i class="fas fa-cocktail"></i> Dressing table:
                                                    {{ $data?->others?->dressing_table }}</li>
                                            @endif
                                            @if ($data?->others?->shoe_rack > 0)
                                                <li><i class="fas fa-shoe-prints"></i> Shoe rack:
                                                    {{ $data?->others?->shoe_rack }}</li>
                                            @endif
                                            @if ($data?->others?->bar_unit > 0)
                                                <li><i class="fas fa-cocktail"></i> Bar unit:
                                                    {{ $data?->others?->bar_unit }}</li>
                                            @endif
                                            @if ($data?->others?->mirror > 0)
                                                <li><i class="fas fa-circle"></i> Mirror:
                                                    {{ $data?->others?->mirror }}</li>
                                            @endif
                                            @if ($data?->others?->corner_stand > 0)
                                                <li><i class="fas fa-cogs"></i> Corner stand:
                                                    {{ $data?->others?->corner_stand }}</li>
                                            @endif
                                            @if ($data?->others?->bar_trolley > 0)
                                                <li><i class="fas fa-cocktail"></i> Bar trolley:
                                                    {{ $data?->others?->bar_trolley }}</li>
                                            @endif
                                            @if ($data?->others?->file_rack > 0)
                                                <li><i class="fas fa-file-alt"></i> File rack:
                                                    {{ $data?->others?->file_rack }}</li>
                                            @endif

                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <!-- Mattress Section -->
                            <div class="col-md-6">
                                @if (
                                    $data?->materess?->single_mattress_foldable > 0 ||
                                        $data?->materess?->single_mattress_non_foldable > 0 ||
                                        $data?->materess?->double_mattress_foldable > 0 ||
                                        $data?->materess?->double_mattress_non_foldable > 0)
                                    <div class="furniture-section">
                                        <h6 class="subheading font-weight-bold"
                                            style="font-size: 1.2em; color: #dc3545;">
                                            Mattress:</h6>
                                        <ul class="list-unstyled pl-4">
                                            @if ($data?->materess?->single_mattress_foldable > 0)
                                                <li><i class="fas fa-bed"></i> Single mattress foldable:
                                                    {{ $data?->materess?->single_mattress_foldable }}</li>
                                            @endif
                                            @if ($data?->materess?->single_mattress_non_foldable > 0)
                                                <li><i class="fas fa-bed"></i> Single mattress non-foldable:
                                                    {{ $data?->materess?->single_mattress_non_foldable }}</li>
                                            @endif
                                            @if ($data?->materess?->double_mattress_foldable > 0)
                                                <li><i class="fas fa-bed"></i> Double mattress foldable:
                                                    {{ $data?->materess?->double_mattress_foldable }}</li>
                                            @endif
                                            @if ($data?->materess?->double_mattress_non_foldable > 0)
                                                <li><i class="fas fa-bed"></i> Double mattress non-foldable:
                                                    {{ $data?->materess?->double_mattress_non_foldable }}</li>
                                            @endif
                                        </ul>
                                    </div>

                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            @endif
            {{-- section tv --}}
            @if (
                $data?->tv?->up_to_28 > 0 ||
                    $data?->tv?->from_29_to_43 > 0 ||
                    $data?->tv?->from_49_to_55 > 0 ||
                    $data?->tv?->above_55 > 0 ||
                    $data?->tv?->home_theater > 0 ||
                    $data?->fridge?->mini_fridge > 0 ||
                    $data?->fridge?->upto_80_ltrs > 0 ||
                    $data?->fridge?->medium_300_ltrs > 0 ||
                    $data?->fridge?->upto_400_ltrs > 0 ||
                    $data?->fridge?->above_450 > 0 ||
                    $data?->ac?->ac_split > 0 ||
                    $data?->ac?->ac_window > 0 ||
                    $data?->ac?->ac_tower > 0 ||
                    $data?->ac?->cooler > 0 ||
                    $data?->ac?->ceiling_fan > 0 ||
                    $data?->ac?->table_fan > 0 ||
                    $data?->computer?->computer > 0 ||
                    $data?->computer?->printer > 0 ||
                    $data?->computer?->scanner > 0 ||
                    $data?->homeutility?->swing_machine > 0 ||
                    $data?->homeutility?->vacuum_cleaner > 0 ||
                    $data?->homeutility?->lamp > 0 ||
                    $data?->homeutility?->iron_board > 0 ||
                    $data?->homeutility?->dish_antenna > 0 ||
                    $data?->homeutility?->decorative_items > 0 ||
                    $data?->homeutility?->mirror_big > 0 ||
                    $data?->homeutility?->ladder > 0)
                <div class="container mb-4">
                    <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">Appliances
                    </h5>
                    <hr>
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <!-- TV Section -->
                            @if (
                                $data?->tv?->up_to_28 > 0 ||
                                    $data?->tv?->from_29_to_43 > 0 ||
                                    $data?->tv?->from_49_to_55 > 0 ||
                                    $data?->tv?->above_55 > 0 ||
                                    $data?->tv?->home_theater > 0)
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        TV:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->tv?->up_to_28 > 0)
                                            <li><i class="fas fa-tv"></i> Upto 28": {{ $data?->tv?->up_to_28 }}
                                            </li>
                                        @endif
                                        @if ($data?->tv?->from_29_to_43 > 0)
                                            <li><i class="fas fa-tv"></i> 29" to 43":
                                                {{ $data?->tv?->from_29_to_43 }}</li>
                                        @endif
                                        @if ($data?->tv?->from_49_to_55 > 0)
                                            <li><i class="fas fa-tv"></i> 49" to 55":
                                                {{ $data?->tv?->from_49_to_55 }}</li>
                                        @endif
                                        @if ($data?->tv?->above_55 > 0)
                                            <li><i class="fas fa-tv"></i> Above 55": {{ $data?->tv?->above_55 }}
                                            </li>
                                        @endif
                                        @if ($data?->tv?->home_theater > 0)
                                            <li><i class="fas fa-tv"></i> Home Theater:
                                                {{ $data?->tv?->home_theater }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                        </div>
                        <!-- Fridge Section -->
                        <div class="col-md-6">
                            @if (
                                $data?->fridge?->mini_fridge > 0 ||
                                    $data?->fridge?->upto_80_ltrs > 0 ||
                                    $data?->fridge?->medium_300_ltrs > 0 ||
                                    $data?->fridge?->upto_400_ltrs > 0 ||
                                    $data?->fridge?->above_450 > 0)
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Fridge:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->fridge?->mini_fridge > 0)
                                            <li><i class="fa-solid fa-refrigerator"></i> Mini Fridge:
                                                {{ $data?->fridge?->mini_fridge }}</li>
                                        @endif
                                        @if ($data?->fridge?->upto_80_ltrs > 0)
                                            <li><i class="fa-solid fa-refrigerator"></i> Small - Upto 80 Ltrs:
                                                {{ $data?->fridge?->upto_80_ltrs }}</li>
                                        @endif
                                        @if ($data?->fridge?->medium_300_ltrs > 0)
                                            <li><i class="fa-solid fa-refrigerator"></i> Medium - Upto 300 Ltrs:
                                                {{ $data?->fridge?->medium_300_ltrs }}</li>
                                        @endif
                                        @if ($data?->fridge?->upto_400_ltrs > 0)
                                            <li><i class="fa-solid fa-refrigerator"></i> Large - Up to 400 Ltrs:
                                                {{ $data?->fridge?->upto_400_ltrs }}</li>
                                        @endif
                                        @if ($data?->fridge?->above_450 > 0)
                                            <li><i class="fa-solid fa-refrigerator"></i> Large - Above 450 Ltrs:
                                                {{ $data?->fridge?->above_450 }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <!-- AC/Cooler/Fan Section -->
                        <div class="col-md-6">
                            @if (
                                $data?->ac?->ac_split > 0 ||
                                    $data?->ac?->ac_window > 0 ||
                                    $data?->ac?->ac_tower > 0 ||
                                    $data?->ac?->cooler > 0 ||
                                    $data?->ac?->ceiling_fan > 0 ||
                                    $data?->ac?->table_fan > 0)
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        AC/Cooler/Fan:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->ac?->ac_split > 0)
                                            <li><i class="fas fa-snowflake"></i> AC (Split):
                                                {{ $data?->ac?->ac_split }}</li>
                                        @endif
                                        @if ($data?->ac?->ac_window > 0)
                                            <li><i class="fas fa-snowflake"></i> AC (Window):
                                                {{ $data?->ac?->ac_window }}</li>
                                        @endif
                                        @if ($data?->ac?->ac_tower > 0)
                                            <li><i class="fas fa-snowflake"></i> AC Tower:
                                                {{ $data?->ac?->ac_tower }}</li>
                                        @endif
                                        @if ($data?->ac?->cooler > 0)
                                            <li><i class="fas fa-snowflake"></i> Cooler:
                                                {{ $data?->ac?->cooler }}
                                            </li>
                                        @endif
                                        @if ($data?->ac?->ceiling_fan > 0)
                                            <li><i class="fas fa-fan"></i> Ceiling Fan:
                                                {{ $data?->ac?->ceiling_fan }}</li>
                                        @endif
                                        @if ($data?->ac?->table_fan > 0)
                                            <li><i class="fas fa-fan"></i> Table Fan:
                                                {{ $data?->ac?->table_fan }}
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- computer Section -->
                        <div class="col-md-6">
                            @if ($data?->computer?->computer > 0 || $data?->computer?->printer > 0 || $data?->computer?->scanner > 0)
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Computer/Printer:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->computer?->computer > 0)
                                            <li><i class="fa-solid fa-desktop"></i> Computer:
                                                {{ $data?->computer?->computer }}</li>
                                        @endif
                                        @if ($data?->computer?->printer > 0)
                                            <li><i class="fa-solid fa-print"></i> Printer:
                                                {{ $data?->computer?->printer }}</li>
                                        @endif
                                        @if ($data?->computer?->scanner > 0)
                                            <li><i class="fa-solid fa-scanner"></i> Scanner:
                                                {{ $data?->computer?->scanner }}</li>
                                        @endif

                                    </ul>
                                </div>
                            @endif
                        </div>


                        <!-- Right Column -->
                        <div class="col-md-6">
                            <!-- Home Utility Section -->
                            @if (
                                $data?->homeutility?->swing_machine > 0 ||
                                    $data?->homeutility?->vacuum_cleaner > 0 ||
                                    $data?->homeutility?->lamp > 0 ||
                                    $data?->homeutility?->iron_board > 0 ||
                                    $data?->homeutility?->dish_antenna > 0 ||
                                    $data?->homeutility?->decorative_items > 0 ||
                                    $data?->homeutility?->mirror_big > 0 ||
                                    $data?->homeutility?->ladder > 0)
                                <div class="appliance-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Home Utility:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->homeutility?->swing_machine > 0)
                                            <li><i class="fas fa-cogs"></i> Swing Machine:
                                                {{ $data?->homeutility?->swing_machine }}</li>
                                        @endif
                                        @if ($data?->homeutility?->vacuum_cleaner > 0)
                                            <li><i class="fas fa-cogs"></i> Vacuum Cleaner:
                                                {{ $data?->homeutility?->vacuum_cleaner }}</li>
                                        @endif
                                        @if ($data?->homeutility?->lamp > 0)
                                            <li><i class="fas fa-cogs"></i> Lamp:
                                                {{ $data?->homeutility?->lamp }}
                                            </li>
                                        @endif
                                        @if ($data?->homeutility?->iron_board > 0)
                                            <li><i class="fas fa-cogs"></i> Iron Board:
                                                {{ $data?->homeutility?->iron_board }}</li>
                                        @endif
                                        @if ($data?->homeutility?->dish_antenna > 0)
                                            <li><i class="fas fa-cogs"></i> Dish Antenna:
                                                {{ $data?->homeutility?->dish_antenna }}</li>
                                        @endif
                                        @if ($data?->homeutility?->decorative_items > 0)
                                            <li><i class="fas fa-cogs"></i> Decorative Items:
                                                {{ $data?->homeutility?->decorative_items }}</li>
                                        @endif
                                        @if ($data?->homeutility?->mirror_big > 0)
                                            <li><i class="fas fa-cogs"></i> Mirror Big:
                                                {{ $data?->homeutility?->mirror_big }}</li>
                                        @endif
                                        @if ($data?->homeutility?->ladder > 0)
                                            <li><i class="fas fa-cogs"></i> Ladder:
                                                {{ $data?->homeutility?->ladder }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            @endif

            @if (
                $data?->bathroomutility?->washing_machine > 0 ||
                    $data?->bathroomutility?->bucket > 0 ||
                    $data?->bathroomutility?->tub > 0 ||
                    $data?->bathroomutility?->geyser > 0 ||
                    $data?->bathroomutility?->bathtub > 0 ||
                    $data?->bathroomutility?->water_drum > 0 ||
                    $data?->kithchenutility?->kitchen_trolley > 0 ||
                    $data?->kithchenutility?->kitchen_wall_unit > 0 ||
                    $data?->kithchenutility?->gas_stove > 0 ||
                    $data?->kithchenutility?->kitchen_rack > 0 ||
                    $data?->kithchenutility?->cooking_range > 0 ||
                    $data?->kithchenutility?->gas_cylinder > 0 ||
                    $data?->kithchenutility?->microwave_otg > 0 ||
                    $data?->kithchenutility?->water_purifier > 0 ||
                    $data?->kithchenutility?->dishwasher > 0 ||
                    $data?->kithchenutility?->exhaust_fan > 0 ||
                    $data?->kithchenutility?->chimney > 0)
                <div class="container mb-4">
                    <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">
                        Kitchen/Bathroom
                    </h5>
                    <hr>
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <!-- Bathroom Utility Section -->
                            @if (
                                $data?->bathroomutility?->washing_machine > 0 ||
                                    $data?->bathroomutility?->bucket > 0 ||
                                    $data?->bathroomutility?->tub > 0 ||
                                    $data?->bathroomutility?->geyser > 0 ||
                                    $data?->bathroomutility?->bathtub > 0 ||
                                    $data?->bathroomutility?->water_drum > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Bathroom Utility:
                                    </h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->bathroomutility?->washing_machine > 0)
                                            <li><i class="fas fa-bath"></i> Washing Machine:
                                                {{ $data?->bathroomutility?->washing_machine }}</li>
                                        @endif
                                        @if ($data?->bathroomutility?->bucket > 0)
                                            <li><i class="fas fa-bath"></i> Bucket:
                                                {{ $data?->bathroomutility?->bucket }}</li>
                                        @endif
                                        @if ($data?->bathroomutility?->tub > 0)
                                            <li><i class="fas fa-bath"></i> Tub:
                                                {{ $data?->bathroomutility?->tub }}</li>
                                        @endif
                                        @if ($data?->bathroomutility?->geyser > 0)
                                            <li><i class="fas fa-bath"></i> Geyser:
                                                {{ $data?->bathroomutility?->geyser }}</li>
                                        @endif
                                        @if ($data?->bathroomutility?->bathtub > 0)
                                            <li><i class="fas fa-bath"></i> Bath Tub:
                                                {{ $data?->bathroomutility?->bathtub }}</li>
                                        @endif
                                        @if ($data?->bathroomutility?->water_drum > 0)
                                            <li><i class="fas fa-bath"></i> Water Drum:
                                                {{ $data?->bathroomutility?->water_drum }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                            <!-- Kitchen Utility Section -->
                            @if (
                                $data?->kithchenutility?->kitchen_trolley > 0 ||
                                    $data?->kithchenutility?->kitchen_wall_unit > 0 ||
                                    $data?->kithchenutility?->gas_stove > 0 ||
                                    $data?->kithchenutility?->kitchen_rack > 0 ||
                                    $data?->kithchenutility?->cooking_range > 0 ||
                                    $data?->kithchenutility?->gas_cylinder > 0 ||
                                    $data?->kithchenutility?->microwave_otg > 0 ||
                                    $data?->kithchenutility?->water_purifier > 0 ||
                                    $data?->kithchenutility?->dishwasher > 0 ||
                                    $data?->kithchenutility?->exhaust_fan > 0 ||
                                    $data?->kithchenutility?->chimney > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Kitchen Utility:
                                    </h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->kithchenutility?->kitchen_trolley > 0)
                                            <li><i class="fas fa-cogs"></i> Kitchen Trolley:
                                                {{ $data?->kithchenutility?->kitchen_trolley }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->kitchen_wall_unit > 0)
                                            <li><i class="fas fa-cogs"></i> Kitchen Wall Unit:
                                                {{ $data?->kithchenutility?->kitchen_wall_unit }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->gas_stove > 0)
                                            <li><i class="fas fa-cogs"></i> Gas Stove:
                                                {{ $data?->kithchenutility?->gas_stove }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->kitchen_rack > 0)
                                            <li><i class="fas fa-cogs"></i> Kitchen Rack:
                                                {{ $data?->kithchenutility?->kitchen_rack }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->cooking_range > 0)
                                            <li><i class="fas fa-cogs"></i> Cooking Range:
                                                {{ $data?->kithchenutility?->cooking_range }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->gas_cylinder > 0)
                                            <li><i class="fas fa-cogs"></i> Gas Cylinder:
                                                {{ $data?->kithchenutility?->gas_cylinder }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->microwave_otg > 0)
                                            <li><i class="fas fa-cogs"></i> Microwave/OTG:
                                                {{ $data?->kithchenutility?->microwave_otg }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->water_purifier > 0)
                                            <li><i class="fas fa-cogs"></i> Water Purifier:
                                                {{ $data?->kithchenutility?->water_purifier }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->dishwasher > 0)
                                            <li><i class="fas fa-cogs"></i> Dish Washer:
                                                {{ $data?->kithchenutility?->dishwasher }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->exhaust_fan > 0)
                                            <li><i class="fas fa-cogs"></i> Exhaust Fan:
                                                {{ $data?->kithchenutility?->exhaust_fan }}</li>
                                        @endif
                                        @if ($data?->kithchenutility?->chimney > 0)
                                            <li><i class="fas fa-cogs"></i> Chimney:
                                                {{ $data?->kithchenutility?->chimney }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if (
                $data?->cartoon?->self_packed_boxes > 0 ||
                    $data?->cartoon?->company_carton_boxes > 0 ||
                    ($data?->gunny_bag?->self_packed_bags > 0 ||
                        $data?->gunny_bag?->company_gunny_bags > 0 ||
                        $data?->gunny_bag?->self_packed_jumbo_plastic_bags > 0) ||
                    ($data?->suitcase?->small_suitcase_bags > 0 ||
                        $data?->suitcase?->medium_suitcase_bags > 0 ||
                        $data?->suitcase?->large_suitcase_bags > 0) ||
                    ($data?->trunk?->iron_wooden_trunk_small > 0 ||
                        $data?->trunk?->iron_wooden_trunk_medium > 0 ||
                        $data?->trunk?->iron_wooden_trunk_big > 0))
                <div class="container mb-4">
                    <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">Boxes/Bags
                    </h5>
                    <hr>
                    <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                            <!-- Carton Section -->
                            @if ($data?->cartoon?->self_packed_boxes > 0 || $data?->cartoon?->company_carton_boxes > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Carton:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->cartoon?->self_packed_boxes > 0)
                                            <li><i class="fas fa-box"></i> Self Packed Boxes:
                                                {{ $data?->cartoon?->self_packed_boxes }}</li>
                                        @endif
                                        @if ($data?->cartoon?->company_carton_boxes > 0)
                                            <li><i class="fas fa-box"></i> Company Carton Boxes:
                                                {{ $data?->cartoon?->company_carton_boxes }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <!-- Gunny Bags Section -->
                        <div class="col-md-6">
                            @if (
                                $data?->gunnybag?->self_packed_bags > 0 ||
                                    $data?->gunnybag?->company_gunny_bags > 0 ||
                                    $data?->gunnybag?->self_packed_jumbo_plastic_bags > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Gunny Bags:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->gunnybag?->self_packed_bags > 0)
                                            <li><i class="fas fa-bags-shopping"></i> Self Packed Bags:
                                                {{ $data?->gunnybag?->self_packed_bags }}</li>
                                        @endif
                                        @if ($data?->gunnybag?->company_gunny_bags > 0)
                                            <li><i class="fas fa-bags-shopping"></i> Company Gunny Bags:
                                                {{ $data?->gunnybag?->company_gunny_bags }}</li>
                                        @endif
                                        @if ($data?->gunnybag?->self_packed_jumbo_plastic_bags > 0)
                                            <li><i class="fas fa-bags-shopping"></i> Self Packed Jumbo Plastic
                                                Bags: {{ $data?->gunnybag?->self_packed_jumbo_plastic_bags }}
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Bags Section -->
                        <div class="col-md-6">
                            @if (
                                $data?->suitcase?->small_suitcase_bags > 0 ||
                                    $data?->suitcase?->medium_suitcase_bags > 0 ||
                                    $data?->suitcase?->large_suitcase_bags > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Suitcase/Bags:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->suitcase?->small_suitcase_bags > 0)
                                            <li><i class="fas fa-bags-shopping"></i> Small suitcase/Bags:
                                                {{ $data?->suitcase?->small_suitcase_bags }}</li>
                                        @endif
                                        @if ($data?->suitcase?->medium_suitcase_bags > 0)
                                            <li><i class="fas fa-bags-shopping"></i> Medium suitcase/Bags:
                                                {{ $data?->suitcase?->medium_suitcase_bags }}</li>
                                        @endif
                                        @if ($data?->suitcase?->large_suitcase_bags > 0)
                                            <li><i class="fas fa-bags-shopping"></i> Large suitcase/Bags
                                                {{ $data?->suitcase?->large_suitcase_bags }}
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Trunk Section -->
                        <div class="col-md-6">
                            @if (
                                $data?->trunk?->iron_wooden_trunk_small > 0 ||
                                    $data?->trunk?->iron_wooden_trunk_medium > 0 ||
                                    $data?->trunk?->iron_wooden_trunk_big > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Trunks:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->trunk?->iron_wooden_trunk_small > 0)
                                            <li><i class="fas fa-box"></i> Iron/wooden trunk (small):
                                                {{ $data?->trunk?->iron_wooden_trunk_small }}</li>
                                        @endif
                                        @if ($data?->trunk?->iron_wooden_trunk_medium > 0)
                                            <li><i class="fas fa-box"></i> Iron/wooden trunk (medium):
                                                {{ $data?->trunk?->iron_wooden_trunk_medium }}</li>
                                        @endif
                                        @if ($data?->trunk?->iron_wooden_trunk_big > 0)
                                            <li><i class="fas fa-box"></i> Iron/wooden trunk (big):
                                                {{ $data?->trunk?->iron_wooden_trunk_big }}</li>
                                        @endif

                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if (
                $data?->vehicle?->cycle > 0 ||
                    $data?->vehicle?->scooty > 0 ||
                    $data?->vehicle?->bike > 0 ||
                    $data?->vehicle?->car > 0 ||
                    ($data?->music_intrument?->piano > 0 ||
                        $data?->music_intrument?->guitar > 0 ||
                        $data?->music_intrument?->veena > 0 ||
                        $data?->music_intrument?->tabla > 0 ||
                        $data?->music_intrument?->drums > 0) ||
                    ($data?->gym_equipment?->exercise_cycle > 0 ||
                        $data?->gym_equipment?->treadmill > 0 ||
                        $data?->gym_equipment?->weights_dumbbells > 0) ||
                    ($data?->plant?->small_plants > 0 || $data?->plant?->medium_plants > 0 || $data?->plant?->big_plants > 0) ||
                    $data?->invertor?->invertor > 0)
                <div class="container mb-4">
                    <h5 class="heading" style="color: #dc3545; font-size: 1.5em; font-weight: bold;">Other/Vehicle
                    </h5>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            @if (
                                $data?->vehicle?->cycle > 0 ||
                                    $data?->vehicle?->scooty > 0 ||
                                    $data?->vehicle?->bike > 0 ||
                                    $data?->vehicle?->car > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Vehicle:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->vehicle?->cycle > 0)
                                            <li><i class="fas fa-bicycle"></i> Cycle:
                                                {{ $data?->vehicle?->cycle }}</li>
                                        @endif
                                        @if ($data?->vehicle?->scooty > 0)
                                            <li><i class="fas fa-motorcycle"></i> Scooty:
                                                {{ $data?->vehicle?->scooty }}</li>
                                        @endif
                                        @if ($data?->vehicle?->bike > 0)
                                            <li><i class="fas fa-motorcycle"></i> Bike:
                                                {{ $data?->vehicle?->bike }}</li>
                                        @endif
                                        @if ($data?->vehicle?->car > 0)
                                            <li><i class="fas fa-car"></i> Car: {{ $data?->vehicle?->car }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Gym Equipment Section -->
                        <div class="col-md-6">
                            @if (
                                $data?->gym_equipment?->exercise_cycle > 0 ||
                                    $data?->gym_equipment?->treadmill > 0 ||
                                    $data?->gym_equipment?->weights_dumbbells > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Gym Equipment:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->gym_equipment?->exercise_cycle > 0)
                                            <li><i class="fas fa-bicycle"></i> Exercise Cycle:
                                                {{ $data?->gym_equipment?->exercise_cycle }}</li>
                                        @endif
                                        @if ($data?->gym_equipment?->treadmill > 0)
                                            <li><i class="fas fa-running"></i> Treadmill:
                                                {{ $data?->gym_equipment?->treadmill }}</li>
                                        @endif
                                        @if ($data?->gym_equipment?->weights_dumbbells > 0)
                                            <li><i class="fas fa-dumbbell"></i> Weights/Dumbbells:
                                                {{ $data?->gym_equipment?->weights_dumbbells }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Instrument Section -->
                        <div class="col-md-6">

                            @if (
                                $data?->musical_instrument?->piano > 0 ||
                                    $data?->musical_instrument?->guitar > 0 ||
                                    $data?->musical_instrument?->veena > 0 ||
                                    $data?->musical_instrument?->tabla > 0 ||
                                    $data?->musical_instrument?->drums > 0)
                                <div class="instrument-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Instruments:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->musical_instrument?->piano > 0)
                                            <li><i class="fas fa-music"></i> Piano:
                                                {{ $data?->musical_instrument?->piano }}</li>
                                        @endif
                                        @if ($data?->musical_instrument?->guitar > 0)
                                            <li><i class="fas fa-guitar"></i> Guitar:
                                                {{ $data?->musical_instrument?->guitar }}</li>
                                        @endif
                                        @if ($data?->musical_instrument?->veena > 0)
                                            <li><i class="fas fa-violin"></i> Veena:
                                                {{ $data?->musical_instrument?->veena }}</li>
                                        @endif
                                        @if ($data?->musical_instrument?->tabla > 0)
                                            <li><i class="fas fa-drum"></i> Tabla:
                                                {{ $data?->musical_instrument?->tabla }}</li>
                                        @endif
                                        @if ($data?->musical_instrument?->drums > 0)
                                            <li><i class="fas fa-drum"></i> Drums:
                                                {{ $data?->musical_instrument?->drums }}</li>
                                        @endif

                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Plants Section -->
                        <div class="col-md-6">
                            @if ($data?->plant?->small_plants > 0 || $data?->plant?->medium_plants > 0 || $data?->plant?->big_plants > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Plants:</h6>
                                    <ul class="list-unstyled pl-4">
                                        @if ($data?->plant?->small_plants > 0)
                                            <li><i class="fas fa-leaf"></i> Small Plants:
                                                {{ $data?->plant?->small_plants }}</li>
                                        @endif
                                        @if ($data?->plant?->medium_plants > 0)
                                            <li><i class="fas fa-leaf"></i> Medium Plants:
                                                {{ $data?->plant?->medium_plants }}</li>
                                        @endif
                                        @if ($data?->plant?->big_plants > 0)
                                            <li><i class="fas fa-leaf"></i> Big Plants:
                                                {{ $data?->plant?->big_plants }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <!-- Invertor/Battery Section -->
                        <div class="col-md-6">
                            @if ($data?->invertor?->invertor > 0)
                                <div class="utility-section">
                                    <h6 class="subheading font-weight-bold" style="font-size: 1.2em; color: #dc3545;">
                                        Invertor/Battery:</h6>
                                    <ul class="list-unstyled pl-4">
                                        <li><i class="fas fa-plug"></i> Invertor/Battery:
                                            {{ $data?->invertor?->invertor }}</li>
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </x-auth.card>
        <x-auth.card card-header="">
            <div class="row">
                @if ($data->tab4 !== null)
                    @if (is_array($data?->tab4?->full_address_from))
                        @foreach ($data?->tab4?->full_address_from as $index => $fullAddressFrom)
                            <div class="col-5">
                                @if ($loop->first)
                                    <h5 class="heading text-danger">From</h5>
                                @elseif ($loop->iteration == 2)
                                    <h5 class="heading text-danger">Add Stop</h5>
                                @endif

                                <div><strong class="text-black">Full Address: </strong>{{ $fullAddressFrom }}</div>
                                <div><strong class="text-black">Size:
                                    </strong>{{ $data?->tab4?->size[$index] ?? '---' }}</div>
                                <div><strong class="text-black">Floor:
                                    </strong>{{ $data?->tab4?->floor_from[$index] ?? '---' }}</div>
                                <div><strong class="text-black">Lift:
                                    </strong>{{ $data?->tab4?->lift_from[$index] ?? '---' }}</div>
                                <div class="mb-2"><strong class="text-black">Distance:
                                    </strong>{{ $data?->tab4?->distance_from[$index] ?? '---' }}</div>


                            </div>
                            @if ($loop->iteration == 2 && ($data?->tab4?->note[$index] ?? false))
                                <div class="col-12">
                                    <div class="mb-2"><strong class="text-danger">Note:
                                        </strong>{{ $data?->tab4?->note ?? '---' }}</div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                @endif
            </div>
        </x-auth.card>

        <x-auth.card card-header="">
            @if ($data->tab5 !== null)
                @if (is_array($data?->tab5?->full_address_to))
                    <div class="row">
                        @foreach ($data?->tab5?->full_address_to ?? [] as $index => $fullAddressTo)
                            <div class="col-5">
                                @if ($loop->first)
                                    <h5 class="heading text-danger">To</h5>
                                @elseif ($loop->iteration == 2)
                                    <h5 class="heading text-danger">Add Stop</h5>
                                @endif

                                <div><strong class="text-black">Full Address: </strong>{{ $fullAddressTo }}</div>
                                <div><strong class="text-black">Size:
                                    </strong>{{ $data?->tab5?->size_to[$index] ?? '---' }}</div>
                                <div><strong class="text-black">Floor:
                                    </strong>{{ $data?->tab5?->floor_to[$index] ?? '---' }}</div>
                                <div><strong class="text-black">Lift:
                                    </strong>{{ $data?->tab5?->lift_to[$index] ?? '---' }}</div>
                                <div class="mb-2"><strong class="text-black">Distance:
                                    </strong>{{ $data?->tab5?->distance_to[$index] ?? '---' }}</div>

                            </div>
                            @if ($loop->iteration == 2 && ($data?->tab5?->note[$index] ?? false))
                                <div class="col-12">
                                    <div class="mb-2"><strong class="text-danger">Note:
                                        </strong>{{ $data?->tab5?->note ?? '---' }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            @endif
        </x-auth.card>

        <x-auth.card card-header="Additional Details" card-title-class="text-danger">
            <div class="row">
                <div class="col-md-3">
                    <div class="text-muted">Special Items</div>
                    <strong class="text-black">
                        {{ $data?->tab6?->special_items === 'yes' ? 'Yes' : 'No' }}
                    </strong>
                </div>
                @if ($data?->tab6?->special_items === 'yes')
                    <div class="col-md-8">
                        <div class="text-muted">Special Item Details</div>
                        <strong class="text-black">{{ $data?->tab6?->special_item_details ?? '---' }}</strong>
                    </div>
                @endif
            </div>
        </x-auth.card>

        <x-auth.card card-header="Additional Services" card-title-class="text-danger">
            <div class="row">
                @if (!empty($data?->tab7['services']))
                    @foreach ($data?->tab7['services'] as $index => $service)
                        <div class="row mb-2">
                            <div class="col-md-3">
                                <div class="text-muted">Service Type</div>
                                <strong class="text-black">
                                    {{ ucfirst(str_replace('_', ' ', $service)) }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="text-muted">Amount</div>
                                <strong class="text-black">
                                    {{ $data?->tab7['amounts'][$index] ?? '---' }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted">Quantity</div>
                                <strong class="text-black">
                                    {{ $data?->tab7['quantities'][$index] ?? '---' }}
                                </strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <div class="text-muted">Notes</div>
                                <strong class="text-black">
                                    {{ $data?->tab7['notes'][$index] ?? '---' }}
                                </strong>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-muted">No additional services selected.</div>
                @endif
            </div>
        </x-auth.card>

        <x-auth.card card-header="Notes" card-title-class="text-danger">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <div class="bg-light p-2 rounded">
                        <div class="text-muted">Note for Customer</div>
                        <strong class="text-black">{{ $data?->tab8?->note_for_customer }}</strong>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="bg-light p-2 rounded">
                        <div class="text-muted">Note for Company</div>
                        <strong class="text-black">{{ $data?->tab8?->note_for_company }}</strong>
                    </div>
                </div>
            </div>
        </x-auth.card>

        <x-auth.card card-header="Insurance Details" card-title-class="text-danger">
            <div class="row">
                <div class="col-md-3">
                    <div class="text-muted">Amount</div>
                    <strong class="text-black">{{ $data?->tab9?->amount }}</strong>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Premium</div>
                    <strong class="text-black">{{ $data?->tab9?->premium }}</strong>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Type</div>
                    <strong class="text-black">{{ $data?->tab9?->type }}</strong>
                </div>
            </div>
        </x-auth.card>

        <x-auth.card card-header="Quotation" card-title-class="text-danger">
            <div class="mb-3">
                @if (!empty($data?->tab10?->particulars))
                    <div id="quote_form"
                        style="display: {{ $data?->tab10?->save_or_quote === 'quote' ? 'block' : 'none' }};">
                        <div class="row">
                            <div id="quote-wrapper">

                                <div class="row mb-2">
                                    <div class="col-md-3">
                                        <div class="text-muted">SR#</div>

                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-muted">{{ __('Particular') }}</div>

                                    </div>
                                    <div class="col-md-3 text-center">
                                        <div class="text-muted">{{ __('Amount') }}</div>

                                    </div>
                                    <div class="col-md-3 text-center">
                                        <div class="text-muted">{{ __('Unit') }}</div>

                                    </div>
                                </div>
                                @foreach ($data?->tab10?->particulars as $index => $particular)
                                    <div class="row mb-2">
                                        <div class="col-md-3">
                                            <strong class="text-black">{{ $index + 1 }}</strong>
                                        </div>
                                        <div class="col-md-3">
                                            <strong class="text-black">{{ $particular }}</strong>
                                        </div>
                                        <div class="col-md-3 text-center">

                                            <strong
                                                class="text-black">{{ $data?->tab10?->units[$index] ?? '-' }}</strong>
                                        </div>
                                        <div class="col-md-3 text-center">

                                            <strong
                                                class="text-black">{{ $data?->tab10?->amounts[$index] ?? '-' }}</strong>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>

                    </div>
                @else
                    <div class="text-muted">No particulars available.</div>
                @endif
            </div>
        </x-auth.card>
    @endif
    <div id="booking-reminder">
        <x-auth.card card-header="Booking Reminder" card-title-class="text-danger">
            <x-slot:header-custom>
                <a href="{{ route('reminder.create', $data->id) }}" class="btn btn-primary text-white"
                    rel="noopener noreferrer">
                   <i class="bi bi-alarm"></i> New Reminder</a>
            </x-slot>

            <x-auth.datatable>
                <thead>
                    <tr>
                        <th>SR#</th>
                        <th>Note</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Action</th>
                        <th>Created By</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data?->reminder as $alert)
                        <tr>
                            <td>{{ $loop?->iteration }}</td>
                            <td>{{ $alert?->note }}</td>
                            <td>{{ $alert?->date }}</td>
                            <td>{{ $alert?->time }}</td>
                            <td>{{ $alert?->status }}</td>
                            <td>{{ $alert?->created }}</td>
                            <td> <a href="{{ route('reminder.edit', $alert?->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fa fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-auth.datatable>
        </x-auth.card>
    </div>
    @if ($data->status === BookingStatus::CONFIRM->value)
        <x-auth.card card-header="Crew and Vehicle Information" card-title-class="text-danger">
            <x-slot:header-custom>
                <div class="d-flex align-items-center">
                    <x-add-vehicle referid="{{ $data?->id }}" type="Booking" :bookingdata="$data" class="me-3" />
                    <x-add-dispatch-note referid="{{ $data?->id }}" class="me-3" />
                    <x-add-crew referid="{{ $data?->id }}" type="Booking" :bookingdata="$data" />
                </div>
            </x-slot>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="bg-light p-2 rounded">
                        <div class="text-muted">Vehicle</div>
                        <strong class="text-black">{{ $data?->vehicle_number }}</strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-light p-2 rounded">
                        <div class="text-muted">Crew Name</div>
                        <strong class="text-black">{{ $data?->crew_name }}</strong>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="bg-light p-2 rounded">
                        <div class="text-muted">Dispatch Note</div>
                        <strong class="text-black">{{ $data?->dispatch_note }}</strong>
                    </div>
                </div>
            </div>
        </x-auth.card>
    @endif
    @if (
        $data->status === BookingStatus::COMPLETED->value ||
            $data->status === BookingStatus::QUOTED->value ||
            $data->status === BookingStatus::CONFIRM->value)
        <x-auth.card card-header="Money Receipt Details" card-title-class="text-danger">
            <x-auth.datatable>
                <thead>
                    <tr>
                        <th>Bill Number</th>
                        <th>Date</th>
                        <th>Bill Type</th>
                        <th>Amount</th>
                        <th>Representative</th>
                        <th>More Option</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($data?->moneyReceipt as $item)
                    <tr>
                    <td>{{$item?->receipt_number ? $item?->receipt_number : '--'}}</td>
                    <td>{{$item?->created_at->format('Y-m-d') ? $item?->created_at->format('Y-m-d') : '--'}}</td>
                    <td>{{$item?->payment_type ? $item?->payment_type : '--'}}</td>
                    <td>{{$item?->booking?->tab10->units[9] ? $item?->booking?->tab10->units[9] : '--'}}</td>
                    @foreach ($item?->booking?->representative as $rep)
                    <td>{{$rep?->user?->name ? $rep?->user?->name : '--'}}</td>
                    @endforeach
                    <td>
                        <x-share-job-number-detail :itemdatacustomer="$item" type="moneyreceipt"/>
                    </td>
                    </tr>
                    @endforeach
                </tbody>
            </x-auth.datatable>
        </x-auth.card>

        <x-auth.card card-header="Bill Details" card-title-class="text-danger">
            <x-auth.datatable>
                <thead>
                    <tr>
                        <th>Bill Number</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Representative</th>
                        <th>More Option</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($data->billinvoice as $item)
                    @if($item?->type=='bill')
                    <tr>
                    <td>{{$item?->number ? $item?->number : '--'}}</td>
                    <td>{{$item?->created_at->format('Y-m-d') ? $item?->created_at->format('Y-m-d') : '--'}}</td>
                    <td>{{$item?->booking?->tab10->units[9] ? $item?->booking?->tab10->units[9] : '--'}}</td>
                    @foreach ($item?->booking?->representative as $item)
                    <td>{{$item?->user?->name ? $item?->user?->name : '--'}}</td>
                    @endforeach
                    <td><a href="#" class="btn btn-primary">Share</a></td>
                </tr>
                @endif
                    @endforeach
                </tbody>
            </x-auth.datatable>
        </x-auth.card>

        <x-auth.card card-header="Invoice Details" card-title-class="text-danger">
            <x-auth.datatable>
                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Representative</th>
                        <th>More Option</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($data->billinvoice as $item)
                    @if($item?->type=='invoice')
                    <tr>
                    <td>{{$item?->number ? $item?->number : '--'}}</td>
                    <td>{{$item?->created_at->format('Y-m-d') ? $item?->created_at->format('Y-m-d') : '--'}}</td>
                    <td>{{$item?->booking?->tab10->units[9] ? $item?->booking?->tab10->units[9] : '--'}}</td>
                    @foreach ($item?->booking?->representative as $item)
                    <td>{{$item?->user?->name ? $item?->user?->name : '--'}}</td>
                    @endforeach
                    <td><a href="#" class="btn btn-primary">Share</a></td>
                </tr>
                @endif
                    @endforeach
                </tbody>
            </x-auth.datatable>
        </x-auth.card>

        <x-auth.card card-header="Bilty Details" card-title-class="text-danger">
            <x-auth.datatable>
                <thead>
                    <tr>
                        <th>Bilty Number</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Representative</th>
                        <th>More Option</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($data?->bilty as $item)
                    <tr>
                    <td>{{$item?->lr_number ? $item?->lr_number : '--'}}</td>
                    <td>{{$item?->created_at->format('Y-m-d') ? $item?->created_at->format('Y-m-d') : '--'}}</td>
                    <td>{{$item?->booking?->tab10->units[9] ? $item?->booking?->tab10->units[9] : '--'}}</td>
                    @foreach ($item?->booking?->representative as $item)
                    <td>{{$item?->user?->name ? $item?->user?->name : '--'}}</td>
                    @endforeach
                    <td><a href="#" class="btn btn-primary">Share</a></td>
                </tr>
                    @endforeach
                </tbody>
            </x-auth.datatable>
        </x-auth.card>

        <x-auth.card card-header="Car Conditation Details" card-title-class="text-danger">
            <x-auth.datatable>
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Date</th>
                        <th>Car</th>
                        <th>Amount</th>
                        <th>Representative</th>
                        <th>More Option</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($data?->carcondition as $item)
                    <tr>
                    <td>{{$item?->number ? $item?->number : '--'}}</td>
                    <td>{{$item?->created_at->format('Y-m-d') ? $item?->created_at->format('Y-m-d') : '--'}}</td>
                    <td>{{$item?->vehicle_type ? $item?->vehicle_type : '--'}}</td>
                    <td>{{$item?->booking?->tab10->units[9] ? $item?->booking?->tab10->units[9] : '--'}}</td>
                    @foreach ($item?->booking?->representative as $item)
                    <td>{{$item?->user?->name ? $item?->user?->name : '--'}}</td>
                    @endforeach
                    <td><a href="#" class="btn btn-primary">Share</a></td>
                </tr>
                    @endforeach
                </tbody>
            </x-auth.datatable>
        </x-auth.card>

        {{-- <x-auth.card> --}}
            {{-- Bill Details --}}
            {{-- @if ($data?->billinvoice && $data?->billinvoice->count())
                <div class="payment-section">
                    <h3 class="section-title text-black">Bill Payment Details</h3>
                    <div class="payment-details">
                        @foreach ($data->billinvoice as $bill)
                            @if ($bill->type == 'bill')
                                <div class="row mb-4">
                                    <div class="col-md-3">
                                        <p><strong class="text-black">Bill Number:</strong>
                                            {{ $bill?->number ?? '-' }}</p>
                                        <p><strong class="text-black">Date:</strong> {{ $bill?->date ?? '-' }}</p>
                                    </div>

                                    <div class="col-md-3">
                                        <p><strong class="text-black">Freight Visibility:</strong>
                                            {{ $bill?->freight_visibility ?? '-' }}
                                        </p>
                                        <p><strong class="text-black">Freight Value:</strong>
                                            {{ $bill?->freight_value ?? '-' }}</p>
                                        <p><strong class="text-black">Packing Visibility:</strong>
                                            {{ $bill?->packing_visibility ?? '-' }}
                                        </p>
                                        <p><strong class="text-black">Packing Value:</strong>
                                            {{ $bill?->packing_value ?? '-' }}</p>
                                        <p><strong class="text-black">Loading Visibility:</strong>
                                            {{ $bill?->loading_visibility ?? '-' }}
                                        </p>
                                        <p><strong class="text-black">Loading Value:</strong>
                                            {{ $bill?->loading_value ?? '-' }}</p>
                                    </div>

                                    <div class="col-md-3">
                                        <p><strong class="text-black">Unpacking Visibility:</strong>
                                            {{ $bill?->unpacking_visibility ?? '-' }}</p>
                                        <p><strong class="text-black">Unpacking Value:</strong>
                                            {{ $bill?->unpacking_value ?? '-' }}</p>
                                        <p><strong class="text-black">Insurance Visibility:</strong>
                                            {{ $bill?->insurance_visibility ?? '-' }}</p>
                                        <p><strong class="text-black">Insurance Value:</strong>
                                            {{ $bill?->insurance_value ?? '-' }}</p>
                                    </div>
                                </div>
                                <hr>
                            @elseif($bill->type == 'invoice')
                                <h3 class="section-title text-black">Invoice Payment Details</h3>
                                <div class="row mb-4">
                                    <div class="col-md-3">
                                        <p><strong class="text-black">Bill Number:</strong>
                                            {{ $bill?->number ?? '-' }}</p>
                                        <p><strong class="text-black">Date:</strong> {{ $bill?->date ?? '-' }}</p>
                                    </div>

                                    <div class="col-md-3">
                                        <p><strong class="text-black">Freight Visibility:</strong>
                                            {{ $bill?->freight_visibility ?? '-' }}
                                        </p>
                                        <p><strong class="text-black">Freight Value:</strong>
                                            {{ $bill?->freight_value ?? '-' }}</p>
                                        <p><strong class="text-black">Packing Visibility:</strong>
                                            {{ $bill?->packing_visibility ?? '-' }}
                                        </p>
                                        <p><strong class="text-black">Packing Value:</strong>
                                            {{ $bill?->packing_value ?? '-' }}</p>
                                        <p><strong class="text-black">Loading Visibility:</strong>
                                            {{ $bill?->loading_visibility ?? '-' }}
                                        </p>
                                        <p><strong class="text-black">Loading Value:</strong>
                                            {{ $bill?->loading_value ?? '-' }}</p>
                                    </div>

                                    <div class="col-md-3">
                                        <p><strong class="text-black">Unpacking Visibility:</strong>
                                            {{ $bill?->unpacking_visibility ?? '-' }}</p>
                                        <p><strong class="text-black">Unpacking Value:</strong>
                                            {{ $bill?->unpacking_value ?? '-' }}</p>
                                        <p><strong class="text-black">Insurance Visibility:</strong>
                                            {{ $bill?->insurance_visibility ?? '-' }}</p>
                                        <p><strong class="text-black">Insurance Value:</strong>
                                            {{ $bill?->insurance_value ?? '-' }}</p>
                                    </div>

                                    <div class="col-md-3">
                                        <p><strong class="text-black">GST Visibility:</strong>
                                            {{ $bill?->gst_visibility ?? '-' }}</p>
                                        <p><strong class="text-black">GST Percentage:</strong>
                                            {{ $bill?->gst_percentage ?? '-' }}</p>
                                        <p><strong class="text-black">Payment Type:</strong>
                                            {{ $bill?->payment_type ?? '-' }}</p>
                                    </div>
                                </div>
                                <hr>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif --}}

            {{-- Bilty Details --}}
            {{-- @if ($data?->bilty)
                <div class="payment-section">
                    <h3 class="section-title text-black">Bilty Payment Details</h3>
                    @foreach ($data?->bilty as $item)
                        <div class="payment-details">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong class="text-black">Freight:</strong> {{ $item?->freight ?? '-' }}</p>
                                    <p><strong class="text-black">To Pay:</strong> {{ $item?->to_pay ?? '-' }}</p>
                                    <p><strong class="text-black">To Be Paid At:</strong>
                                        {{ $item?->payable_at ?? '-' }}</p>
                                    <p><strong class="text-black">Paid:</strong> {{ $item?->paid ?? '-' }}</p>
                                    <p><strong class="text-black">Packing Charges:</strong>
                                        {{ $item?->packing ?? '-' }}</p>
                                    <p><strong class="text-black">Loading Charges:</strong>
                                        {{ $item?->loading ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">

                                    <p><strong class="text-black">Unloading Charges:</strong>
                                        {{ $item?->unloading ?? '-' }}</p>
                                    <p><strong class="text-black">ST Charges:</strong> {{ $item?->st_charge ?? '-' }}
                                    </p>
                                    <p><strong class="text-black">GST Charges:</strong>
                                        {{ $item?->gst_charge ?? '-' }}</p>
                                    <p><strong class="text-black">Other Charges:</strong>
                                        {{ $item?->other_charges ?? '-' }}</p>
                                    <p><strong class="text-black">GST Payable By:</strong>
                                        {{ $item?->gst_payable ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif --}}

        {{-- </x-auth.card> --}}
    @endif


    {{-- @if ($data->status === BookingStatus::COMPLETED->value || $data->status === BookingStatus::CONFIRM->value) --}}
        {{-- <x-auth.card card-header="Bill" card-title-class="text-danger">
            @if (isset($data?->bill))
                <ul>

                    <li><strong style="font-weight: 700; margin-right: 10px;">Name:</strong>
                        {{ $data?->bill?->name }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Receipt Number:</strong>
                        {{ $data?->bill?->receipt_number }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Move From:</strong>
                        {{ $data?->bill?->move_from }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Move To:</strong>
                        {{ $data?->bill?->move_to }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Payment Type:</strong>
                        {{ $data?->bill?->payment_type }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Payment Amount:</strong>
                        {{ $data?->bill?->payment_amount }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Balance:</strong>
                        {{ $data?->bill?->blance }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Total:</strong>
                        {{ $data?->bill?->total }}
                    </li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Shifting Date:</strong>
                        {{ $data?->bill?->shifting_date }}</li>
                    <li><strong style="font-weight: 700; margin-right: 10px;">Payment Mode:</strong>
                        {{ $data?->bill?->payment_mode }}</li>

                </ul>
            @endif
        </x-auth.card> --}}

        {{-- <x-auth.card card-header="Bilty" card-title-class="text-danger">
            @if (isset($data->bilty))
                @foreach ($data?->bilty as $item)
                    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                        <div style="flex: 1; min-width: 300px;">
                            <h3 style="margin-top: 0;">Bilty</h3>
                            <ul>
                                <li><strong style="font-weight: 700; margin-right: 10px;">LR Number:</strong>
                                    {{ $item?->lr_number }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">LR Date:</strong>
                                    {{ $item?->lr_date }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Move From:</strong>
                                    {{ $item?->from_location }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Move To:</strong>
                                    {{ $item?->to_location }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Vehicle Number:</strong>
                                    {{ $item?->vehicle_number }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Risk Carrier:</strong>
                                    {{ $item?->risk_carrier }}</li>

                            </ul>
                        </div>
                        <div style="flex: 1; min-width: 300px;">
                            <h3 style="margin-top: 0;">Consignor</h3>
                            <ul>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Name:</strong>
                                    {{ $item?->consignor_name }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Pincode:</strong>
                                    {{ $item?->consignor_pincode }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Address:</strong>
                                    {{ $item?->consignor_address }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Mobile:</strong>
                                    {{ $item?->consignor_mobile }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">GST:</strong>
                                    {{ $item?->consignor_gst }}</li>
                            </ul>
                        </div>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                        <div style="flex: 1; min-width: 300px;">
                            <h3 style="margin-top: 0;">Consignee</h3>
                            <ul>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Consignee Name:</strong>
                                    {{ $item?->consignee_name }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Pincode:</strong>
                                    {{ $item?->consignee_pincode }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Address:</strong>
                                    {{ $item?->consignee_address }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">City:</strong>
                                    {{ $item?->consignee_city }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Mobile:</strong>
                                    {{ $item?->consignee_mobile }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">GST:</strong>
                                    {{ $item?->consignee_gst }}</li>
                            </ul>
                        </div>
                        <div style="flex: 1; min-width: 300px;">
                            <h3 style="margin-top: 0;">Good Details</h3>
                            <ul>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Description:</strong>
                                    {{ $item?->goods_description }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Actual Weight:</strong>
                                    {{ $item?->actual_weight }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Charged Weight:</strong>
                                    {{ $item?->charged_weight }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Weight Unit:</strong>
                                    {{ $item?->weight_unit }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Private Marks:</strong>
                                    {{ $item?->private_marks }}</li>
                            </ul>
                        </div>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                        <div style="flex: 1; min-width: 300px;">
                            <h3 style="margin-top: 0;">Insurance</h3>
                            <ul>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Insurance Company:</strong>
                                    {{ $item?->insurance_company }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Policy Number:</strong>
                                    {{ $item?->policy_number }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Policy Date:</strong>
                                    {{ $item?->policy_date }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Insurance Amount:</strong>
                                    {{ $item?->insurance_amount }}</li>
                            </ul>
                        </div>

                        <div style="flex: 1; min-width: 300px;">
                            <h3 style="margin-top: 0;">Halting Charges</h3>
                            <ul>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Halting Amount:</strong>
                                    {{ $item?->halting_amount }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Halting Per Day:</strong>
                                    {{ $item?->halting_per_day }}</li>
                            </ul>
                        </div>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                        <div style="flex: 1; min-width: 300px;">
                            <h3 style="margin-top: 0;">Payment</h3>
                            <ul>

                                <li><strong style="font-weight: 700; margin-right: 10px;">Name:</strong>
                                    {{ $item?->name }}
                                </li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Receipt Number:</strong>
                                    {{ $item?->receipt_number }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Move From:</strong>
                                    {{ $item?->move_from }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Move To:</strong>
                                    {{ $item?->move_to }}
                                </li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Payment Type:</strong>
                                    {{ $item?->payment_type }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Payment Amount:</strong>
                                    {{ $item?->payment_amount }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Balance:</strong>
                                    {{ $item?->blance }}
                                </li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Total:</strong>
                                    {{ $item?->total }}
                                </li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Shifting Date:</strong>
                                    {{ $item?->shifting_date }}</li>
                                <li><strong style="font-weight: 700; margin-right: 10px;">Payment Mode:</strong>
                                    {{ $item?->payment_mode }}</li>

                            </ul>
                        </div>
                    </div>
                @endforeach
            @endif
        </x-auth.card> --}}

        {{-- <x-auth.card card-header="Car Condition" card-title-class="text-danger">
            @if (isset($data->carcondition))
                @foreach ($data?->carcondition as $item)
                    <ul>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Name:</strong> {{ $item->name }}
                        </li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Receipt Number:</strong>
                            {{ $item?->from }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Move From:</strong>
                            {{ $item?->to }}
                        </li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Move To:</strong>
                            {{ $item?->mobile_number }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Email ID:</strong>
                            {{ $item?->email_id }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Date:</strong> {{ $item?->date }}
                        </li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Vehicle Type:</strong>
                            {{ $item?->vehicle_type }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Brand Name:</strong>
                            {{ $item?->brand_name }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Vehicle Number:</strong>
                            {{ $item?->vehicle_number }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Color:</strong> {{ $item?->color }}
                        </li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Kilometres:</strong>
                            {{ $item?->kilometres }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">PUC:</strong> {{ $item?->puc }}
                        </li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">RC:</strong> {{ $item?->rc }}
                        </li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Insurance:</strong>
                            {{ $item?->insurance }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Dent/Other Details:</strong>
                            {{ $item?->dent_or_other_details }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Owner Note:</strong>
                            {{ $item?->owner_note }}</li>
                        <li><strong style="font-weight: 700; margin-right: 10px;">Status:</strong>
                            {{ $item?->status }}
                        </li>

                    </ul>
                @endforeach
            @endif
        </x-auth.card> --}}
    {{-- @endif --}}

    @if ($data->status === BookingStatus::SAVED->value || $data->status === BookingStatus::QUOTED->value)
        <div id="discount">
            <x-auth.card card-header="*Discount" card-title-class="text-danger">
                <x-slot:header-custom>
                    <div class="d-flex justify-content-start gap-2">
                        <x-discount :itemdata="$data" />
                    </div>
                </x-slot>

            </x-auth.card>
        </div>
    @endif

    @if ($data->status === BookingStatus::COMPLETED->value)
        <x-auth.card card-header="Reviews" card-title-class="text-danger">
            @if ($data?->review->isNotEmpty())
                <div class="mb-3">
                    @foreach ($data?->review as $item)
                        <div class="card p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">{{ $item?->created_at->format('Y-m-d') }}</span>
                                <span class="text-primary">{{ $item?->booking?->status }}</span>
                            </div>
                            <div class="text-muted">
                                <strong class="text-black">{{ $item?->user?->name }}</strong>
                            </div>
                            <div>
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $item?->star)
                                        <i class="bi bi-star-fill" style="color: gold;"></i>
                                    @else
                                        <i class="bi bi-star text-muted"></i>
                                    @endif
                                @endfor
                            </div>
                            <div class="mt-2">
                                <p class="mb-0">{{ $item?->message }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-muted">No reviews available.</div>
            @endif
        </x-auth.card>
     @endif
</x-layouts.auth>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('submitBtn').addEventListener('click', function(e) {
            e.preventDefault();

            const form = document.getElementById('representativeForm');
            const formData = new FormData(form);
            const url = "{{ route('representatives.store') }}";

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content'),
                    },
                    body: formData,
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                        form.reset();
                    } else {
                        alert(data.message || 'An error occurred.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An unexpected error occurred.');
                });
        });
    });


    // Delete Functionality
    document.addEventListener('click', function(e) {
        if (e.target.matches('.delete-representative')) {
            e.preventDefault();

            const deleteUrl = e.target.dataset.url;

            if (confirm('Are you sure you want to delete this representative?')) {
                fetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                'content'),
                            'Accept': 'application/json'
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            e.target.closest('.representative-item').remove();
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An unexpected error occurred.');
                    });
            }
        }
    });

    function scrollToSection(sectionId) {
        console.log("Section ID:", sectionId);
        const section = document.getElementById(sectionId);
        console.log("Found Section:", section);
        if (section) {
            window.scrollTo({
                top: section.offsetTop,
                behavior: 'auto',
            });
        } else {
            alert(`No matching ID for: ${sectionId}`);
        }
    }
</script>
