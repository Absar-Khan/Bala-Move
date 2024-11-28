<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Old Layout</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

.container {
    width: 100%;
    margin: 20px auto;
    text-align: center;
}

.row {
    display: table;
    width: 100%;
    table-layout: fixed; /* Ensures equal spacing */
}

.logo,
.details-center,
.details-right {
    display: table-cell;
    vertical-align: middle;
}

.logo {
    text-align: left;
    width: 20%; /* Adjust width for logo */
}

.details-center {
    text-align: center;
    width: 60%; /* Center content with more width */
}

.details-right {
    text-align: right;
    width: 20%;
}

b {
    font-size: 12px; /* Labels (e.g., Name, Address, etc.) */
    font-weight: bold;
}

.details-center span,
.details-right span {
    font-size: 10px; /* Details (e.g., XYZ, Location A, etc.) */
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
    font-size: 12px; /* Set font size for headings */
}

.form-row {
    margin: 10px 0;
}

.form-label {
    float: left;
    width: 100px;
    font-size: 10px; /* Labels 14px */
    font-weight: bold; /* Make the label bold */
    margin-right: 10px;
}


.lr-line {
    font-size: 14px; /* For the L.R.No label */
    font-weight: bold; /* Bold for L.R.No */
    overflow: hidden; /* Clears any floats within the container */
    width: 100%; /* Ensure the container takes the full width */
}

.lr-left {
    float: left; /* Floats L.R.No to the left */
}

.lr-right {
    float: right; /* Floats L.R.Date to the right */
}

.lr-number {
    font-size: 10px; /* For the number 3462 */
}

.lr-date {
    font-size: 10px; /* For the L.R.Date */
}

.lr-bottom-border {
    border-bottom: 1px solid black; /* Adds bottom border */
    padding-bottom: 20px; /* Adds spacing below */
}

.form-label1 {
    float: left;
    width: 50px;
    font-size: 10px; /* Labels 14px */
    font-weight: bold; /* Make the label bold */
    margin-right: 10px;
}
.form-label2 {
    float: left;
    /* width: 50px; */
    font-size: 10px; /* Labels 14px */
    font-weight: bold; /* Make the label bold */
    margin-right: 25px;
}

.form-details {
    font-size: 10px; /* Details 12px */
    font-weight: normal; /* Details are not bold */
}

.underline {
    border-bottom: 1px solid black;
}

.insurance-details {
    border-top: 1px solid black;
    padding-top: 5px;
}

td span {
    font-size: 10px; /* Set font size for the text in front of headings */
}

.caution div, .notice div {
    font-size: 10px; /* Set font size for text content in caution and notice sections */
}

/* New class for Caution and Notice */
.caution-text {
    font-size: 10px; /* Font size for paragraph text in Caution and Notice */
}

/* New class for the header */
.caution-header {
    font-size: 14px; /* Font size for the header text */
}

.lr-line {
    font-size: 14px; /* For the L.R.No label */
    font-weight: bold; /* Bold for L.R.No */
    overflow: hidden; /* Clears any floats within the container */
    width: 100%; /* Ensure the container takes the full width */
}

.lr-left {
    float: left; /* Floats L.R.No to the left */
}

.lr-right {
    float: right; /* Floats L.R.Date to the right */
}

.lr-number {
    font-size: 10px; /* For the number 3462 */
}

.lr-date {
    font-size: 10px; /* For the L.R.Date */
}

.lr-bottom-border {
    border-bottom: 1px solid black; /* Adds bottom border */
    padding-bottom: 20px; /* Adds spacing below */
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
            margin-top: 5px;
        }

        .checkbox-label {
            margin-left: 10px;
            font-size: 12px;
        }
        .checkbox-group {
            margin-top: 5px;
        }

        .checkbox-label {
            margin-left: 10px;
            font-size: 12px;
        }

    /* General styling for the outer table */
    .custom-table-pockets {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid black;
    }

    /* Table header and cell styling */
    .custom-table-pockets th, .custom-table-pockets td {
        border: 1px solid black;
        /* padding: 10px; */
        text-align: center;
        vertical-align: top;
    }
    .custom-table-pockets th {
        font-size: 12px; /* Adjust the size as needed */
        font-weight: bold; /* Optional for better emphasis */
    }

    /* Set custom column widths */
        .col-no-of-pockets {
            width: 10%; /* Adjust width as needed */
        }

        .col-goods-description {
            width: 35%; /* Adjust width as needed */
        }

        .col-weight {
            width: 15%; /* Adjust width as needed */
        }

        .col-details {
            width: 20%; /* Adjust width as needed */
        }

        .col-amount {
            width: 20%; /* Adjust width as needed */
        }



    /* Styling for the nested table */
    .nested-table-pockets, .details-table-pockets {
        width: 100%;
        border-collapse: separate; /* Ensures separate borders */
        border-spacing: 0; /* No spacing between cells */
        border: none;
        outline: none;
    }

    .nested-table-pockets th, .nested-table-pockets td,
    .details-table-pockets th, .details-table-pockets td {
        border: 1px solid black; /* Adds internal borders */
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
            width: 20%; /* Adjust width as needed */
            border-right: none !important;
        }

        .col-invoice-number {
            width: 20%; /* Adjust width as needed */
            border-right: none;
        }

        .col-datee {
            width: 20%; /* Adjust width as needed */
            border-right: none;
        }

        .col-totall {
            width: 40%; /* Adjust width as needed */
        }
        .custom-table-invoices td:nth-child(1),
        .custom-table-invoices th:nth-child(1),
        .custom-table-invoices td:nth-child(2),
        .custom-table-invoices th:nth-child(2),
        .custom-table-invoices td:nth-child(3),
        .custom-table-invoices th:nth-child(3) {
            border: none; /* Completely remove the border */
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
    <div class="container">
        <div class="row">
            <!-- Logo -->
            <div class="logo">
                <img src="logo.png" alt="Logo" width="50" height="50">
            </div>

            <!-- Center Details -->
            <div class="details-center">
                <b>Name:</b>&nbsp;<span>XYZ</span><br>
                <b>Address:</b>&nbsp;<span>Location A</span><br>
                <b>Contact No:</b>&nbsp;<span>9876543210</span>
            </div>

            <!-- Right Details -->
            <div class="details-right">
                <b>Email:</b>&nbsp;<span>info@example.com</span><br>
                <b>Website:</b>&nbsp;<span>www.example.com</span><br>
                <b>GST No:</b>&nbsp;<span>1234567890</span>
            </div>
        </div>
    </div>

    <table class="first-row">
        <tr>
            <td class="left-col">
                <div class="caution">
                    <div class="header caution-header">Caution</div>
                    <p class="caution-text">This consignment will not be detained, diverted, re-routed or re-booked without consignee banks written permission. Will be delivered at the destination.</p>
                </div>
                <div class="notice">
                    <div class="header caution-header">Notice</div>
                    <p class="caution-text">The consignment under this lorry receipt shall be stored at the destination under the transport operator's control and delivered only to the consignee or their order as named. Delivery to others requires written authorization from the consignee.</p>
                </div>
            </td>
            <td class="center-col">
                <div class="lr-line lr-bottom-border">
                    <span class="lr-left">L.R.No : <span class="lr-number"><u>3462</u></span></span>
                    <span class="lr-right">L.R.Date : <span class="lr-date"><u>03-4-2024</u></span></span>
                </div>

                <div class="form-row">
                    <span class="form-label">From:</span>
                    <span class="form-details">Location A</span>
                </div>
                <div class="form-row">
                    <span class="form-label">To:</span>
                    <span class="form-details">Location B</span>
                </div>
                <div class="form-row">
                    <span class="form-label">Vehicle No:</span>
                    <span class="form-details">AB-123-CD</span>
                </div>
                <div class="form-row">
                    <span class="form-label">Mobile No:</span>
                    <span class="form-details">9876543210</span>
                </div>
            </td>
            <td class="right-col">
                <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: 9px;"> &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; AT OWNER'S RISK &nbsp;&nbsp;&nbsp;</div>
                <div class="insurance-details">
                    <!-- <div class="header" style="font-size: 11px; font-weight: normal;">Insurance</div> -->
                    <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: 9px;"> &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Insurance &nbsp;&nbsp;</div>

                    <div class="form-row">
                        <span class="form-label1" style="font-size: 10px; font-weight: bold;">Company:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">XYZ Insurance</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label1" style="font-size: 10px; font-weight: bold;">Policy No:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">INS-98765</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label1" style="font-size: 10px; font-weight: bold;">Date:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">15-Nov-2024</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label1" style="font-size: 10px; font-weight: bold;">Amount:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">₹5,000</span>
                    </div>
                </div>
            </td>

        </tr>
    </table>
    <table class="second-row">
        <tr>
            <td class="left-side-col">
                    <div class="form-row">
                        <span class="form-label2" style="font-size: 10px; font-weight: bold;">Consignor's Name:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">XYZ Insurance</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label2" style="font-size: 10px; font-weight: bold;">Address:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">INS-98765</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label2" style="font-size: 10px; font-weight: bold;">GST:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">15-Nov-2024</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label2" style="font-size: 10px; font-weight: bold;">Mobile:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">₹5,000</span>
                    </div>
            </td>
            
            <td class="right-side-col">
                <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: 9px;"> &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; GST Payable By &nbsp;&nbsp;&nbsp;</div>
                <div class="insurance-details">
                    <!-- <div class="header" style="font-size: 11px; font-weight: normal;">Insurance</div> -->

                    <div class="checkbox-group">
                        <input type="checkbox" id="consignor" name="gst_payable" checked>
                        <label class="checkbox-label" for="consignor">Consignor</label>
                        <input type="checkbox" id="consignee" name="gst_payable">
                        <label class="checkbox-label" for="consignee">Consignee</label>
                    </div>
                </div>
            </td>

        </tr>
    </table>

    <table class="second-row">
        <tr>
            <td class="left-side-col">
                    <div class="form-row">
                        <span class="form-label2" style="font-size: 10px; font-weight: bold;">Consignee's Name:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">XYZ Insurance</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label2" style="font-size: 10px; font-weight: bold;">Address:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">INS-98765</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label2" style="font-size: 10px; font-weight: bold;">GST:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">15-Nov-2024</span>
                    </div>
                    <div class="form-row">
                        <span class="form-label2" style="font-size: 10px; font-weight: bold;">Mobile:</span>
                        <span class="underline" style="font-size: 10px; font-weight: normal;">₹5,000</span>
                    </div>
            </td>
            
            <td class="right-side-col">
                <!-- schedule -->
                <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: 9px;"> &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Schedule of Demurrage Charges:  &nbsp;&nbsp;&nbsp;</div>
                <div class="insurance-details">
                    <!-- <div class="header" style="font-size: 11px; font-weight: normal;">Insurance</div> -->

                    <div class="form-row">
                        <span class="" style="font-size: 10px; font-weight: normal;">Demurrage chargeable after ss
                        </span>
                        <span class="form-label3 underline" style="font-size: 10px; font-weight: bold;">7</span>
                    </div>
                    <div class="form-row">
                        <span class="" style="font-size: 10px; font-weight: normal;">days from L.R. Date Rs
                        </span>
                        <span class="form-label3 underline" style="font-size: 10px; font-weight: bold;">200</span> <br>
                        <span class="" style="font-size: 10px; font-weight: normal;">/day. Local transportation & handling charges extra.
                        </span>
                    </div>
                    
                    
                </div>
                <!-- schedule -->
                <div class="caution-header" style="font-size: 10px; font-weight: bold; padding-bottom: px;"> &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; GST Payable By &nbsp;&nbsp;&nbsp;</div>
                <div class="insurance-details">
                    <!-- <div class="header" style="font-size: 11px; font-weight: normal;">Insurance</div> -->

                    <div class="checkbox-group">
                        <input type="checkbox" id="consignor" name="gst_payable" checked>
                        <label class="checkbox-label" for="consignor">Consignor</label>
                        <input type="checkbox" id="consignee" name="gst_payable">
                        <label class="checkbox-label" for="consignee">Consignee</label>
                    </div>
                </div>
            </td>

        </tr>
    </table>


    <table class="custom-table-pockets">
        <!-- Header Row -->
        <tr>
            <th class="col-no-of-pockets">No of Pockets</th>
            <th class="col-goods-description">Goods Description (Said to Contain)</th>
            <th class="col-weight">Weight</th>
            <th class="col-details">Details</th>
            <th class="col-amount">Amount</th>
        </tr>
        
        <!-- Content Row -->
        <tr>
            <td style="font-size: 10.5px;">5</td>
            <td style="font-size: 10.5px;">This consignment will not be detained, diverted, re-routed, or re-booked without consignee 
                bank's written permission. Will be delivered at the destination.
            </td>
            <!-- Third Column with Nested Table -->
            <td>
            <table class="nested-table-pockets" style="border-collapse: collapse; width: 100%;">
                <!-- Nested Table Header -->
                <tr style="border-bottom: 1px solid lightgray;">
                    <th style="border-right: 1px solid black; padding: 5px;">Actual</th>
                    <th style="padding: 5px;">Charged</th>
                </tr>
                <!-- Nested Table Content Row -->
                <tr>
                    <td style="border-right: 1px solid black; padding: 5px; font-size: 10.5px;">20</td>
                    <td style="padding: 5px; font-size: 10.5px;">20</td>
                </tr>
            </table>
        </tr>
        

            <!-- "Details" Column with 6 Rows -->
            <td>
    <table class="" style="width: 100%; border-collapse: collapse;">
        <tr><td style="font-size: 10.5px; border: 1px solid black; padding: 5px;">Freight:</td></tr>
        <tr><td style="font-size: 10.5px; border: 1px solid black; padding: 5px;">Loading:</td></tr>
        <tr><td style="font-size: 10.5px; border: 1px solid black; padding: 5px;">Unloading:</td></tr>
        <tr><td style="font-size: 10.5px; border: 1px solid black; padding: 5px;">Packing:</td></tr>
        <tr><td style="font-size: 10.5px; border: 1px solid black; padding: 5px;">GST:</td></tr>
        <tr><td style="font-size: 10.5px; border: 1px solid black; padding: 5px;">Others:</td></tr>
    </table>
</td>
<td>
    <table class="" style="width: 100%; border-collapse: collapse;">
        <tr><td style="border: 1px solid black; padding: 5px;"></td></tr>
        <tr><td style="border: 1px solid black; padding: 5px;"></td></tr>
        <tr><td style="border: 1px solid black; padding: 5px;"></td></tr>
        <tr><td style="border: 1px solid black; padding: 5px;"></td></tr>
        <tr><td style="border: 1px solid black; padding: 5px;"></td></tr>
        <tr><td style="border: 1px solid black; padding: 5px;"></td></tr>
    </table>
</td>
        </tr>
    </table>

    <table class="custom-table-invoices">
        <tr>
            <th class="col-goods-values" style="border-bottom: none;">Goods Values</th>
            <th class="col-invoice-number">Invoice Number</th>
            <th class="col-datee">Date</th>
            <th class="col-totall" style="text-align: left;">Total</th>
        </tr>
        <tr>
            <td class="col-goods-values">5</td>
            <td class="col-invoice-number">67543</td>
            <td class="col-datee">04-03-2000</td>
            <td class="col-totall" style="text-align: left;">340282</td>
        </tr>
    </table>


</body>
</html>