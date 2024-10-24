<!DOCTYPE html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <title>Balamove-Booking</title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- CSS Files -->
        <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.0.3') }}" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    {{-- Datatables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.1/css/buttons.dataTables.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    {{-- <link href="https://cdn.jsdelivr.net/npm/boosted@5.2.3/dist/css/boosted.min.css" rel="stylesheet"> --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #f1f1f1;
        }

        #regFormnew {
            background-color: #ffffff;
            margin: auto;
            /* font-family: Raleway; */
            padding: 40px;
            width: 70%;
            min-width: 300px;
            border-radius: 5%;
        }

        h1 {
            text-align: center;
        }

        input {
            padding: 10px;
            width: 100%;
            font-size: 17px;
            /* font-family: Raleway; */
            border: 1px solid #aaaaaa;
        }

        /* Mark input boxes that gets an error on validation: */
        input.invalid {
            background-color: #ffdddd;
        }

        /* Hide all steps by default: */
        .tab {
            display: none;
        }

        button {
            background-color: #FA4318;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 17px;
            /* font-family: Raleway; */
            cursor: pointer;
        }

        button:hover {
            opacity: 0.8;
        }

        #prevBtn {
            background-color: #bbbbbb;
        }

        /* Make circles that indicate the steps of the form: */
        .step {
            height: 15px;
            width: 15px;
            margin: 0 2px;
            background-color: #FA4318;
            border: none;
            border-radius: 50%;
            display: inline-block;
            opacity: 0.5;
        }

        .step.active {
            opacity: 1;
        }

        /* Mark the steps that are finished and valid: */
        .step.finish {
            background-color: #04AA6D;
        }
        .nav-link {
    font-weight: bold; /* Makes the text bold */
    color: green; /* Changes the text color to green */
}

.nav-link:hover {
    color: darkgreen; /* Optional: change the color on hover to a darker green */
}
    </style>
</head>

<body class="">

    <form id="regFormnew" action="#" method="post" class="mt-1">
        @csrf
        <input type="hidden" value="tab3" name="tab">
        @if (isset($job_no))
            <input type="hidden" name="job_no" value="{{ $job_no }}">
        @endif
        <input type="hidden" name="company_id" value="{{ $company->id }}">
        <input type="hidden" name="inventory_id" value="{{ $company->id }}">
        <input type="hidden" name="booking_id" value="">

        <div class="text-center">
            <h5 class="mt-2" style="color: #FA4216">
                {{ $company->name }}
            </h5>
            <div class="avatar avatar-xl position-relative">
                <img class="w-100 border-radius-lg shadow-sm" src="{{ asset('company/logo/' . $company->logo) }}"
                    onerror="this.onerror=null;this.src='{{ asset('assets/img/undraw_profile.svg') }}';"
                    alt="Company Logo">
            </div>
            @include('site.layouts.alert')
        </div>


        <div class="row mb-5">

            <input type="text" id="item-search" class="form-control mb-3" placeholder="Search items here....">
            <div class="row">
                <div class="col-md-12 text-center">
                    <a id="search-link" href="#" class="btn btn-primary">Search</a>
                </div>
            </div>


            <h3 style="font-weight: 1000;color:#FA4318;">Inventory</h3>


            <div class="col-md-12">
                <ul id="myTab" class="nav nav-tabs" role="tablist">
                    <li class="nav-item  active"><a   id="furniture-tab" class="nav-link @if (session()->has('subtab') && session('subtab') >= 1 && session('subtab') <= 7) active show @endif"
                            href="#tab-1" data-bs-target=".etab-p1, .etabi-img1" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Furniture</a>
                    </li>
                    <li class="nav-item"><a   id="appliances-tab" class="nav-link @if (session()->has('subtab') && session('subtab') >= 8 && session('subtab') <= 12) active show @endif"
                            href="#tab-2" data-bs-target=".etab-p2, .etabi-img2" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Appliances</a>
                    </li>
                    <li class="nav-item"><a   id="kitchen-tab" class="nav-link @if (session()->has('subtab') && session('subtab') >= 13 && session('subtab') <= 14) active show @endif"
                            href="#tab-3" data-bs-target=".etab-p3, .etabi-img3" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Kitchen/Bathroom</a></li>
                    <li class="nav-item"><a  id="boxes-tab"  class="nav-link @if (session()->has('subtab') && session('subtab') == 15) active show @endif"
                            href="#tab-4" data-bs-target=".etab-p4, .etabi-img4" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Boxes/Bags</a>
                    </li>
                    <li class="nav-item"><a   id="vehicle-tab" class="nav-link @if (session()->has('subtab') && session('subtab') == 16) active show @endif"
                            href="#tab-5" data-bs-target=".etab-p5, .etabi-img5" data-bs-toggle="tab"
                            style="color: #FA4216;font-weight: 800;">Other/Vehicle</a></li>
                </ul>
                <div class="tab-content">
                    <div  id="furniture-content" class="tab-pane fade @if (session()->has('subtab') && session('subtab') >= 1 && session('subtab') <= 7) active show @endif etab-p1">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a    id="sofa-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 1) active show @endif"
                                    href="#subtab-1" data-bs-target=".esubtab-p1, .etabi-img1"
                                    data-bs-toggle="tab">Sofa</a></li>
                            <li class="nav-item"><a  id="bed-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 2) active show @endif"
                                    href="#subtab-2" data-bs-target=".esubtab-p2, .etabi-img2"
                                    data-bs-toggle="tab">Bed</a></li>
                            <li class="nav-item"><a   id="matress-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 3) active show @endif"
                                    href="#subtab-3" data-bs-target=".esubtab-p3, .etabi-img3"
                                    data-bs-toggle="tab">Matress</a></li>
                            <li class="nav-item"><a   id="almirah-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 4) active show @endif"
                                    href="#subtab-4" data-bs-target=".esubtab-p4, .etabi-img4"
                                    data-bs-toggle="tab">Almirah/wardrobe</a></li>
                            <li class="nav-item"><a   id="chair-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 5) active show @endif"
                                    href="#subtab-5" data-bs-target=".esubtab-p5, .etabi-img5"
                                    data-bs-toggle="tab">Chair</a></li>
                            <li class="nav-item"><a  id="table-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 6) active show @endif"
                                    href="#subtab-6" data-bs-target=".esubtab-p6, .etabi-img6"
                                    data-bs-toggle="tab">Table</a></li>
                            <li class="nav-item"><a   id="other-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 7) active show @endif"
                                    href="#subtab-7" data-bs-target=".esubtab-p7, .etabi-img6"
                                    data-bs-toggle="tab">Others</a></li>
                        </ul>
                        <div class="tab-content">
                            <div  id="sofa-content"
                                class="tab-pane fade esubtab-p1 @if (session()->has('subtab') && session('subtab') == 1) active show @endif">
                                <div  class="row mt-2">
                                    <div   id="single-seater-sofa" class="item col-md-6">
                                        <b>Single Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_singleseatersofa">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="singleseatersofa" min="0" name="singleseatersofa"
                                                    value="{{ old('singleseatersofa') ?? ($booking->sofa->single_seater_sofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_singleseatersofa">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>2 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_2seatersofa">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="2seatersofa" min="0" name="twoseatersofa"
                                                    value="{{ old('twoseatersofa') ?? ($booking->sofa->twoseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_2seatersofa">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>3 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_3seatersofa">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="3seatersofa" min="0" name="threeseatersofa"
                                                    value="{{ old('threeseatersofa') ?? ($booking->sofa->threeseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_3seatersofa">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>4 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_4seatersofa">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="4seatersofa" min="0" name="fourseatersofa"
                                                    value="{{ old('fourseatersofa') ?? ($booking->sofa->fourseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_4seatersofa">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>5 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_5seatersofa">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="5seatersofa" min="0" name="fiveseatersofa"
                                                    value="{{ old('fiveseatersofa') ?? ($booking->sofa->fiveseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_5seatersofa">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>6 Seater Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_6seatersofa">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="6seatersofa" min="0" name="sixseatersofa"
                                                    value="{{ old('sixseatersofa') ?? ($booking->sofa->sixseatersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_6seatersofa">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Recliner Sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_reclinesofa">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="reclinesofa" min="0" name="reclinesofa"
                                                    value="{{ old('reclinesofa') ?? ($booking->sofa->reclinersofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_reclinesofa">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Sofa cum bed</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_sofacumbed">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="sofacumbed" min="0" name="sofacumbed"
                                                    value="{{ old('sofacumbed') ?? ($booking->sofa->sofa_cum_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_sofacumbed">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>L shape sofa</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_lshapesofa">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="lshapesofa" min="0" name="lshapesofa"
                                                    value="{{ old('lshapesofa') ?? ($booking->sofa->l_shape_sofa ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_lshapesofa">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Puffy</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_puffy">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="puffy" min="0" name="puffy"
                                                    value="{{ old('puffy') ?? ($booking->sofa->puffy ?? '0') }}"></div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_puffy">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Settee/Setty</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_settee">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="settee" min="0" name="settee"
                                                    value="{{ old('settee') ?? ($booking->sofa->settee ?? '0') }}"></div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_settee">+</button></div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            <div   id="bed-content"
                                class="tab-pane fade esubtab-p2 @if (session()->has('subtab') && session('subtab') == 2) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double bed (Dismantallable)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_doublebed_d">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="doublebed_d" min="0" name="doublebed_d"
                                                    value="{{ old('doublebed_d') ?? ($booking->bed->double_bed_dismantallable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_doublebed_d">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double bed (Non -Dismantallable)</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_doublebed_n">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="doublebed_n"min="0" name="doublebed_n"
                                                    value="{{ old('doublebed_n') ?? ($booking->bed->double_bed_non_dismantallable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_doublebed_n">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Single bed (Dismantallable)</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_singlebed_d">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="singlebed_d" min="0" name="singlebed_d"
                                                    value="{{ old('singlebed_d') ?? ($booking->bed->single_bed_dismantallable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_singlebed_d">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Single bed (Non -Dismantallable)</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_singlebed_n">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="singlebed_n" min="0" name="singlebed_n"
                                                    value="{{ old('singlebed_n') ?? ($booking->bed->single_bed_non_dismantallable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_singlebed_n">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bunk bed</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bunkbed">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bunkbed" min="0" name="bunkbed"
                                                    value="{{ old('bunkbed') ?? ($booking->bed->bunk_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_bunkbed">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Folding cot</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_foldingcot">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="foldingcot" min="0" name="foldingcot"
                                                    value="{{ old('foldingcot') ?? ($booking->bed->folding_cot ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_foldingcot">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Diwan
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_diwan">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="diwan" min="0" name="diwan"
                                                    value="{{ old('diwan') ?? ($booking->bed->diwan ?? '0') }}"></div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_diwan">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Hospital bed
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_hospitalbed">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="hospitalbed" min="0" name="hospitalbed"
                                                    value="{{ old('hospitalbed') ?? ($booking->bed->hospital_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_hospitalbed">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Diwan cum bed</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_deewancumbed">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="deewancumbed" min="0" name="deewancumbed"
                                                    value="{{ old('deewancumbed') ?? ($booking->bed->diwan_cum_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_deewancumbed">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Baby Bed</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_babybed">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="babybed" min="0" name="babybed"
                                                    value="{{ old('babybed') ?? ($booking->bed->baby_bed ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_babybed">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cradle</b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_cradle ">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="cradle" min="0" name="cradle"
                                                    value="{{ old('cradle') ?? ($booking->bed->cradle ?? '0') }}"></div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_cradle">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div   id="matress-content"
                                class="tab-pane fade esubtab-p3 @if (session()->has('subtab') && session('subtab') == 3) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Single matress foldable
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_singlemateress_f">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="singlemateress_f" min="0" name="singlemateress_f"
                                                    value="{{ old('singlemateress_f') ?? ($booking->materess->single_mattress_foldable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_singlemateress_f">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Single matress non foldable
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_singlemateress_n">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="singlemateress_n" min="0" name="singlemateress_n"
                                                    value="{{ old('singlemateress_n') ?? ($booking->materess->single_mattress_non_foldable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_singlemateress_n">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double mattress foldable
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_doubleemateress_f">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="doubleemateress_f" min="0" name="doubleemateress_f"
                                                    value="{{ old('doubleemateress_f') ?? ($booking->materess->double_mattress_foldable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_doubleemateress_f">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double mattress non foldable
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_doubleemateress_n">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="doubleemateress_n" min="0" name="doubleemateress_n"
                                                    value="{{ old('doubleemateress_n') ?? ($booking->materess->double_mattress_non_foldable ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_doubleemateress_n">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane fade esubtab-p4 @if (session()->has('subtab') && session('subtab') == 4) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Half size almirah
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_halfsize_almirah">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="halfsize_almirah" min="0" name="halfsize_almirah"
                                                    value="{{ old('halfsize_almirah') ?? ($booking->almirah->half_size_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_halfsize_almirah">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double door almirah (metal)

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_doubledoor_almirah_metal">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="doubledoor_almirah_metal" min="0"
                                                    name="doubledoor_almirah_metal"
                                                    value="{{ old('doubledoor_almirah_metal') ?? ($booking->almirah->double_door_metal_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_doubledoor_almirah_metal">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double door almirah ( wooden )

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_doubledoor_almirah_wooden">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="doubledoor_almirah_wooden" min="0"
                                                    name="doubledoor_almirah_wooden"
                                                    value="{{ old('doubledoor_almirah_wooden') ?? ($booking->almirah->double_door_wooden_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_doubledoor_almirah_wooden">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Double door almirah ( plastic )

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_doubledoor_almirah_plastic">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="doubledoor_almirah_plastic" min="0"
                                                    name="doubledoor_almirah_plastic"
                                                    value="{{ old('doubledoor_almirah_plastic') ?? ($booking->almirah->double_door_plastic_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_doubledoor_almirah_plastic">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Sliding door almirah

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_slidingdoor_almirah">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="slidingdoor_almirah" min="0"
                                                    name="slidingdoor_almirah"
                                                    value="{{ old('slidingdoor_almirah') ?? ($booking->almirah->sliding_door_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_slidingdoor_almirah">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Triple door almirah (metal)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_tripledoor_almirah_metal">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="tripledoor_almirah_metal" min="0"
                                                    name="tripledoor_almirah_metal"
                                                    value="{{ old('tripledoor_almirah_metal') ?? ($booking->almirah->triple_door_metal_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_tripledoor_almirah_metal">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Triple door almirah (wooden)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_tripledoor_almirah_wooden">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="tripledoor_almirah_wooden" min="0"
                                                    name="tripledoor_almirah_wooden"
                                                    value="{{ old('tripledoor_almirah_wooden') ?? ($booking->almirah->triple_door_wooden_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_tripledoor_almirah_wooden">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Four door almirah (metal)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_fourdoor_almirah_metal">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="fourdoor_almirah_metal" min="0"
                                                    name="fourdoor_almirah_metal"
                                                    value="{{ old('fourdoor_almirah_metal') ?? ($booking->almirah->four_door_metal_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_fourdoor_almirah_metal">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Four door almirah (wooden)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_fourdoor_almirah_wooden">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="fourdoor_almirah_wooden" min="0"
                                                    name="fourdoor_almirah_wooden"
                                                    value="{{ old('fourdoor_almirah_wooden') ?? ($booking->almirah->four_door_wooden_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_fourdoor_almirah_wooden">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Five door almirah (metal)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_fivedoor_almirah_metal">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="fivedoor_almirah_metal" min="0"
                                                    name="fivedoor_almirah_metal"
                                                    value="{{ old('fivedoor_almirah_metal') ?? ($booking->almirah->five_door_metal_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_fivedoor_almirah_metal">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Five door almirah (wooden)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_fivedoor_almirah_wooden">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="fivedoor_almirah_wooden" min="0"
                                                    name="fivedoor_almirah_wooden"
                                                    value="{{ old('fivedoor_almirah_wooden') ?? ($booking->almirah->five_door_wooden_almirah ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_fivedoor_almirah_wooden">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Chest of drawer (small size)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_drawerchest_small">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="drawerchest_small" min="0" name="drawerchest_small"
                                                    value="{{ old('drawerchest_small') ?? ($booking->almirah->small_chest_of_drawer ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_drawerchest_small">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Chest of drawer (medium size)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_drawerchest_medium">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="drawerchest_medium" min="0" name="drawerchest_medium"
                                                    value="{{ old('drawerchest_medium') ?? ($booking->almirah->medium_chest_of_drawer ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_drawerchest_medium">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cloth wardrobe
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_cloth_wardrobe">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="cloth_wardrobe" min="0" name="cloth_wardrobe"
                                                    value="{{ old('cloth_wardrobe') ?? ($booking->almirah->cloth_wardrobe ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_cloth_wardrobe">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Sliding door wardrobe
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_sliding_wardrobe">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="sliding_wardrobe" min="0" name="sliding_wardrobe"
                                                    value="{{ old('sliding_wardrobe') ?? ($booking->almirah->sliding_door_wardrobe ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_sliding_wardrobe">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane fade esubtab-p5 @if (session()->has('subtab') && session('subtab') == 5) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Plastic chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_plastic_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="plastic_chair" min="0" name="plastic_chair"
                                                    value="{{ old('plastic_chair') ?? ($booking->chair->plastic_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_plastic_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Dinning Table chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_dinning_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="dinning_chair" min="0" name="dinning_chair"
                                                    value="{{ old('dinning_chair') ?? ($booking->chair->dinning_table_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_dinning_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Office chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_office_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="office_chair" min="0" name="office_chair"
                                                    value="{{ old('office_chair') ?? ($booking->chair->office_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_office_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Computer chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_computer_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="computer_chair" min="0" name="computer_chair"
                                                    value="{{ old('computer_chair') ?? ($booking->chair->computer_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success" type="button"
                                                    id="plusBtn_computer_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Rocking chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_rocking_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="rocking_chair" min="0" name="rocking_chair"
                                                    value="{{ old('rocking_chair') ?? ($booking->chair->rocking_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_rocking_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bean Bag
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bean_bag">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bean_bag" min="0" name="bean_bag"
                                                    value="{{ old('bean_bag') ?? ($booking->chair->bean_bag ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bean_bag">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Puffy
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_puffy_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="puffy_chair" min="0" name="puffy_chair"
                                                    value="{{ old('puffy_chair') ?? ($booking->chair->puffy ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_puffy_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Folding Chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_folding_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="folding_chair" min="0" name="folding_chair"
                                                    value="{{ old('folding_chair') ?? ($booking->chair->folding_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_folding_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bench
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bench">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bench" min="0" name="bench"
                                                    value="{{ old('bench') ?? ($booking->chair->bench ?? '0') }}"></div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bench">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Wooden chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_wooden_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="wooden_chair" min="0" name="wooden_chair"
                                                    value="{{ old('wooden_chair') ?? ($booking->chair->wooden_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_wooden_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cane chair
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_cane_chair">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="cane_chair" min="0" name="cane_chair"
                                                    value="{{ old('cane_chair') ?? ($booking->chair->cane_chair ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_cane_chair">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane fade esubtab-p6 @if (session()->has('subtab') && session('subtab') == 6) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Office Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_office_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="office_table" min="0" name="office_table"
                                                    value="{{ old('office_table') ?? ($booking->table->office_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_office_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Study Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_study_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="study_table" min="0" name="study_table"
                                                    value="{{ old('study_table') ?? ($booking->table->study_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_study_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Computer Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_computer_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="computer_table" min="0" name="computer_table"
                                                    value="{{ old('computer_table') ?? ($booking->table->computer_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_computer_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Center Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_center_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="center_table" min="0" name="center_table"
                                                    value="{{ old('center_table') ?? ($booking->table->center_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_center_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Teapoy Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_teapoy_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="teapoy_table" min="0" name="teapoy_table"
                                                    value="{{ old('teapoy_table') ?? ($booking->table->teapoy_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_teapoy_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Dinning Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_dinning_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="dinning_table" min="0" name="dinning_table"
                                                    value="{{ old('dinning_table') ?? ($booking->table->dinning_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_dinning_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bed side Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bedside_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bedside_table" min="0" name="bedside_table"
                                                    value="{{ old('bedside_table') ?? ($booking->table->bed_side_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bedside_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Side Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_side_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="side_table" min="0" name="side_table"
                                                    value="{{ old('side_table') ?? ($booking->table->side_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_side_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Corner Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_corner_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="corner_table" min="0" name="corner_table"
                                                    value="{{ old('corner_table') ?? ($booking->table->corner_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_corner_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Folding Table Small
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_folding_table_small">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="folding_table_small" min="0"
                                                    name="folding_table_small"
                                                    value="{{ old('folding_table_small') ?? ($booking->table->folding_table_small ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_folding_table_small">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Folding Table Big
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_folding_table_big">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="folding_table_big" min="0" name="folding_table_big"
                                                    value="{{ old('folding_table_big') ?? ($booking->table->folding_table_big ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_folding_table_big">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Console Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_console_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="console_table" min="0" name="console_table"
                                                    value="{{ old('console_table') ?? ($booking->table->console_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_console_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Plastic Table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_plastic_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="plastic_table" min="0" name="plastic_table"
                                                    value="{{ old('plastic_table') ?? ($booking->table->plastic_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_plastic_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div  id="others-content"
                                class="tab-pane fade esubtab-p7 @if (session()->has('subtab') && session('subtab') == 7) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Wall unit
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_wall_unit">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="wall_unit" min="0" name="wall_unit"
                                                    value="{{ old('wall_unit') ?? ($booking->others->wall_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_wall_unit">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>TV unit/TV trolley
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_tv_unit">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="tv_unit" min="0" name="tv_unit"
                                                    value="{{ old('tv_unit') ?? ($booking->others->tv_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_tv_unit">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bookshelf (small)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bookshelf_small">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bookshelf_small" min="0" name="bookshelf_small"
                                                    value="{{ old('bookshelf_small') ?? ($booking->others->small_bookshelf ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bookshelf_small">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bookshelf (big)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bookshelf_big">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bookshelf_big" min="0" name="bookshelf_big"
                                                    value="{{ old('bookshelf_big') ?? ($booking->others->big_bookshelf ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bookshelf_big">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Crockery unit
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_crockery_unit">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="crockery_unit" min="0" name="crockery_unit"
                                                    value="{{ old('crockery_unit') ?? ($booking->others->crockery_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_crockery_unit">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Glass (crockery) showcase
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_crockery_glass_showcase">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="crockery_glass_showcase" min="0"
                                                    name="crockery_glass_showcase"
                                                    value="{{ old('crockery_glass_showcase') ?? ($booking->others->glass_showcase ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_crockery_glass_showcase">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Showcase
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_showcase">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="showcase" min="0" name="showcase"
                                                    value="{{ old('showcase') ?? ($booking->others->showcase ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_showcase">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Marble mandir big
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_marble_mandir_big">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="marble_mandir_big" min="0" name="marble_mandir_big"
                                                    value="{{ old('marble_mandir_big') ?? ($booking->others->marble_mandir_big ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_marble_mandir_big">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Marble mandir medium
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_marble_mandir_medium">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="marble_mandir_medium" min="0"
                                                    name="marble_mandir_medium"
                                                    value="{{ old('marble_mandir_medium') ?? ($booking->others->marble_mandir_medium ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_marble_mandir_medium">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Wooden mandir
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_wooden_mandir">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="wooden_mandir" min="0" name="wooden_mandir"
                                                    value="{{ old('wooden_mandir') ?? ($booking->others->wooden_mandir ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_wooden_mandir">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b> Dressing table
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_dressing_table">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="dressing_table" min="0" name="dressing_table"
                                                    value="{{ old('dressing_table') ?? ($booking->others->dressing_table ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_dressing_table">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b> Shoe rack
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_shoe_rack">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="shoe_rack" min="0" name="shoe_rack"
                                                    value="{{ old('shoe_rack') ?? ($booking->others->shoe_rack ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_shoe_rack">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b> Bar Unit
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bar_unit">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bar_unit" min="0" name="bar_unit"
                                                    value="{{ old('bar_unit') ?? ($booking->others->bar_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bar_unit">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Mirror
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_mirror">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="mirror" min="0" name="mirror"
                                                    value="{{ old('mirror') ?? ($booking->others->mirror ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_mirror">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Corner stand
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_corner_stand">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="corner_stand" min="0" name="corner_stand"
                                                    value="{{ old('corner_stand') ?? ($booking->others->corner_stand ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_corner_stand">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bar trolley
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bar_trolley">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bar_trolley" min="0" name="bar_trolley"
                                                    value="{{ old('bar_trolley') ?? ($booking->others->bar_trolley ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bar_trolley">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>File Rack
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_file_rack">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="file_rack" min="0" name="file_rack"
                                                    value="{{ old('file_rack') ?? ($booking->others->file_rack ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_file_rack">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade etab-p2 @if (session()->has('subtab') && session('subtab') >= 8 && session('subtab') <= 12) active show @endif">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a  id="tv-subtab"
                                    class="nav-link active show "
                                    href="#subtab-8" data-bs-target=".esubtab-p8, .etabi-img1"
                                    data-bs-toggle="tab">TV</a></li>
                            <li class="nav-item"><a  id="fridge-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 9) active show @endif"
                                    href="#subtab-9" data-bs-target=".esubtab-p9, .etabi-img2"
                                    data-bs-toggle="tab">Fridge</a></li>
                            <li class="nav-item"><a    id="ac-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 10) active show @endif"
                                    href="#subtab-10" data-bs-target=".esubtab-p10, .etabi-img3"
                                    data-bs-toggle="tab">AC/Cooler/Fan</a></li>
                            <li class="nav-item"><a   id="computer-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 11) active show @endif"
                                    href="#subtab-11" data-bs-target=".esubtab-p11, .etabi-img4"
                                    data-bs-toggle="tab">Computer/Printer</a></li>
                            <li class="nav-item"><a    id="home-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 12) active show @endif"
                                    href="#subtab-12" data-bs-target=".esubtab-p12, .etabi-img5"
                                    data-bs-toggle="tab">Home utility</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div   id="tv-content"
                                class="tab-pane  active show fade esubtab-p8">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Upto 28"
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_upto_28">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="upto_28" min="0" name="upto_28"
                                                    value="{{ old('upto_28') ?? ($booking->tv->up_to_28 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_upto_28">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>29" to 43"
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_29_43">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="29_43" min="0" name="from_29_43"
                                                    value="{{ old('from_29_43') ?? ($booking->tv->from_29_to_43 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_29_43">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>49" to 55"
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_49_55">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="49_55" min="0" name="from_49_55"
                                                    value="{{ old('from_49_55') ?? ($booking->tv->from_49_to_55 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_49_55">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Above 55"
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_above_55">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="above_55" min="0" name="above_55"
                                                    value="{{ old('above_55') ?? ($booking->tv->above_55 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_above_55">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Home Theater
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_home_theater">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="home_theater" min="0" name="home_theater"
                                                    value="{{ old('home_theater') ?? ($booking->tv->home_theater ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_home_theater">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="fridge-content"
                                class="tab-pane fade esubtab-p9 @if (session()->has('subtab') && session('subtab') == 9) active show @endif">
                                <div class="row mt-2 item-row" data-name="Mini Fridge">
                                    <div class="col-md-6">
                                        <b>Mini Fridge
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_mini_fridge">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="mini_fridge" min="0" name="mini_fridge"
                                                    value="{{ old('mini_fridge') ?? ($booking->fridge->mini_fridge ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_mini_fridge">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Small - Upto 80 Ltrs
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_small_80_liter">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="small_80_liter" min="0" name="small_80_liter"
                                                    value="{{ old('small_80_liter') ?? ($booking->fridge->upto_80_ltrs ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_small_80_liter">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Medium - Upto 300 Ltrs
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_medium_300_liter">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="medium_300_liter" min="0" name="medium_300_liter"
                                                    value="{{ old('medium_300_liter') ?? ($booking->fridge->medium_300_ltrs ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_medium_300_liter">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Large upto 400 Ltrs
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_large_400_liter">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="large_400_liter" min="0" name="large_400_liter"
                                                    value="{{ old('large_400_liter') ?? ($booking->fridge->upto_400_ltrs ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_large_400_liter">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Large Above 450 Ltrs
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_large_450_liter">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="large_450_liter" min="0" name="large_450_liter"
                                                    value="{{ old('large_450_liter') ?? ($booking->fridge->above_450 ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_large_450_liter">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="ac-content"
                                class="tab-pane fade esubtab-p10 @if (session()->has('subtab') && session('subtab') == 10) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>AC (Split)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_ac_split">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="ac_split" min="0" name="ac_split"
                                                    value="{{ old('ac_split') ?? ($booking->ac->ac_split ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_ac_split">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>AC (WIndow)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_ac_window">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="ac_window" min="0" name="ac_window"
                                                    value="{{ old('ac_window') ?? ($booking->ac->ac_window ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_ac_window">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>AC tower
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_ac_tower">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="ac_tower" min="0" name="ac_tower"
                                                    value="{{ old('ac_tower') ?? ($booking->ac->ac_tower ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_ac_tower">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cooler
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_cooler">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="cooler" min="0" name="cooler"
                                                    value="{{ old('cooler') ?? ($booking->ac->cooler ?? '0') }}"></div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_cooler">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Ceiling Fan
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_ceiling_fan">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="ceiling_fan" min="0" name="ceiling_fan"
                                                    value="{{ old('ceiling_fan') ?? ($booking->ac->ceiling_fan ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_ceiling_fan">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Table Fan
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_table_fan">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="table_fan" min="0" name="table_fan"
                                                    value="{{ old('table_fan') ?? ($booking->ac->table_fan ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_table_fan">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="computer-content"
                                class="tab-pane fade esubtab-p11 @if (session()->has('subtab') && session('subtab') == 11) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Computer
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_computer">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="computer" min="0" name="computer"
                                                    value="{{ old('computer') ?? ($booking->computer->computer ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_computer">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Printer
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_printer">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="printer" min="0" name="printer"
                                                    value="{{ old('printer') ?? ($booking->computer->printer ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_printer">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Scanner
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_scanner">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="scanner" min="0" name="scanner"
                                                    value="{{ old('scanner') ?? ($booking->computer->scanner ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_scanner">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div
                                class="tab-pane fade esubtab-p12 @if (session()->has('subtab') && session('subtab') == 12) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Swing Machine
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_swing_machine">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="swing_machine" min="0" name="swing_machine"
                                                    value="{{ old('swing_machine') ?? ($booking->homeutility->swing_machine ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_swing_machine">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Vaccum Cleaner
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_vaccum_cleaner">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="vaccum_cleaner" min="0" name="vaccum_cleaner"
                                                    value="{{ old('vaccum_cleaner') ?? ($booking->homeutility->vacuum_cleaner ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_vaccum_cleaner">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Lamp
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_lamp">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="lamp" min="0" name="lamp"
                                                    value="{{ old('lamp') ?? ($booking->homeutility->lamp ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_lamp">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Iron Board
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_iron_board">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="iron_board" min="0" name="iron_board"
                                                    value="{{ old('iron_board') ?? ($booking->homeutility->iron_board ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_iron_board">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Dish Antenna
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_dish_antenna">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="dish_antenna" min="0" name="dish_antenna"
                                                    value="{{ old('dish_antenna') ?? ($booking->homeutility->dish_antenna ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_dish_antenna">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Decorative Items
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_decorative_items">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="decorative_items" min="0" name="decorative_items"
                                                    value="{{ old('decorative_items') ?? ($booking->homeutility->decorative_items ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_decorative_items">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Mirror Big
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_mirror_big">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="mirror_big" min="0" name="mirror_big"
                                                    value="{{ old('mirror_big') ?? ($booking->homeutility->mirror_big ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_mirror_big">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Ladder
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_ladder">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="ladder" min="0" name="ladder"
                                                    value="{{ old('ladder') ?? ($booking->homeutility->ladder ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_ladder">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div
                    class="tab-pane fade etab-p3 @if (session()->has('subtab') && session('subtab') >= 13 && session('subtab') <= 14) active show @endif">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a  id="bathroom-subtab"
                                    class="nav-link active show"
                                    href="#subtab-13" data-bs-target=".esubtab-p13, .etabi-img1"
                                    data-bs-toggle="tab">Bathroom
                                    utility</a></li>
                            <li class="nav-item"><a  id="kitchen-subtab"
                                    class="nav-link @if (session()->has('subtab') && session('subtab') == 14) active show @endif"
                                    href="#subtab-14" data-bs-target=".esubtab-p14, .etabi-img2"
                                    data-bs-toggle="tab">Kitchen
                                    utility</a></li>
                        </ul>
                        <div class="tab-content">
                            <div   id="bathroom-content"
                                class="tab-pane active show fade esubtab-p13">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Washing Machine
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_washing_machine">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="washing_machine" min="0" name="washing_machine"
                                                    value="{{ old('washing_machine') ?? ($booking->bathroomutility->washing_machine ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_washing_machine">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bucket
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bucket">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bucket" min="0" name="bucket"
                                                    value="{{ old('bucket') ?? ($booking->bathroomutility->bucket ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bucket">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Tub
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_tub">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="tub" min="0" name="tub"
                                                    value="{{ old('tub') ?? ($booking->bathroomutility->tub ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_tub">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Geyser
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_geyser">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="geyser" min="0" name="geyser"
                                                    value="{{ old('geyser') ?? ($booking->bathroomutility->geyser ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_geyser">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bath Tub
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bathtub">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bathtub" min="0" name="bathtub"
                                                    value="{{ old('bathtub') ?? ($booking->bathroomutility->bathtub ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bathtub">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Water Drum
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_water_drum">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="water_drum" min="0" name="water_drum"
                                                    value="{{ old('water_drum') ?? ($booking->bathroomutility->water_drum ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_water_drum">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div   id="kitchen-content"
                                class="tab-pane fade esubtab-p14 @if (session()->has('subtab') && session('subtab') == 14) active show @endif">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Kitchen trolly
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_kitchen_trolly">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="kitchen_trolly" min="0" name="kitchen_trolly"
                                                    value="{{ old('kitchen_trolly') ?? ($booking->kithchenutility->kitchen_trolley ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_kitchen_trolly">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Kitchen Wall unit
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_kitchen_wall_unit">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="kitchen_wall_unit" min="0" name="kitchen_wall_unit"
                                                    value="{{ old('kitchen_wall_unit') ?? ($booking->kithchenutility->kitchen_wall_unit ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_kitchen_wall_unit">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Gas Stove
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_gas_stove">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="gas_stove" min="0" name="gas_stove"
                                                    value="{{ old('gas_stove') ?? ($booking->kithchenutility->gas_stove ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_gas_stove">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Kitchen Rack
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_kitchen_rack">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="kitchen_rack" min="0" name="kitchen_rack"
                                                    value="{{ old('kitchen_rack') ?? ($booking->kithchenutility->kitchen_rack ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_kitchen_rack">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cooking Range
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_cooking_range">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="cooking_range" min="0" name="cooking_range"
                                                    value="{{ old('cooking_range') ?? ($booking->kithchenutility->cooking_range ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_cooking_range">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Gas Cylinder
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_gas_cylinder">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="gas_cylinder" min="0" name="gas_cylinder"
                                                    value="{{ old('gas_cylinder') ?? ($booking->kithchenutility->gas_cylinder ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_gas_cylinder">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Microwave/otg

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_microwave">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="microwave" min="0" name="microwave"
                                                    value="{{ old('microwave') ?? ($booking->kithchenutility->microwave_otg ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_microwave">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Water Purifier

                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_water_purifier">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="water_purifier" min="0" name="water_purifier"
                                                    value="{{ old('water_purifier') ?? ($booking->kithchenutility->water_purifier ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_water_purifier">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Dish washer
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_dish_washer">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="dish_washer" min="0" name="dish_washer"
                                                    value="{{ old('dish_washer') ?? ($booking->kithchenutility->dishwasher ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_dish_washer">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Exhaust Fan
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_exhaust_fan">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="exhaust_fan" min="0" name="exhaust_fan"
                                                    value="{{ old('exhaust_fan') ?? ($booking->kithchenutility->exhaust_fan ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_exhaust_fan">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Chimney
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_chimney">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="chimney" min="0" name="chimney"
                                                    value="{{ old('chimney') ?? ($booking->kithchenutility->chimney ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_chimney">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade etab-p4 @if (session()->has('subtab') && session('subtab') == 15) active show @endif">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a   id="carton-subtab"  class="nav-link active show" href="#subtab-15"
                                    data-bs-target=".esubtab-p15, .etabi-img1" data-bs-toggle="tab">Carton</a></li>
                            <li class="nav-item"><a   id="gbags-subtab"  class="nav-link" href="#subtab-16"
                                    data-bs-target=".esubtab-p16, .etabi-img2" data-bs-toggle="tab">Gunny Bags</a>
                            </li>
                            <li class="nav-item"><a  id="bags-subtab"  class="nav-link" href="#subtab-17"
                                    data-bs-target=".esubtab-p17, .etabi-img2" data-bs-toggle="tab">Bags</a></li>
                            <li class="nav-item"><a   id="trunk-subtab" class="nav-link" href="#subtab-18"
                                    data-bs-target=".esubtab-p18, .etabi-img2" data-bs-toggle="tab">Trunk</a></li>
                        </ul>
                        <div class="tab-content">
                            <div  id="carton-content"
                                class="tab-pane show active show esubtab-p15">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Self packed boxes
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_self_packed_box">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="self_packed_box" min="0" name="self_packed_box"
                                                    value="{{ old('self_packed_box') ?? ($booking->cartoon->self_packed_boxes ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_self_packed_box">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Company carton boxes
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_company_packed_box">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="company_packed_box" min="0"
                                                    name="company_packed_box"
                                                    value="{{ old('company_packed_box') ?? ($booking->cartoon->company_carton_boxes ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_company_packed_box">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div  id="gbags-content" class="tab-pane fade esubtab-p16">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Self packed bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_self_packed_bag">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="self_packed_bag" min="0" name="self_packed_bag"
                                                    value="{{ old('self_packed_bag') ?? ($booking->gunnybag->self_packed_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_self_packed_bag">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div  class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Company gunny bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_company_packed_bag">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="company_packed_bag" min="0"
                                                    name="company_packed_bag"
                                                    value="{{ old('company_packed_bag') ?? ($booking->gunnybag->company_gunny_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_company_packed_bag">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Self packed jumbo plastic bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_self_packed_jumboo_bag">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="self_packed_jumboo_bag" min="0"
                                                    name="self_packed_jumboo_bag"
                                                    value="{{ old('self_packed_jumboo_bag') ?? ($booking->gunnybag->self_packed_jumbo_plastic_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_self_packed_jumboo_bag">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div id="bags-content" class="tab-pane fade esubtab-p17">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Small suitcase/Bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_small_suitcase">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="small_suitcase" min="0" name="small_suitcase"
                                                    value="{{ old('small_suitcase') ?? ($booking->suitcase->small_suitcase_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_small_suitcase">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Medium suitcase/Bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_medium_suitcase">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="medium_suitcase" min="0" name="medium_suitcase"
                                                    value="{{ old('medium_suitcase') ?? ($booking->suitcase->medium_suitcase_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_medium_suitcase">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Large suitcase/Bags
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_large_suitcase">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="large_suitcase" min="0" name="large_suitcase"
                                                    value="{{ old('large_suitcase') ?? ($booking->suitcase->large_suitcase_bags ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_large_suitcase">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div  id="trunk-content" class="tab-pane fade esubtab-p18">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Iron/wooden trunk (small)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_iron_wooden_trunk_small">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="iron_wooden_trunk_small" min="0"
                                                    name="iron_wooden_trunk_small"
                                                    value="{{ old('iron_wooden_trunk_small') ?? ($booking->trunk->iron_wooden_trunk_small ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_iron_wooden_trunk_small">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Iron/wooden trunk (medium)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_iron_wooden_trunk_medium">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="iron_wooden_trunk_medium" min="0"
                                                    name="iron_wooden_trunk_medium"
                                                    value="{{ old('iron_wooden_trunk_medium') ?? ($booking->trunk->iron_wooden_trunk_medium ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_iron_wooden_trunk_medium">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Iron/wooden trunk (big)
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_iron_wooden_trunk_big">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="iron_wooden_trunk_big" min="0"
                                                    name="iron_wooden_trunk_big"
                                                    value="{{ old('iron_wooden_trunk_big') ?? ($booking->trunk->iron_wooden_trunk_big ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_iron_wooden_trunk_big">+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="tab-pane fade etab-p5 @if (session()->has('subtab') && session('subtab') == 16) active show @endif">
                        <ul id="myTab" class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a  id="vehicle-subtab" class="nav-link active show" href="#subtab-19"
                                    data-bs-target=".esubtab-p19, .etabi-img1" data-bs-toggle="tab">Vehicle</a></li>
                            <li class="nav-item"><a  id="gym-subtab" class="nav-link" href="#subtab-20"
                                    data-bs-target=".esubtab-p20, .etabi-img2" data-bs-toggle="tab">Gym equipment
                                </a></li>
                            <li class="nav-item"><a  id="instrument-subtab" class="nav-link" href="#subtab-21"
                                    data-bs-target=".esubtab-p21, .etabi-img2" data-bs-toggle="tab">Instruments</a>
                            </li>
                            <li class="nav-item"><a  id="plant-subtab" class="nav-link" href="#subtab-22"
                                    data-bs-target=".esubtab-p22, .etabi-img2" data-bs-toggle="tab">Plants
                                </a></li>
                            <li class="nav-item"><a  id="inventory-subtab" class="nav-link" href="#subtab-23"
                                    data-bs-target=".esubtab-p23, .etabi-img2"
                                    data-bs-toggle="tab">Invertor/battery</a></li>
                        </ul>
                        <div class="tab-content">
                            <div  id="vehicle-content" class="tab-pane show active fade esubtab-p19">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Cycle
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_cycle">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="cycle" min="0" name="cycle"
                                                    value="{{ old('cycle') ?? ($booking->vehicle->cycle ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_cycle">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Scooty
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_scooty">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="scooty" min="0" name="scooty"
                                                    value="{{ old('scooty') ?? ($booking->vehicle->scooty ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_scooty">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Bike
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_bike">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="bike" min="0" name="bike"
                                                    value="{{ old('bike') ?? ($booking->vehicle->bike ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_bike">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Car
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_car">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="car" min="0" name="car"
                                                    value="{{ old('car') ?? ($booking->vehicle->car ?? '0') }}"></div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_car">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div  id="gym-content"  class="tab-pane fade esubtab-p20">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Exercise Cycle
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_exercise_cycle">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="exercise_cycle" min="0" name="exercise_cycle"
                                                    value="{{ old('exercise_cycle') ?? ($booking->gym_equipment->exercise_cycle ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_exercise_cycle">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Treadmil
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_treadmil">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="treadmil" min="0" name="treadmil"
                                                    value="{{ old('treadmil') ?? ($booking->gym_equipment->treadmill ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_treadmil">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Weights/Dumbbells
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_dumbbells">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="dumbbells" min="0" name="dumbbells"
                                                    value="{{ old('dumbbells') ?? ($booking->gym_equipment->weights_dumbbells ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_dumbbells">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div  id="instruments-content"  class="tab-pane fade esubtab-p21">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Piano
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_piano">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="piano" min="0" name="piano"
                                                    value="{{ old('piano') ?? ($booking->musical_instrument->piano ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_piano">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Guitar
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_guitar">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="guitar" min="0" name="guitar"
                                                    value="{{ old('guitar') ?? ($booking->musical_instrument->guitar ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_guitar">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Veena
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_veena">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="veena" min="0" name="veena"
                                                    value="{{ old('veena') ?? ($booking->musical_instrument->veena ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_veena">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Tabla
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_tabla">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="tabla" min="0" name="tabla"
                                                    value="{{ old('tabla') ?? ($booking->musical_instrument->tabla ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_tabla">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Drums
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_drums">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="drums" min="0" name="drums"
                                                    value="{{ old('drums') ?? ($booking->musical_instrument->drums ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_drums">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div  id="plant-content"  class="tab-pane fade esubtab-p22">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Small Plants
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_small_plants">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="small_plants" min="0" name="small_plants"
                                                    value="{{ old('small_plants') ?? ($booking->plant->small_plants ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_small_plants">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Medium Plants
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_medium_plants">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="medium_plants" min="0" name="medium_plants"
                                                    value="{{ old('medium_plants') ?? ($booking->plant->medium_plants ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_medium_plants">+</button></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Big Plants
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_big_plants">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="big_plants" min="0" name="big_plants"
                                                    value="{{ old('big_plants') ?? ($booking->plant->big_plants ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_big_plants">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div  id="inventory-content"  class="tab-pane fade esubtab-p23">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <b>Invertor /Battery
                                        </b>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-3"><button class="btn-sm btn-info" type="button"
                                                    id="minusBtn_invertor">-</button></div>
                                            <div class="col-md-6"><input type="number" class="form-control"
                                                    id="invertor" min="0" name="invertor"
                                                    value="{{ old('invertor') ?? ($booking->invertor->invertor ?? '0') }}">
                                            </div>
                                            <div class="col-md-3"><button class="btn-sm btn-success"
                                                    type="button" id="plusBtn_invertor">+</button></div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div style="float: right;margin: -15px 0 0 0;">
            <a href="{{ route('prevbtn', ['tab' => 3, 'job_no' => $job_no]) }}"><button type="button"
                    id="prevBtn" class="btn">Previous</button></a>
            <button type="submit" id="nextBtn" class="btn btn-primary">Next</button>
        </div>

    </form>

    <!--   Core JS Files   -->
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script> --}}
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/fullcalendar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="{{ asset('assets/js/soft-ui-dashboard.min.js?v=1.0.3') }}"></script>
    {{-- Datatable --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/boosted@5.2.3/dist/js/boosted.bundle.min.js"></script>
    <script src="{{ asset('assets/js/inventory.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>

        const inputField = document.getElementById('item-search');
        const searchLink = document.getElementById('search-link');


        const tabMapping = {
            //FURNITURE KEYWORDS
            'sofa': { mainTab: 'furniture-tab', subTab: 'sofa-subtab' },
            'bed': { mainTab: 'furniture-tab', subTab: 'bed-subtab' },
            'matress': { mainTab: 'furniture-tab', subTab: 'matress-subtab' },
            'almirah': { mainTab: 'furniture-tab', subTab: 'almirah-subtab' },
            'wardrobe': { mainTab: 'furniture-tab', subTab: 'almirah-subtab' },
            'chair': { mainTab: 'furniture-tab', subTab: 'chair-subtab' },
            'table': { mainTab: 'furniture-tab', subTab: 'table-subtab' },
            'wall unit': { mainTab: 'furniture-tab', subTab: 'other-subtab' },

            //TABS KEYWORDS
            'appliances': { mainTab: 'appliances-tab' , subTab: 'tv-subtab' },
            'kitchen': { mainTab: 'kitchen-tab' , subTab: 'kitchen-subtab' },
            'bathroom': { mainTab: 'kitchen-tab' , subTab: 'bathroom-subtab' },
            'boxes': { mainTab: 'boxes-tab' , subTab: 'carton-subtab' },
            'bags': { mainTab: 'boxes-tab' , subTab: 'bags-subtab' },
            'vehicle': { mainTab: 'vehicle-tab' ,  subTab: 'vehicle-subtab' },
            //APPLIANCES KEYWORDS
            'tv': { mainTab: 'appliances-tab' , subTab: 'tv-subtab' },
            'fridge': { mainTab:'appliances-tab' , subTab: 'fridge-subtab' },
            'AC': { mainTab: 'appliances-tab' , subTab: 'ac-subtab' },
            'cooler': { mainTab: 'appliances-tab' , subTab: 'ac-subtab' },
            'fan': { mainTab: 'appliances-tab' , subTab: 'ac-subtab' },
            'computer': { mainTab:'appliances-tab' , subTab: 'computer-subtab' },
            'printer': { mainTab:'appliances-tab' , subTab: 'computer-subtab' },
            'home': { mainTab:'appliances-tab' , subTab: 'home-subtab' },
            //  BOXES KEYWORDS
            'carton': { mainTab: 'boxes-tab' , subTab: 'carton-subtab' },
            'gunny': { mainTab: 'boxes-tab' , subTab: 'gbags-subtab' },
            'gunny bags': { mainTab:  'boxes-tab' , subTab: 'gbags-subtab' },
            'bags': { mainTab:  'boxes-tab' , subTab: 'bags-subtab' },
            'trunk': { mainTab: 'boxes-tab' , subTab: 'trunk-subtab' },
            //VEHICLE KEYWORDS
            'gym': { mainTab: 'vehicle-tab' , subTab: 'gym-subtab' },
            'gym equipments': { mainTab: 'vehicle-tab' , subTab: 'gym-subtab' },
            'gym equipment': { mainTab: 'vehicle-tab' , subTab: 'gym-subtab' },
            'instrument': { mainTab: 'vehicle-tab' , subTab: 'instrument-subtab' },
            'instruments': { mainTab: 'vehicle-tab' , subTab: 'instrument-subtab' },
            'plant': { mainTab: 'vehicle-tab' , subTab: 'plant-subtab' },
            'plants': { mainTab: 'vehicle-tab' , subTab: 'plant-subtab' },
            'inventory': { mainTab: 'vehicle-tab' , subTab: 'inventory-subtab' },
            'battery': { mainTab: 'vehicle-tab' , subTab: 'inventory-subtab' },

        };

        function activateTabs(mainTabId, subTabId) {

        if (mainTabId) {
            const mainTabElement = new bootstrap.Tab(document.getElementById(mainTabId));
            mainTabElement.show();
        }

        if (subTabId) {
            const subTabElement = new bootstrap.Tab(document.getElementById(subTabId));
            subTabElement.show();
        }
    }


        function activateTabBasedOnSearch(searchTerm) {
            const term = searchTerm.toLowerCase().trim();


            if (tabMapping.hasOwnProperty(term)) {
                const tabs = tabMapping[term];


                const mainTabElement = new bootstrap.Tab(document.getElementById(tabs.mainTab));
                mainTabElement.show();


                const subTabElement = new bootstrap.Tab(document.getElementById(tabs.subTab));
                subTabElement.show();
            } else {
                console.log('No matching tab found for the search term.');
            }
        }


        function updateSearchLink() {
            const inputValue = inputField.value.trim();
            const searchURL = "{{ route('booking_search', ['search' => '__placeholder__']) }}";
            const updatedURL = searchURL.replace('__placeholder__', encodeURIComponent(inputValue));

            searchLink.setAttribute('href', updatedURL);


            activateTabBasedOnSearch(inputValue);
        }


     searchLink.addEventListener('click', function (event) {
        event.preventDefault();
        updateSearchLink();

    });



    </script>
<script>

    function highlightAndShowInTab(searchTerm) {
        const term = searchTerm.toLowerCase().trim();

        const allTabs = document.querySelectorAll('.tab-pane');
        let matchFound = false;


        allTabs.forEach(tab => {
            const itemsInTab = tab.querySelectorAll('.row');

            let subTabMatchFound = false;


            itemsInTab.forEach(item => {
                const bTag = item.querySelector('b');
                if (bTag) {
                    const itemText = bTag.textContent.toLowerCase();

                    if (itemText.includes(term)) {

                        bTag.style.backgroundColor = 'white';
                        bTag.style.color = 'black';
                        item.style.display = 'flex';
                        subTabMatchFound = true;
                        matchFound = true;
                    } else {
                        item.style.display = 'none';
                    }
                }
            });

            if (subTabMatchFound) {
                tab.classList.add('active', 'show');
            } else {
                tab.classList.remove('active', 'show');
            }
        });

        // if (!matchFound) {
        //     alert('Item not found'); // Optionally alert the user if no match is found
        // }
    }


    function searchAndShowAll() {
        const searchInput = document.getElementById('item-search'); // Get the search input element
        const searchTerm = searchInput.value; // Get the search term

        highlightAndShowInTab(searchTerm);
    }


    document.getElementById('search-link').addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the default link behavior
        searchAndShowAll();
    });
</script>


    <script>

        document.addEventListener('DOMContentLoaded', function () {

            var furnitureTab = new bootstrap.Tab(document.querySelector('a[href="#tab-1"]'));
            furnitureTab.show();


            var sofaSubTab = new bootstrap.Tab(document.querySelector('a[href="#subtab-1"]'));
            sofaSubTab.show();
        });
    </script>
</body>

</html>
