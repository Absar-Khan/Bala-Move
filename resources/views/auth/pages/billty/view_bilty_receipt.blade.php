@php
    use App\Constants\Constants;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($type) }} Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .headertitle {
            text-align: center;
            font-size: 14px;
            background-color: #ED1C24;
            color: #fff;

        }

        .header {
            text-align: center;
            /* font-weight: bold; */
            font-size: 14px;
        }

        .center {
            text-align: center;
        }

        .firstrow {
            padding-top: 30px;

            border: none !important;
        }

        .firstrow td {
            padding-top: 30px;

            border: none !important;
        }

        .breakheight {
            padding-top: 5px;
            padding-bottom: 5px;
            display: flex;
        }

        .breakheight strong {
            width: 18%;
        }

        .breakheight div {
            padding-left: 5px;
            width: 70%;
            border-bottom: 1px solid black;
        }


        .innertable {
            border: none;

            height: 200px;
        }

        .innertablee {


            height: 200px;
        }

        .innertable tr td {


            border: none !important;
            padding-left: 10px;

        }

        td {

            padding-top: 0px;

            padding-bottom: 0px;
        }

        .innertable th {


            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
        }

        .numberlines {
            position: relative;

        }

        .numberlines span {

            border-bottom: 2px solid black;
        }


        .secondtable {
            margin-top: 30px;
        }


        .charges {
            display: flex;
            flex-wrap: wrap;
            line-height: 28px;
        }

        .charges div {
            width: 60px;
            text-align: center;
            border-bottom: 2px solid black;
        }
    </style>
</head>

<body>
    <table class="firstrow">
        <!-- Header -->
        <tr>
            <td colspan="2" class="center" style="width: 20%;">
                <img src="{{ $data?->booking?->company?->user->profile() }}" alt="Logo"
                    style="width: auto; height: auto; max-width: 100%; max-height: 100%;">
            </td>
            <td colspan="6" class="header" style="width: 50%;">

                <strong> Name : </strong> {{ $data?->booking?->name }} <br> <br>
                <strong>Address : </strong>{{ $data?->booking?->company?->address }}<br> <br>
                <strong>Contact No : </strong>{{ $data?->booking?->mobile_number }}<br>
                <br>
                <b>Email:</b>&nbsp;<span>{{auth()->user()?->company?->email}}</span>
                <br>


            </td>
            <td colspan="2" style="width: 30%;">

                <strong> Email:</strong> {{ $data?->booking?->company?->email }}
                <br> <br>
                <strong>Website:</strong> {{ $data?->booking?->company?->domain }}
                <br> <br>
                <strong>GST No:</strong> {{ $data?->consignor_gst }}
            </td>
        </tr>

    </table>
    <table class="secondtable">

        <tr>
            <td>
                <table>
                    <thead>
                        <tr style="">
                            <td colspan="3" class="headertitle"
                                style=" border-top: none; padding-top: 5px; padding-bottom: 6px;
                    border-left: none;
                    border-right: none;">
                                <strong> </strong>{{ Str::ucfirst($billty) ?? '' }} Copy</strong>
                            </td>
                        </tr>
                    </thead>
                    <tr>
                        <td rowspan="3" style="width: 25%; text-align: center;">
                            <table class="innertable">
                                <thead>
                                    <tr>



                                        <th style=" text-align: left; padding-left: 10px;">

                                            <h3 style="margin-bottom: 5px;"> Caution </h3>

                                            <span style="font-weight: lighter;">
                                                This consignment will not be detained, diverted, re-routed
                                                or re-booked without consignee banks written permission Will be
                                                delivered at the destination
                                            </span>


                                        </th>

                                    </tr>
                                    <tr style="">
                                        <th rowspan="2"
                                            style="border-bottom: none !important; text-align: left; padding-left: 10px;">


                                            <h3 style="margin-bottom: 5px;">Notice </h3>

                                            <span style="font-weight: lighter;">
                                                The consignment under this lorry receipt shall be stored at the
                                                destination under the transport operator's control and delivered only
                                                to the consignee or their order as named. Delivery to others requires
                                                written authorization from the consignee.

                                            </span>
                                        </th>

                                    </tr>
                                </thead>

                            </table>
                            <!-- <div>CAUTION</div>
                        <br>
                        <div>NOTICE</div> -->
                        </td>

                    </tr>
                    <tr class="double-row">


                        <td style="width: 45%;  ">
                            <table class="innertable">
                                <thead>
                                    <tr class="numberlines">
                                        <th>L.R.No : <span style="font-weight: lighter;">{{ $data?->lr_number }}</span>
                                        </th>
                                        <th>L.R.Date <span style="font-weight: lighter;">{{ $data?->lr_date }}</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="2">


                                            <div class="breakheight">
                                                <strong>From:</strong> {{ $data?->from_location }}
                                            </div>

                                            <div class="breakheight">
                                                <strong>To:</strong>{{ $data?->to_location }}
                                            </div>

                                            <div class="breakheight">
                                                <strong>Vehicle No:</strong>{{ $data?->vehicle_number }}
                                            </div>
                                            <div class="breakheight">
                                                <strong>Mobile No:</strong>{{ $data?->mobile_number }}
                                            </div>




                                        </td>

                                    </tr>

                                </tbody>
                            </table>
                        </td>
                        <td style="width: 30%;  ">
                            <table class="innertable">
                                <thead>
                                    <tr class="numberlines">
                                        <th>AT {{ $data?->risk_carrier }} RISK
                                        </th>

                                    </tr>
                                    <tr class="numberlines">
                                        <th>Insurance
                                        </th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="2">


                                            <div class="breakheight">
                                                <strong>Company:</strong>
                                                <div>
                                                    {{ $data?->insurance_company }}
                                                </div>
                                            </div>

                                            <div class="breakheight">
                                                <strong>Policy No:</strong>

                                                <div>
                                                    {{ $data?->policy_number }}
                                                </div>
                                            </div>

                                            <div class="breakheight">
                                                <strong>Date:</strong>

                                                <div>
                                                    {{ $data?->policy_date }}
                                                </div>
                                            </div>

                                            <div class="breakheight">
                                                <strong>Amount:</strong>

                                                <div>
                                                    {{ $data?->insurance_amount }}
                                                </div>
                                            </div>





                                        </td>

                                    </tr>

                                </tbody>
                            </table>
                        </td>


                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table>


                    <tr class="double-row">


                        <td style="width: 70%;  ">

                            <table class="innertable " style="height: 100% !important;">

                                <tbody>
                                    <tr>
                                        <td colspan="2">


                                            <div class="breakheight" style="padding-top: 10px;">
                                                <strong> Consignor's Name:</strong>
                                                <div>
                                                    {{ $data?->booking?->user?->name }}
                                                </div>
                                            </div>

                                            <div class="breakheight" style="padding-top: 10px;">
                                                <strong>Address:</strong>

                                                <div>
                                                    {{ $data?->consignor_address }}
                                                </div>
                                            </div>


                                            <div
                                                style="display: flex;  justify-content: space-between; padding-top: 10px;">
                                                <div class="breakheight" style="width: 50%;">
                                                    <strong>GST:</strong>
                                                    <div>
                                                        {{ $data?->consignor_gst }}
                                                    </div>
                                                </div>

                                                <div class="breakheight" style="width: 50%;">
                                                    <strong>Mobile:</strong>

                                                    <div>
                                                        {{ $data?->consignor_mobile }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="width: 30%;  ">
                            <table class="innertable" style="height: 100%;">
                                <thead>
                                    <tr class="numberlines">
                                        <th>GST Payable By
                                        </th>

                                    </tr>

                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="2">


                                            <div class="breakheight">
                                                <div style="border-bottom: none;">
                                                    <input type="checkbox" id="demoCheckbox" checked name="checkbox"
                                                        value="1"
                                                        {{ $data?->gst_payable == 'consignor' ? 'checked' : '' }}>
                                                    <label for="demoCheckbox">Consignor</label>

                                                </div>
                                                <div style="border-bottom: none;">
                                                    <input type="checkbox" id="demoCheckbox" name="checkbox"
                                                        value="1"
                                                        {{ $data?->gst_payable == 'consignee' ? 'checked' : '' }}>
                                                    <label for="demoCheckbox"> Consignee
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- congignees start  -->
        <tr>
            <td>
                <table>
                    <tr class="double-row">
                        <td style="width: 70%;  ">
                            <table class="innertable " style="height: 100% !important;">
                                <tbody>
                                    <tr>
                                        <td colspan="2">
                                            <div class="breakheight" style="padding-top: 10px;">
                                                <strong> Consignee's Name:</strong>
                                                <div>
                                                    {{ $data?->consignee_name }}
                                                </div>
                                            </div>
                                            <div class="breakheight" style="padding-top: 10px;">
                                                <strong>Address:</strong>

                                                <div>
                                                    {{ $data?->consignee_address }}
                                                </div>
                                            </div>
                                            <div
                                                style="display: flex;  justify-content: space-between; padding-top: 10px;">
                                                <div class="breakheight" style="width: 50%;">
                                                    <strong>GST:</strong>
                                                    <div>
                                                        {{ $data?->consignee_gst }}
                                                    </div>
                                                </div>
                                                <div class="breakheight" style="width: 50%;">
                                                    <strong>Mobile:</strong>
                                                    <div>
                                                        {{ $data?->consignee_mobile }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        <td style="width: 30%;  ">
                            <table class="innertable " style="height: 100%;">
                                <thead>
                                    <tr class="numberlines">
                                        <th>Schedule of Demurrage Charges:
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="2">
                                            <div class="breakheight">
                                                <div class="charges" style="width: 100%;">
                                                    Demurrage chargeable after ss
                                                    <div>
                                                        {{ $data?->halting_amount }}
                                                    </div>
                                                    days from L.R. Date Rs<div>
                                                        {{ $data?->halting_per_day }}
                                                    </div>/day.
                                                    Local transportation & handling charges extra.
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="innertable" style="height: 100%;">
                                <thead>
                                    <tr class="numberlines">
                                        <th>Freight
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="2">
                                            <div class="breakheight">
                                                <div style="border-bottom: none;">

                                                    <label for="demoCheckbox">To Pay</label>
                                                    <input type="checkbox" id="demoCheckbox" checked name="checkbox"
                                                        value="1">
                                                </div>
                                                <div style="border-bottom: none;">
                                                    <input type="checkbox" id="demoCheckbox" name="checkbox"
                                                        value="1">
                                                    <label for="demoCheckbox"> To be Paid
                                                    </label>
                                                </div>
                                                <div style="border-bottom: none;">
                                                    <input type="checkbox" id="demoCheckbox" name="checkbox"
                                                        value="1">
                                                    <label for="demoCheckbox">Paid
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- congignees End  -->
        <tr>
            <td>
                <table>
                    <tr class="double-row">
                        <td style="width: 45%;  ">
                            <table class="innertable" style="height: 114px">
                                <thead>
                                    <tr class="">
                                        <th style="width: 20%; border-right: 1px solid black !important;">No of Pockets
                                        </th>
                                        <th style="width: 60%; border-right: 1px solid black !important;">Goods
                                            Description (Said to Contain)</th>
                                        <th style="width: 20%;">Weight</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border-right: 1px solid black !important; ">
                                            {{ $data?->goods_value }}
                                        </td>
                                        <td style="border-right: 1px solid black !important; ">
                                            {{ $data?->note }}
                                        </td>
                                        <td style="border-right: 1px solid black !important; ">
                                            <table class="innertable" style="height: 114px">
                                                <thead>
                                                    <tr class="numberlines">
                                                        <th style="border-right: 1px solid black !important; ">Actual
                                                        </th>
                                                        <th style="  ">Charged</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="border-right: 1px solid black !important; ">
                                                            {{ $data?->actual_weight }}
                                                        </td>
                                                        <td style="  ">
                                                            {{ $data?->charged_weight }}
                                                        </td>

                                                    </tr>


                                                </tbody>
                                            </table>
                                        </td>

                                    </tr>

                                </tbody>
                            </table>
                        </td>
                        <td style="width: 30%;  ">
                            <table class="innertablee" style="height: 150px">
                                <thead>
                                    <tr class="numberlines">
                                        <th style="border-right: 1px solid black !important; ">Details</th>
                                        <th style="border-right: 1px solid black !important; ">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border-right: 1px solid black !important; ">
                                            Freight:
                                        </td>
                                        <td style="border-right: 1px solid black !important; ">
                                            {{ $data?->freight }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border-right: 1px solid black !important; ">
                                            Loading:
                                        </td>
                                        <td style="border-right: 1px solid black !important; ">
                                            {{ $data?->loading }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border-right: 1px solid black !important; ">
                                            Unloading:
                                        </td>
                                        <td style="border-right: 1px solid black !important; ">
                                            {{ $data?->unloading }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border-right: 1px solid black !important; ">
                                            Packing:
                                        </td>
                                        <td style="border-right: 1px solid black !important; ">
                                            {{ $data?->packing }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border-right: 1px solid black !important; ">
                                            GST:
                                        </td>
                                        <td style="border-right: 1px solid black !important; ">
                                            {{ $data?->gst_charge }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border-right: 1px solid black !important; ">
                                            Others:
                                        </td>
                                        <td style="border-right: 1px solid black !important; ">
                                            {{ $data?->other_charges }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table>
                    <tr class="double-row">
                        <td style="width: 45%;  ">
                            <table class="innertable" style="height: 100%; border-bottom: none !important; ">
                                <thead>
                                    <tr class="">
                                        <th style="width: 20%; border-bottom: none !important; ">Goods Values</th>
                                        <th style="width: 20%; border-bottom: none !important; ">Invoice Number</th>
                                        <th style="width: 20%; border-bottom: none !important; ">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="border-bottom: none !important; ">
                                        <td class="center" style="border-bottom: none !important; ">
                                            {{ $data?->goods_value }}
                                        </td>
                                        <td class="center" style="border-bottom: none !important; ">
                                            {{ $data?->invoice_number }}
                                        </td>
                                        <td class="center" style="border-bottom: none !important; ">
                                            {{ $data?->date }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                        @php
                        $Freight = $data?->freight;
                        $loading = $data?->loadind;
                        $unloading = $data?->unloading;
                        $packing = $data?->packing;
                        $gst = $data?->gst_charge;
                        $others = $data?->other_charges;
                        $total = $Freight + $loading + $unloading + $packing + $gst + $others;

                        $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
                        $totalInWords = $formatter->format($total);
                    @endphp
                        <td style="width: 30%;  ">
                            <table class="innertablee " style=" height: 100%;  border: none  !important;">
                                <thead>
                                    <tr class="numberlines" style="text-align: left ;  border: none  !important;">
                                        <th style=" border: none  !important;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr style=" border: none  !important;">
                                        <td style=" border: none  !important;">
                                            <span style="float:right;margin-top:-23px;margin-right:90px;">{{$total}} {{ $totalInWords }} only</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <h4>
        Note :</h4>
    <p>{{ $data?->note }}</p>
        <x-footer />
</body>

</html>
