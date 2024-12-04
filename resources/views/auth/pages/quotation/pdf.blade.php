<style>
    table {
        width: 100%;
        border-collapse: collapse;
    }

    .thborder {
        border: 1px solid #000;
        padding: 5px;
        text-align: left;
    }

    th {
        font-weight: bold;
    }

    td strong {
        font-weight: bold;
    }

    .no-border {
        border: none !important;
    }
</style>

<table>
    <tr>
        <td>Customer Details</td>
        <td style="text-align: right">Quotation No.: SAIPM13</td>
    </tr>
</table>

<table>
    <tr>
        <td class="thborder"><strong>Name:</strong></td>
        <td class="thborder" colspan="3">{{ $data?->name }}</td>
    </tr>

    <tr style="background-color: #f2f2f2;">
        <td class="thborder"><strong>From:</strong></td>
        <td class="thborder">{{ $data?->from }}</td>
        <td class="thborder"><strong>To:</strong></td>
        <td class="thborder">{{ $data?->to }}</td>
    </tr>

    <tr>
        <td class="thborder"><strong>Date of Shifting:</strong></td>
        <td class="thborder">{{ $data?->tab2?->moving }}</td>
        <td class="thborder"><strong>Contact No.:</strong></td>
        <td class="thborder">{{ $data->mobile_number }}</td>
    </tr>
</table>

<p style="font-size: 12px; margin-top: 12px; text-align: center;">We
    Thank You For Your Enquiry for Packing & Moving of Your Belongings. We Have Pleasure in Quotating Our
    Charges As Follow</p>

<p
    style="color: red;
            font-size: 16px;
             margin-bottom: 12px; margin-top: 12px; text-align: center;">
    <strong>ARTICLES DETAILS TO BE PACKING / CARRIED</strong>
</p>

<table>
    <tr>
        <th class="thborder">SR. NO.</th>
        <th class="thborder">Particular</th>
        <th class="thborder">Unit</th>
        <th class="thborder">Charges</th>
    </tr>
    <tr>
        <td class="thborder">1</td>
        <td class="thborder">Packing Charges</td>
        <td class="thborder">0</td>
        <td class="thborder">40000</td>
    </tr>
    <tr>
        <td class="thborder">2</td>
        <td class="thborder">Freight</td>
        <td class="thborder">0</td>
        <td class="thborder">Inc</td>
    </tr>
    <tr>
        <td class="thborder">3</td>
        <td class="thborder">Loading</td>
        <td class="thborder">0</td>
        <td class="thborder">Inc</td>
    </tr>
    <tr>
        <td class="thborder">4</td>
        <td class="thborder">Unloading</td>
        <td class="thborder">0</td>
        <td class="thborder">Inc</td>
    </tr>
    <tr>
        <td class="thborder">5</td>
        <td class="thborder">Unpacking</td>
        <td class="thborder">0</td>
        <td class="thborder">Inc</td>
    </tr>
    <tr>
        <td class="thborder">6</td>
        <td class="thborder">Insurance</td>
        <td class="thborder">0</td>
        <td class="thborder">0</td>
    </tr>
    <tr>
        <td class="thborder">7</td>
        <td class="thborder">Car</td>
        <td class="thborder">0</td>
        <td class="thborder">0</td>
    </tr>
    <tr>
        <td class="thborder">8</td>
        <td class="thborder">Storage</td>
        <td class="thborder">Upto 4 days</td>
        <td class="thborder">Included</td>
    </tr>
    <tr>
        <td class="thborder">9</td>
        <td class="thborder">GST</td>
        <td class="thborder">Extra</td>
        <td class="thborder">5%</td>
    </tr>
</table>

<br>
<br>
<table>
    <tr>
        <td class="thborder" style="width: 50%; text-align: center"><strong>Advance: 0</strong></td>
        <td class="thborder" style="width: 25%;"><strong>Total Amount : </strong></td>
        <td class="thborder" style="width: 25%;"><strong>Rs. 40000</strong></td>
    </tr>
</table>

<br>
<br>
Other Services
<br>
<table>
    <tr>
        <td class="thborder" style="width: 50%;">0</td>
        <td class="thborder" style="width: 25%;"><strong>0</strong></td>
        <td class="thborder" style="width: 25%;"><strong>0</strong></td>
    </tr>
</table>

<br>
<br>
<strong>Yours Sincerely,</strong><br>
{{ $data?->user?->name }}<br>
Contact: {{ $data?->user?->ph_no }}<br>
<strong>{{ $data?->company?->name }}</strong>

<p style="text-align: center;"><strong>If you have any questions concerning this quotation, Please feel free
        to contact us.</strong></p>
<p style="text-align: center;"> <span>* Please Read</span> <strong><u>Terms and Conditions</u></strong></p>

<br>
<br>
From Details
<br>
<table class="firsttt-tablee">
    <!-- First Row: Name and Contact No. -->
    <tr style="background-color: #f2f2f2;">
        <td class="thborder"><strong>Name:</strong></td>
        <td class="thborder">R Srinivas</td>
        <td class="thborder">Vehicle </td>
        <td class="thborder">407 truck load</td>
    </tr>

    <!-- Second Row: From, To, Date of Shifting, and Contact No. -->
    <tr style="background-color: transparent">
        <td class="thborder"><strong>From</strong></td>
        <td class="thborder">CBD Belapur</td>
        <td class="thborder"><strong>-0</strong></td>
        <td class="thborder"></td>

    </tr>

    <!-- Third Row: Date of Shifting, Contact No., and other details -->
    <tr style="background-color: #f2f2f2;">
        <td class="thborder"><strong>Lift</strong></td>
        <td class="thborder">No Lift</td>
        <td class="thborder"><strong>-</strong></td>
        <td class="thborder"></td>
    </tr>

    <tr style="background-color: transparent">
        <td class="thborder"><strong>To</strong></td>
        <td class="thborder">Krishnagiri Tamil nadu - Ground Floor</td>
        <td class="thborder"><strong>-0</strong></td>
        <td class="thborder"></td>

    </tr>

    <tr style="background-color: #f2f2f2;">
        <td class="thborder"><strong>Lift</strong></td>
        <td class="thborder">No Lift</td>
        <td class="thborder"><strong>-</strong></td>
        <td class="thborder"></td>
    </tr>

</table>

<br>
<div style="color: red; font-size: 16px; text-align: center;">
    <strong>ARTICLES LIST</strong>
</div>
<br>
<br>
<table>
    <tr>
        <th class="thborder">Item</th>
        <th class="thborder">Unit</th>
    </tr>
    <tr>
        <td class="thborder">Double bed (Dismantallable) </td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Single bed (Non -Dismantallable)</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Diwan</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Half size almirah</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Plastic/Folding Chair</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Study Table</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Dining Table</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Center table </td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Side table</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Tv unit/tv trolly</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Gas Stove</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Water purifier</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Utensil Rack</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Upto 28"</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Washing Machine</td>
        <td class="thborder">1</td>
    </tr>
    <tr>
        <td class="thborder">Iron trunk (small)</td>
        <td class="thborder">1</td>
    </tr>

</table>

<br>
<br>
<table style= " margin-bottom: 12px; margin-top: 12px;">
    <tr style="background-color: #f2f2f2;">
        <th class="thborder" style="width: 20%;">A/C</th>
        <th class="thborder" style="width: 80%; ">A/C Dismental & Assemble</th>
    </tr>
    <tr style= "background-color: transparent;">
        <td class="thborder">Number of A/C's
        </td>
        <td class="thborder"></td>
    </tr>
</table>

<br>
<br>
<div style="color: red; font-size: 16px; text-align: center;">
    <strong>Terms and Conditions</strong>
</div>

{{ $data->company->terms }}
