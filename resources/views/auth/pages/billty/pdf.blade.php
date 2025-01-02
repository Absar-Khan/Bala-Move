<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilty PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .form-row {
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .form-label2,
        .underline {
            font-size: 10px;
            margin: 0;
            padding: 0;
        }



        .underline {
            font-weight: normal;
        }

        .container {
            width: 100%;
            margin: 0px auto;
            text-align: center;
        }

        .row {
            display: table;
            width: 100%;
            table-layout: fixed;
            /* Ensures equal spacing */
        }

        .logo,
        .details-center,
        .details-right {
            display: table-cell;
            vertical-align: middle;
        }

        .logo {
            text-align: left;
            width: 20%;
            /* Adjust width for logo */
        }

        .details-center {
            text-align: center;
            width: 60%;
            /* Center content with more width */
        }

        .details-right {
            text-align: right;
            width: 20%;
        }

        b {
            font-size: 12px;
            /* Labels (e.g., Name, Address, etc.) */
            font-weight: bold;
        }

        .details-center span,
        .details-right span {
            font-size: 10px;
            /* Details (e.g., XYZ, Location A, etc.) */
        }

        .first-row {
            width: 100%;
            border-collapse: collapse;
        }

        .second-row {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            border: 1px solid black;
            vertical-align: top;
            padding: 5px;
        }

        .left-col {
            width: 25%;
        }

        .center-col {
            width: 45%;
        }

        .right-col {
            width: 30%;
        }

        .left-side-col {
            width: 70%;
        }

        .right-side-col {
            width: 30%;
        }

        .caution {
            border-bottom: 1px solid black;
            padding: 5px;
        }

        .notice {
            padding: 5px;
        }

        .header {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 12px;
            /* Set font size for headings */
        }

        .headertitle {
            text-align: center;
            font-size: 14px;
            background-color: #ED1C24;
            color: #fff;

        }

        .form-row {
            margin: 10px 0;
        }

        .form-label {
            float: left;
            width: 100px;
            font-size: 10px;
            /* Labels 14px */
            font-weight: bold;
            /* Make the label bold */
            margin-right: 10px;
            margin-top: 5px;
        }


        .lr-line {
            font-size: 14px;
            /* For the L.R.No label */
            font-weight: bold;
            /* Bold for L.R.No */
            overflow: hidden;
            /* Clears any floats within the container */
            width: 100%;
            /* Ensure the container takes the full width */
        }

        .lr-left {
            float: left;
            /* Floats L.R.No to the left */
        }

        .lr-right {
            float: right;
            /* Floats L.R.Date to the right */
        }

        .lr-number {
            font-size: 10px;
            /* For the number 3462 */
        }

        .lr-date {
            font-size: 10px;
            /* For the L.R.Date */
        }

        .lr-bottom-border {
            border-bottom: 1px solid black;
            /* Adds bottom border */
            padding-bottom: 20px;
            /* Adds spacing below */
        }

        .form-label1 {
            /* float: left; */
            width: 60px;
            font-size: 10px;
            font-weight: bold;
            /* margin-right: 5px; */
            margin-top: 5px;
            /* margin:0;
    padding:0; */
        }

        .form-label2 {
            /* float: left; */
            /* width: 50px; */
            font-size: 10px;
            /* Labels 14px */
            font-weight: bold;
            /* Make the label bold */
            /* margin-right: 25px; */
        }

        .form-details {
            font-size: 10px;
            /* Details 12px */
        }

        .underline {
            border-bottom: 1px solid black;
        }

        .insurance-details {
            border-top: 1px solid black;
            padding-top: 5px;
        }

        td span {
            font-size: 10px;
            /* Set font size for the text in front of headings */
        }

        .caution div,
        .notice div {
            font-size: 10px;
            /* Set font size for text content in caution and notice sections */
        }

        /* New class for Caution and Notice */
        .caution-text {
            font-size: 10px;
            /* Font size for paragraph text in Caution and Notice */
        }

        /* New class for the header */
        .caution-header {
            font-size: 14px;
            /* Font size for the header text */
        }

        .lr-line {
            font-size: 14px;
            /* For the L.R.No label */
            font-weight: bold;
            /* Bold for L.R.No */
            overflow: hidden;
            /* Clears any floats within the container */
            width: 100%;
            /* Ensure the container takes the full width */
        }

        .lr-left {
            float: left;
            /* Floats L.R.No to the left */
        }

        .lr-right {
            float: right;
            /* Floats L.R.Date to the right */
        }

        .lr-number {
            font-size: 10px;
            /* For the number 3462 */
        }

        .lr-date {
            font-size: 10px;
            /* For the L.R.Date */
        }

        .lr-bottom-border {
            border-bottom: 1px solid black;
            /* Adds bottom border */
            padding-bottom: 20px;
            /* Adds spacing below */
        }

        /* Add these new styles for the consignor section */
        .consignor-section {
            width: 100%;
            border: 1px solid black;
            margin-top: 10px;
            padding: 5px;
            text-align: left;
        }

        .consignor-row {
            margin: 5px 0;
            clear: both;
        }

        .consignor-label {
            float: left;
            width: 120px;
            font-weight: bold;
            font-size: 12px;
        }

        .consignor-value {
            margin-left: 120px;
            border-bottom: 1px solid black;
            font-size: 12px;
        }

        .gst-section {
            float: right;
            width: 300px;
            text-align: right;
            margin-top: -100px;
        }

        .gst-label {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .checkbox-group {
            /* margin-top: 5px; */
            text-align: center;
            padding: 0;
            margin: 0;
        }

        .checkbox-group input,
        .checkbox-group label {
            display: inline-block;
            vertical-align: middle;
            /* margin: 0 10px;  */
        }

        .checkbox-label {
            /* margin-left: 5px; */
            font-size: 10px;
        }


        /* General styling for the outer table */
        .custom-table-pockets {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid black;
        }

        /* Table header and cell styling */
        .custom-table-pockets th,
        .custom-table-pockets td {
            border: 1px solid black;
            /* padding: 10px; */
            text-align: center;
            vertical-align: top;
        }

        .custom-table-pockets th {
            font-size: 12px;
            /* Adjust the size as needed */
            font-weight: bold;
            /* Optional for better emphasis */
        }

        /* Set custom column widths */
        .col-no-of-pockets {
            width: 10%;
            /* Adjust width as needed */
        }

        .col-goods-description {
            width: 35%;
            /* Adjust width as needed */
        }

        .col-weight {
            width: 15%;
            /* Adjust width as needed */
        }

        .col-details {
            width: 20%;
            /* Adjust width as needed */
        }

        .col-amount {
            width: 20%;
            /* Adjust width as needed */
        }



        /* Styling for the nested table */
        .nested-table-pockets,
        .details-table-pockets {
            width: 100%;
            border-collapse: separate;
            /* Ensures separate borders */
            border-spacing: 0;
            /* No spacing between cells */
            border: none;
            outline: none;
        }

        .nested-table-pockets th,
        .nested-table-pockets td,
        .details-table-pockets th,
        .details-table-pockets td {
            border: 1px solid black;
            /* Adds internal borders */
            /* padding: 5px; */
            text-align: left;
            /* Aligns text to the left for details */
        }

        /* General styling for the table */
        .custom-table-invoices {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid black;
        }

        /* Styling for table headers */
        .custom-table-invoices th {
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            border: 1px solid black;
        }

        /* Styling for table cells */
        .custom-table-invoices td {
            font-size: 10px;
            text-align: center;
            border: 1px solid black;
            padding: 5px;
        }

        /* Custom widths for each column */
        .col-goods-values {
            width: 20%;
            /* Adjust width as needed */
            border-right: none !important;
        }

        .col-invoice-number {
            width: 20%;
            /* Adjust width as needed */
            border-right: none;
        }

        .col-datee {
            width: 20%;
            /* Adjust width as needed */
            border-right: none;
        }

        .col-totall {
            width: 40%;
            /* Adjust width as needed */
        }

        .custom-table-invoices td:nth-child(1),
        .custom-table-invoices th:nth-child(1),
        .custom-table-invoices td:nth-child(2),
        .custom-table-invoices th:nth-child(2),
        .custom-table-invoices td:nth-child(3),
        .custom-table-invoices th:nth-child(3) {
            border: none;
            /* Completely remove the border */
        }

        /* Keep the last column with a border */
        .custom-table-invoices td:nth-child(4),
        .custom-table-invoices th:nth-child(4) {
            border: 1px solid black;
            border-bottom: none;
        }
    </style>
</head>

<body>
    @php
        if ($data) {
            $logoBase64 = null;
            $logoPath = $data?->booking?->company?->user->profile();

            if (filter_var($logoPath, FILTER_VALIDATE_URL)) {
                try {
                    $logoContent = file_get_contents($logoPath); // Fetch the content from the URL
                    $logoBase64 = 'data:image/png;base64,' . base64_encode($logoContent); // Encode it as Base64
                } catch (\Exception $e) {
                    $logoBase64 = null; // Handle the case where the URL is not accessible
                }
            } else {
                $logoBase64 = null; // Handle invalid URL
            }
        }
    @endphp
    <div class="container" style="margin-bottom:10px;">
        <div class="row">
            <!-- Logo -->
            <div class="logo">
                <img src="{{ $logoBase64 }}" alt="Logo"
                    style="width: auto; height: auto; max-width: 100%; max-height: 100%;">
            </div>

            <!-- Center Details -->
            <div class="details-center">
                <strong>&nbsp;<span>{{ $data?->booking?->company->name }}</span></strong><br>
                <b>Address:</b>&nbsp;<span>{{ json_decode($data?->booking?->company?->address)[0] ?? '-' }}</span><br>
                <b>Contact No:</b>&nbsp;<span>{{ json_decode($data?->booking?->company?->ph_no)[0] ?? '-' }}</span><br>
                <b>Email:</b>&nbsp;<span>{{ auth()->user()?->company?->email }}</span>
            </div>

            <!-- Right Details -->
            <div class="details-right">
                <b>Email:</b>&nbsp;<span>{{ $data?->booking?->company?->email }}</span><br>
                <b>Website:</b>&nbsp;<span>{{ $data?->booking?->company?->domain }}</span><br>
                <b>GST No:</b>&nbsp;<span>{{ $data?->consignor_gst }}</span>
            </div>
        </div>
    </div>

    <table class="first-row">
        <thead>
            <tr style="">
                <td colspan="3" class="headertitle"
                    style=" border-top: none; padding-top: 5px; padding-bottom: 6px;
                    border-left: none;
                    border-right: none;">
                    <strong> </strong>{{ Str::ucfirst($type) ?? '' }} Copy</strong>
                </td>
            </tr>
        </thead>
        <tr>
            <td class="left-col">
                <div class="caution">
                    <div class="header caution-header">Caution</div>
                    <p class="caution-text">This consignment will not be detained, diverted, re-routed or re-booked
                        without consignee banks written permission. Will be delivered at the destination.</p>
                </div>
                <div class="notice">
                    <div class="header caution-header">Notice</div>
                    <p class="caution-text">The consignment under this lorry receipt shall be stored at the destination
                        under the transport operator's control and delivered rupees to the consignee or their order as
                        named. Delivery to others requires written authorization from the consignee.</p>
                </div>
            </td>
            <td class="center-col">
                <div class="lr-line lr-bottom-border">
                    <span class="lr-left">L.R.No : <span class="lr-number"><u>{{ $data?->lr_number }}</u></span></span>
                    <span class="lr-right">L.R.Date : <span class="lr-date"><u>{{ $data?->lr_date }}</u></span></span>
                </div>

                <div class="form-row">
                    <span class="form-label">From:</span>
                    <span class="form-details">{{ $data?->from_location }}</span>
                </div>
                <div class="form-row">
                    <span class="form-label">To:</span>
                    <span class="form-details">{{ $data?->to_location }}</span>
                </div>
                <div class="form-row">
                    <span class="form-label">Vehicle No:</span>
                    <span class="form-details">{{ $data?->vehicle_number }}</span>
                </div>
                <div class="form-row">
                    <span class="form-label">Mobile No:</span>
                    <span class="form-details">{{ $data?->mobile_number }}</span>
                </div>
            </td>
            <td class="right-col">
                <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: 9px;">
                    &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; AT
                    {{ $data?->risk_carrier }} RISK &nbsp;&nbsp;&nbsp;</div>
                <div class="insurance-details">
                    <!-- <div class="header" style="font-size: 11px; font-weight: normal;">Insurance</div> -->
                    <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: 9px;">
                        &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Insurance &nbsp;&nbsp;</div>

                    <div class="form-row" style="overflow: hidden; width: 100%;">
                        <span class="form-label1"
                            style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                            Company:
                        </span>
                        <span class="underline"
                            style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 60px);">
                            {{ $data?->insurance_company }}
                        </span>
                    </div>
                    <div class="form-row" style="overflow: hidden; width: 100%;">
                        <span class="form-label1"
                            style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                            Policy No:
                        </span>
                        <span class="underline"
                            style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 70px);">
                            {{ $data?->policy_number }}
                        </span>
                    </div>
                    <div class="form-row" style="overflow: hidden; width: 100%;">
                        <span class="form-label1"
                            style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                            Date:
                        </span>
                        <span class="underline"
                            style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 40px);">
                            {{ $data?->policy_date }}
                        </span>
                    </div>
                    <div class="form-row" style="overflow: hidden; width: 100%;">
                        <span class="form-label1"
                            style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                            Amount:
                        </span>
                        <span class="underline"
                            style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 50px);">
                            {{ $data?->insurance_amount }}
                        </span>
                    </div>

                </div>
            </td>

        </tr>
    </table>
    <table class="second-row">

        <tr>
            <td class="left-side-col">
                <div class="form-row" style="overflow: hidden; width: 100%;">
                    <span class="form-label2"
                        style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                        Consignor's Name:
                    </span>
                    <span class="underline"
                        style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 80px);">
                        {{ $data?->booking?->company?->user?->name }}
                    </span>
                </div>

                <div class="form-row" style="overflow: hidden; width: 100%;">
                    <span class="form-label2"
                        style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                        Address:
                    </span>
                    <span class="underline"
                        style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 60px);">
                        {{ $data?->consignor_address }}
                    </span>
                </div>
                <div class="form-row" style="overflow: hidden; width: 100%;">
                    <span class="form-label2"
                        style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                        GST:
                    </span>
                    <span class="underline"
                        style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 40px);">
                        {{ $data?->consignor_gst }}
                    </span>
                </div>
                <div class="form-row" style="overflow: hidden; width: 100%;">
                    <span class="form-label2"
                        style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                        Mobile:
                    </span>
                    <span class="underline"
                        style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 50px);">
                        {{ $data?->consignor_mobile }}
                    </span>
                </div>

            </td>

            <td class="right-side-col">
                <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: 9px;">
                    &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; GST Payable By
                    &nbsp;&nbsp;&nbsp;</div>
                <div class="insurance-details">
                    <!-- <div class="header" style="font-size: 11px; font-weight: normal;">Insurance</div> -->

                    <div class="checkbox-group">
                        <input type="checkbox" id="consignor" name="gst_payable"
                            {{ $data?->gst_payable == 'consignor' ? 'checked' : '' }}>
                        <label class="checkbox-label" for="consignor">Consignor</label>
                        <input type="checkbox" id="consignee" name="gst_payable"
                            {{ $data?->gst_payable == 'consignee' ? 'checked' : '' }}>
                        <label class="checkbox-label" for="consignee">Consignee</label>
                    </div>
                </div>
            </td>

        </tr>
    </table>

    <table class="second-row">
        <tr>
            <td class="left-side-col">
                <div class="form-row" style="overflow: hidden; width: 100%; margin-top:1.3rem;">
                    <span class="form-label2"
                        style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                        Consignee's Name:
                    </span>
                    <span class="underline"
                        style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 80px);">
                        {{ $data?->consignee_name }}
                    </span>
                </div>

                <div class="form-row" style="overflow: hidden; width: 100%;">
                    <span class="form-label2"
                        style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                        Address:
                    </span>
                    <span class="underline"
                        style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 60px);">
                        {{ $data?->consignee_address }}
                    </span>
                </div>
                <div class="form-row" style="overflow: hidden; width: 100%;">
                    <span class="form-label2"
                        style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                        GST:
                    </span>
                    <span class="underline"
                        style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 40px);">
                        {{ $data?->consignee_gst }}
                    </span>
                </div>
                <div class="form-row" style="overflow: hidden; width: 100%;">
                    <span class="form-label2"
                        style="font-size: 10px; font-weight: bold; float: left; margin-right: 5px;">
                        Mobile:
                    </span>
                    <span class="underline"
                        style="font-size: 10px; font-weight: normal; text-align: justify; display: inline-block; width: calc(100% - 50px);">
                        {{ $data?->consignee_mobile }}
                    </span>
                </div>
            </td>

            <td class="right-side-col">

                <div class="insurance-detailsf">

                    <div class="form-row">
                        <span class="" style="font-size: 10px; font-weight: normal;">Schedule of demurrage
                            charges:- Demurrage chargeable after
                        </span>
                        <span class="form-label3 underline"
                            style="font-size: 10px; font-weight: bold;">{{ $data?->halting_per_day }}</span>
                        {{-- <div class="form-row"> --}}
                        <span>days from L.R. Date Rs</span>

                        <span class="form-label3 underline"
                            style="font-size: 10px; font-weight: bold;">{{ $data?->halting_amount }}</span> <br>
                        <span class="" style="font-size: 10px; font-weight: normal;">per day. Local
                            transportation
                            & handling charges extra.
                        </span>
                        {{-- </div> --}}
                    </div>



                </div>
                <!-- schedule -->
                <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: px;">
                    &nbsp;&nbsp;&nbsp;Freight&nbsp;&nbsp;&nbsp;
                </div>
                <div class="insurance-details">
                    <div class="checkbox-group">
                        <input type="checkbox" id="consignor" name="gst_payable[]" value="{{ $data?->to_pay }}"
                            @if ($data?->to_pay) checked @endif>
                        <label class="checkbox-label" for="consignor">To Pay ({{ $data?->payable_at }})</label>

                        <input type="checkbox" id="consignee" name="gst_payable[]" value="{{ $data?->payable_at }}"
                            @if ($data?->payable_at) checked @endif>
                        <label class="checkbox-label" for="consignee">To be Paid ({{ $data?->paid }})</label>
{{--
                        <input type="checkbox" id="paid" name="gst_payable[]" value="{{ $data?->paid }}"
                            @if ($data?->paid) checked @endif>
                        <label class="checkbox-label" for="paid">Paid ({{ $data?->to_pay }})</label> --}}
                    </div>
                </div>

            </td>

        </tr>
    </table>




    <style>
        .dobl_table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial;
            height: fit-content;
        }

        .dobl_header_cell {
            border: 1px solid black;
            padding: 8px;
            font-weight: bold;
            font-size: 12px;
            width: 10rem;

        }

        .dobl_pockets_cell,
        .dobl_description_cell,
        .dobl_weight_subcell,
        .dobl_details_row,
        .dobl_amount_cell {
            font-size: 10px;
            /* Same font size for specific header-related cells */
        }

        .dobl_table_cell {
            border: 1px solid black;
            padding: 5px;
            font-size: 10px;
            /* Apply 10px font size to regular table cells */
        }

        .dobl_weight_container {
            border: 1px solid black;
        }

        .dobl_weight_subcell {
            border: 1px solid black;
            padding: 8px;
            width: 50%;
            text-align: center;
        }

        .dobl_details_cell {
            width: 25%;
        }

        .dobl_amount_cell {
            width: 15%;
        }

        .dobl_details_row {
            border: 1px solid black;
            padding: 4px 8px;
        }
    </style>

    <table class="dobl_table">
        <tr>
            <td class="dobl_header_cell dobl_pockets_cell" style="width: 5rem;">No of Packages</td>
            <td class="dobl_header_cell dobl_description_cell" style="width:15rem;">Goods Description (Said to
                Contain)</td>
            <td class="dobl_header_cell" colspan="2">Weight</td>
            <td class="dobl_header_cell dobl_details_cell" style="width:7rem;">Details</td>
            <td class="dobl_header_cell dobl_amount_cell" style="width:5rem;">Amount</td>
        </tr>
        <tr>
            <td class="dobl_table_cell" rowspan="5">{{ $data?->goods_value }}</td>
            <td class="dobl_table_cell" style="border-bottom:1px solid white !important;" rowspan="4">
                {{ $data?->goods_description }}</td>
            <td class="dobl_weight_subcell" style="width:3rem;">Actual</td>
            <td class="dobl_weight_subcell">Charged</td>
            <td class="dobl_details_row">Freight:</td>
            <td class="dobl_table_cell"> {{ $data?->freight }}</td>
        </tr>
        <tr>
            <td class="dobl_weight_subcell">{{ $data?->actual_weight . ' ' . $data?->weight_unit }} </td>
            <td class="dobl_weight_subcell">{{ $data?->charged_weight . ' ' . $data?->weight_unit }}</td>
            <td class="dobl_details_row">Loading:</td>
            <td class="dobl_table_cell"> {{ $data?->loading }}</td>
        </tr>
        <tr>
            <td class="dobl_table_cell" style="text-align:center;" colspan="2"><b>Priave Mark</b></td>
            <td class="dobl_details_row">Unloading:</td>
            <td class="dobl_table_cell">{{ $data?->unloading }}</td>
        </tr>
        <tr>
            <td class="dobl_table_cell text-center" colspan="2"
                style="border-bottom: 1px solid white !important;">{{ $data?->private_marks }}</td>
            <td class="dobl_details_row">Packing:</td>
            <td class="dobl_table_cell">{{ $data?->packing }}</td>
        </tr>
        <tr>
            <td class="dobl_table_cell" style="border-top:1px solid white !important;"></td>
            <td class="dobl_table_cell"
                style=" border-top:1px solid white !important; border-right:1px solid white; "></td>
            <td class="dobl_table_cell" style="border-left:1px solid white !important"></td>
            <td class="dobl_details_row">Others:</td>
            <td class="dobl_table_cell">{{ $data?->other_charges }}</td>
        </tr>
        <tr>
            <td class="dobl_table_cell" colspan="4"><b>NOTE:</b>{{ ' ' . $data?->note }}</td>
            <td class="dobl_details_row">GST:</td>
            <td class="dobl_table_cell">{{ $data?->gst_charge }}</td>

        </tr>
    </table>

    <!-- newww -->
    @php

        $Freight = $data?->freight ?? 0;
        $loading = $data?->loading ?? 0;
        $unloading = $data?->unloading ?? 0;
        $packing = $data?->packing ?? 0;
        $gst = $data?->gst_charge ?? 0;
        $others = $data?->other_charges ?? 0;
        $total = $Freight + $loading + $unloading + $packing + $gst + $others;

        $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
        $totalInWords = $formatter->format($total);
    @endphp

    <table class="custom-table-invoices">
        <tr>
            <th class="col-goods-values" style="border-bottom: none;">Goods Values</th>
            <th class="col-invoice-number">Invoice Number</th>
            <th class="col-datee">Date</th>
            <th class="col-totall" style="text-align:left;">Total</th>
        </tr>
        <tr>
            <td class="col-goods-values">{{ $data?->goods_value }} </td>
            <td class="col-invoice-number">{{ $data?->invoice_number }}</td>
            <td class="col-datee"> {{ $data?->date }}</td>
            <td>
                <span style="float:right; margin-top:-20px; margin-right:0px;">
                    {{ $total }}
                    <small style="color: #666;">({{ $totalInWords }} rupees)</small>
                </span>
            </td>
        </tr>



    </table>

    <div class="table-end-content" style="margin-top:0px;">
        <table style="width: 100%; border-collapse: collapse; text-align: center;">
            <tr>
                <td
                    style="width: 200px; height: 10px !important; border: 2px dashed #000000; border-radius: 8px; background-color: #ffffff; ">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <!-- Left Content -->
                        <div style="text-align: left;">
                            <div class="custom-stamp-title"
                                style="font-size: 16px; font-weight: bold; margin-bottom: 10px; color: #333;">
                                Stamp
                            </div>

                        </div>
                        <!-- Right Content -->
                        <div>
                            <img src="path-to-your-image.png" alt="Image"
                                style="width: 30px; height: 30px; margin-left: 10px;">
                        </div>
                    </div>
                </td>
                <td
                    style="width: 200px; height: 10px !important; border: 2px dashed #000000; border-radius: 8px; background-color: #ffffff; padding: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <!-- Left Content -->
                        <div style="text-align: left;">
                            <div class="custom-stamp-title"
                                style="font-size: 16px; font-weight: bold; margin-bottom: 10px; color: #333;">
                                Sign
                            </div>

                        </div>
                        <div>
                            <img src="path-to-your-image.png" alt="Image"
                                style="width: 30px; height: 30px; margin-left: 10px;">
                        </div>
                    </div>
                </td>
            </tr>



        </table>
        <x-footer />
    </div>




</body>

</html>
