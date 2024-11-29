<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 100px;
            border-bottom: 1px solid #ccc;
        }

        .header img {
            width: 50px;
            height: auto;
        }

        .header h1 {
            color: red;
            margin: 5px 0;
            font-size: 22px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 12px;
        }

        .page {
            page-break-after: always;
            padding-top: 120px;/ To avoid overlapping header content /
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        .no-border {
            border: none !important;
        }

        body {
            font-family: Arial, sans-serif;
            /* margin: 20px; */
        }

        .container {
            width: 100%;
            display: table;
            table-layout: fixed;
        }

        .left,
        .right,
        .center {
            display: table-cell;
            vertical-align: top;
        }

        .left {
            width: 20%;
            /* Adjust width for the logo */
            padding-right: 20px;
        }

        .right {
            width: 20%;
            /* Adjust width for the quotation info */
            text-align: right;
        }

        .center {
            width: 60%;
            /* Adjust width for the center content */
            text-align: center;
        }

        /* Style for the logo */
        .logo img {
            max-width: 100%;
            height: auto;
        }

        /* Style for the Quotation Info (right section) */
        .quotation-info {
            font-size: 12px;
            margin-top: 5px;
        }

        /* Style for the central content */
        .central-text {
            font-size: 16px;
            font-weight: bold;
            color: black;
        }

        .company-name {
            color: red;
            font-size: 20px;
            font-weight: bold;
        }

        .address {
            color: black;
            font-size: 10px;
            margin-top: 12px;
            margin-bottom: 10px;
        }

        .contact-info {
            color: red;
            font-size: 12px;
        }

        .email-info {
            color: red;
            font-size: 12px;
        }

        .gst-info {
            color: red;
            font-size: 12px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        th {
            /* background-color: #f2f2f2; */
            font-weight: bold;
        }

        td strong {
            font-weight: bold;
        }

        /* Second Row Background Color */
        tr:nth-child(2) td {
            /* background-color: #f2f2f2; */
        }

        .header {
            text-align: center;
            font-size: 18px;
            color: #E60000;
            margin-bottom: 10px;
        }

        .sub-header {
            text-align: center;
            font-size: 14px;
            margin-top: 0;
        }

        .quotation-info {
            text-align: right;
            font-size: 12px;
            margin-top: 5px;
        }

        .customer-details,
        .charges {
            margin-top: 20px;
        }

        .blank-line {
            display: inline-block;
            width: 200px;
            border-bottom: 1px solid black;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
        }

        /* New Section Styles: Customer Details and Quotation No. */
        .details-container {
            width: 100%;
            display: table;
            margin-top: 20px;
        }

        .details-left,
        .details-right {
            display: table-cell;
            vertical-align: top;
        }

        .details-left {
            width: 50%;
            font-size: 12px;
            font-weight: bold;
        }

        .details-right {
            width: 50%;
            text-align: right;
            font-size: 12px;
            font-weight: bold;
        }

        .term-text {
            color: gray;
            font-weight: normal;
            text-decoration: none;
            /* No underline */
            font-size: 14px;
            /* Font size 14px */
        }

        /* Styling the 'Terms and Conditions' text in bold and black color */
        .bold-black-term-text {
            color: black;
            font-weight: bold;
            font-size: 14px;
            /* Font size 14px */
        }

        .page {
            width: 100%;
            height: 100vh;
            /* Simulate a full page */
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* Vertically center content */
            align-items: center;
            margin: 0 auto;
        }

        /* Simulate page break for PDF or printing */
        .page-break {
            page-break-before: always;
            /* Ensures content starts on a new page */
        }

        /* Unique classes to avoid conflicts */
        .terms-custom-list {
            list-style-type: disc;
            margin: 20px;
            padding: 0;
        }

        .terms-custom-list li {
            margin-bottom: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="page" style="margin-top: 4rem;">

        <!-- New Row for Customer Details and Quotation No. -->
        <div class="details-container" style="margin-bottom: 12px;">
            <!-- Left: Customer Details -->
            <div class="details-left">
                Customer Details
            </div>
            <!-- Right: Quotation No. -->
            <div class="details-right">
                Quotation No.: SAIPM13
            </div>
        </div>

        <table class="firsttt-tablee">
            <!-- First Row: Name and Contact No. -->
            <tr>
                <td><strong>Name:</strong></td>
                <td>R Srinivas</td>
                <td></td>
                <td></td>
            </tr>

            <!-- Second Row: From, To, Date of Shifting, and Contact No. -->
            <tr style="background-color: #f2f2f2;">
                <td><strong>From:</strong></td>
                <td>CBD Belapur</td>
                <td><strong>To:</strong></td>
                <td>Krishnagiri, Tamil Nadu</td>
            </tr>

            <!-- Third Row: Date of Shifting, Contact No., and other details -->
            <tr>
                <td><strong>Date of Shifting:</strong></td>
                <td>2023-07-28</td>
                <td><strong>Contact No.:</strong></td>
                <td>9820172885</td>
            </tr>
        </table>

        <div class="sub-header" style="font-size: 12px; margin-bottom: 12px; margin-top: 12px; text-align: left;">We
            Thank You For Your Enquiry for Packing & Moving of Your Belongings. We Have Pleasure in Quotating Our
            Charges As Follow</div>

        <div class="sub-header"
            style="color: red;
            font-size: 16px;
             margin-bottom: 12px; margin-top: 12px; text-align: center;">
            <strong>ARTICLES DETAILS TO BE PACKING / CARRIED</strong>
        </div>


        <table>
            <tr>
                <th>SR. NO.</th>
                <th>Particular</th>
                <th>Unit</th>
                <th>Charges</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Packing Charges</td>
                <td>0</td>
                <td>40000</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Freight</td>
                <td>0</td>
                <td>Inc</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Loading</td>
                <td>0</td>
                <td>Inc</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Unloading</td>
                <td>0</td>
                <td>Inc</td>
            </tr>
            <tr>
                <td>5</td>
                <td>Unpacking</td>
                <td>0</td>
                <td>Inc</td>
            </tr>
            <tr>
                <td>6</td>
                <td>Insurance</td>
                <td>0</td>
                <td>0</td>
            </tr>
            <tr>
                <td>7</td>
                <td>Car</td>
                <td>0</td>
                <td>0</td>
            </tr>
            <tr>
                <td>8</td>
                <td>Storage</td>
                <td>Upto 4 days</td>
                <td>Included</td>
            </tr>
            <tr>
                <td>9</td>
                <td>GST</td>
                <td>Extra</td>
                <td>5%</td>
            </tr>
        </table>

        <table class="firsttt-tablee" style=" margin-bottom: 12px; margin-top: 12px;">
            <!-- First Row: Name and Contact No. -->
            <tr>
                <td style="width: 25%;"><strong>Advance:</strong></td>
                <td style="width: 25%;">0</td>
                <td style="width: 25%;"><strong>Total Amount : </strong></td>
                <td style="width: 25%;"><strong>Rs. 40000</strong></td>
            </tr>
        </table>

        <div class="details-container" style="margin-bottom: 12px;">
            <!-- Left: Customer Details -->
            <div class="details-left">
                Other Services
            </div>
            <!-- Right: Quotation No. -->
            <!-- <div class="details-right">
            Quotation No.: SAIPM13
        </div> -->
        </div>

        <table class="firsttt-tablee" style=" margin-bottom: 12px; margin-top: 12px;">
            <!-- First Row: Name and Contact No. -->
            <tr>
                <td style="width: 50%;">0</td>
                <td style="width: 25%;"><strong>0</strong></td>
                <td style="width: 25%;"><strong>0</strong></td>
            </tr>
        </table>

        <div class="footer11" style="text-align: left;">
            <strong>Yours Sincerely,</strong><br>
            Manoj Kothari<br>
            Contact: 9820350504<br>
            <strong>SAI PACKERS & MOVERS</strong>
        </div>

        <div class="footer11">
            <p style="text-align: center;"><strong>If you have any questions concerning this quotation, Please feel free
                    to contact us.</strong></p>
            <p style="text-align: center;"> <span class="term-text">* Please Read</span> <a href="#"><span
                        class="bold-black-term-text ">Terms and Conditions</span></a></p>
        </div>

        <!-- second-page -->
        <!-- New Row for Customer Details and Quotation No. -->
        <div class="details-container" style="margin-bottom: 12px;">
            <!-- Left: Customer Details -->
            <div class="details-left">
                From Details
            </div>
            <!-- Right: Quotation No. -->
            <div class="details-right">
            </div>
        </div>

        <table class="firsttt-tablee">
            <!-- First Row: Name and Contact No. -->
            <tr style="background-color: #f2f2f2;">
                <td style="width: 20%;"><strong>Name:</strong></td>
                <td style="width: 50%;">R Srinivas</td>
                <td style="width: 10%;">Vehicle </td>
                <td style="width: 20%;">407 truck load</td>
            </tr>

            <!-- Second Row: From, To, Date of Shifting, and Contact No. -->
            <tr style="background-color: transparent">
                <td><strong>From</strong></td>
                <td>CBD Belapur</td>
                <td style="width: 30%;"><strong>-0</strong></td>
                <td></td>

            </tr>

            <!-- Third Row: Date of Shifting, Contact No., and other details -->
            <tr style="background-color: #f2f2f2;">
                <td><strong>Lift</strong></td>
                <td>No Lift</td>
                <td><strong>-</strong></td>
                <td></td>
            </tr>

            <tr style="background-color: transparent">
                <td><strong>To</strong></td>
                <td>Krishnagiri Tamil nadu - Ground Floor</td>
                <td style="width: 30%;"><strong>-0</strong></td>
                <td></td>

            </tr>

            <tr style="background-color: #f2f2f2;">
                <td><strong>Lift</strong></td>
                <td>No Lift</td>
                <td><strong>-</strong></td>
                <td></td>
            </tr>

        </table>

        <!-- Articles List -->
        <div class="sub-header"
            style="color: red;
            font-size: 16px;
             margin-bottom: 12px; margin-top: 12px; text-align: center;">
            <strong>ARTICLES LIST</strong>
        </div>

        <table>
            <tr>
                <th>Item</th>
                <!-- <th>Particular</th> -->
                <th>Unit</th>
                <!-- <th>Charges</th> -->
            </tr>
            <tr>
                <td>Double bed (Dismantallable) </td>
                <td>1</td>
            </tr>
            <tr>
                <td>Single bed (Non -Dismantallable)</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Diwan</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Half size almirah</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Plastic/Folding Chair</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Study Table</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Dining Table</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Center table </td>
                <td>1</td>
            </tr>
            <tr>
                <td>Side table</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Tv unit/tv trolly</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Gas Stove</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Water purifier</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Utensil Rack</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Upto 28"</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Washing Machine</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Iron trunk (small)</td>
                <td>1</td>
            </tr>

        </table>

        <table style= " margin-bottom: 12px; margin-top: 12px;">
            <tr style="background-color: #f2f2f2;">
                <th style="width: 20%;">A/C</th>
                <th style="width: 80%; ">A/C Dismental & Assemble</th>
            </tr>
            <tr style= "background-color: transparent;">
                <td>Number of A/C's
                </td>
                <td></td>
            </tr>



        </table>


        <!-- second-page -->

        <!-- third-page -->
        <!-- Terms -->
        <div class="sub-header"
            style="color: red;
            font-size: 16px;
             margin-bottom: 12px; margin-top: 12px; text-align: center;">
            <strong>Terms and Conditions</strong>
        </div>


        <ul class="terms-custom-list">
            <li>Quotations are valid for a period of 30 days from the date of issue.</li>
            <li>Please keep your cash, jewelry, mobile phone, headphone, speaker, or any other important/expensive item
                in your custody. We will not be responsible for any theft or missing item.</li>
            <li>Carpentry, plumbing, and electrical work will be provided on the basis of availability and will charge
                extra.</li>
            <li>After local shifting, plastic boxes and foam wrapping sheets will be taken back on the same day.</li>
            <li>Minimum 10 liters of fuel should be available in the car to run up to the car carrier point and from the
                car carrier point to the destination.</li>
            <li>We would further request you to give us one week advance notice for executing this job to your
                satisfaction.</li>
            <li>Cost of packing and handling is based on provided list of materials and service type you have selected.
                If there
                is extra packing work or changed/increased article other than article list , will be charged extra </li>
            <li>We ll charge for any extra service other than mentioned in the estimate</li>
            <li>If you call our packers on 2nd day for your convenience, additional charges on A/C of conveyance of
                packers
                and cartage will be applicable</li>
            <li>We request you to pay 10% advance on total amount and the balance amount of completion of your work at
                loading point</li>
            <li>We do not accept cheque or card payment</li>
            <li>The carrier and their agents shall be exempt from any loss or damage through accident, fire, rain,
                collision or a
                other road/river hazard, during loading or unloading. We therefore recommend that's goods should be
                insured</li>
            <li>No individual payment receipt of insurance policy will be given by insurance company or from our company
            </li>
            <li>We are not responsible for breakage of pots</li>
            <li>Carrying liquor, acid or any type of liquid, explosive or illegal articles are prohibited</li>
            <li>Sai packers and movers will not be responsible for any delays of consignment delivery beyond its control
                like
                natural calamities, political or general strikes, vehicle breakdown, accident. Government intervention
                and
                priorities and other such delays beyond its control</li>
        </ul>
        <!-- third-page -->
        <!-- <div class="page-break"></div> -->
        <!-- <table>
            <thead>
                <tr>
                    <th>SR. NO</th>
                    <th>Particular</th>
                    <th>Unit</th>
                    <th>Charges</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Packing Charges</td>
                    <td>0</td>
                    <td>40000</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Freight</td>
                    <td>0</td>
                    <td>Inc</td>
                </tr>
            </tbody>
        </table> -->
    </div>
    <!-- Footer -->
    <!-- <div class="footer">
        <p>Page {PAGE_NUM} of {PAGE_COUNT}</p>
    </div> -->
</body>

</html>
