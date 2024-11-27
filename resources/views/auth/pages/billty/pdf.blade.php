<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Design (Updated)</title>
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
        }

        .header {
            text-align: center;
            font-size: 14px;
        }

        .spacer {
            height: 10px;
        }

        .breakheight strong {
            display: inline-block;
            width: 18%;
        }

        .breakheight div {
            display: inline-block;
            width: 70%;
            border-bottom: 1px solid black;
        }

        td {
            padding: 5px;
            vertical-align: top;
        }

        .checkbox-group td {
            text-align: center;
            vertical-align: middle;
        }

        .footer {
            text-align: center;
            padding: 10px 0;
        }

        .bordered-cell {
            border-top: 1px solid black;
            border-bottom: 1px solid black;
        }

        .no-border {
            border-bottom: none !important;
            border-right: none !important;
        }

        .blank-line {
            display: inline-block;
            width: 50%;
            border-bottom: 1px solid black;
            margin-left: 5px;
        }

        tr:nth-child(3) td, /* Target row with "Name:" */
    tr:nth-child(4) td, /* Target row with "Mobile No:" and "GST:" */
    tr:nth-child(5) td { /* Target row with "Vehicle No:" and "Moving Date:" */
        border: none;
    }

    .blank-line {
    display: inline-block; /* Makes the line an inline element */
    width: 50%; /* Adjust the width of the blank line */
    border-bottom: 1px solid black; /* Draws the blank line */
    margin-left: 5px; /* Adds spacing from the label */
}

table {
        border-collapse: collapse; /* Ensures borders collapse */
        border: 1px solid black; /* Default border for tables */
    }

    .no-border11-table {
        border: none; /* Removes the table's main borders */
    }

    .no-border11-table td {
        border: none; /* Ensures no inner borders in the specific table */
    }
    </style>
</head>

<body>

    <table>
    <tr>
        <td>
            <table class="">
                <tr>
                    <td colspan="2" class="header">Invoice</td>
                </tr>
                <tr>
                    <td><strong>Bill No:</strong>&nbsp;3462</td>
                    <td><strong>Date:</strong>&nbsp;03-4-2024</td>
                </tr>
                <tr>
                    <td class="no-border11">
                        <strong>Name:</strong>
                        <span class="blank-line"></span>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td class="no-border11">
                        <strong>Mobile No:</strong>
                        <span class="blank-line"></span>
                    </td>

                    <td class="no-border11">
                        <strong>GST:</strong>
                        <span class="blank-line"></span>
                    </td>
                </tr>
                <tr>
                    <td class="no-border">
                        <strong>Vehicle No:</strong>
                        <span class="blank-line"></span>
                    </td>
                    <td class="no-border">
                        <strong>Moving Date:</strong>
                        <span class="blank-line"></span>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

        <tr>
            <td>
                <table>
                    <tr>
                        <td style="width: 50%; vertical-align: top;">
                            <table>
                                <tr >
                                    <td><strong>From:</strong></td>
                                    <td>
                                        <div class="breakheight">
                                            <strong>Name:</strong>
                                            <div>XYZ Insurance</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>Address:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div> &nbsp;&nbsp;&nbsp;Location A</div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>To:</strong></td>
                                    <td>
                                        <div class="breakheight">
                                            <strong>Name:</strong>
                                            <div>ABC Transport</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>Address:</strong>
                                            <div>&nbsp;&nbsp;&nbsp;Location B</div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td style="width: 50%; vertical-align: top;">
                            <table>
                                <tr>
                                    <td>FREIGHT</td>
                                </tr>
                                <tr>
                                    <td>PACKING</td>
                                </tr>
                                <tr>
                                    <td>LOADING</td>
                                </tr>
                                <tr>
                                    <td>UNLOADING</td>
                                </tr>
                                <tr>
                                    <td>STORAGE</td>
                                </tr>
                                <tr>
                                    <td>CAR</td>
                                </tr>
                                <tr>
                                    <td>$ Total</td>
                                </tr>
                                <tr>
                                    <td>GST</td>
                                </tr>
                                <tr>
                                    <td>%</td>
                                </tr>
                                <tr>
                                    <td>Total</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table>
                    <tr>
                        <td colspan="3" class="header">Payment Methods</td>
                    </tr>
                    <tr class="checkbox-group">
                        <td><label for="cash">CASH</label><input type="checkbox" id="cash"></td>
                        <td><label for="bank">BANK TRANSFER</label><input type="checkbox" id="bank"></td>
                        <td><label for="online">ONLINE UPI</label><input type="checkbox" id="online"></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table>
                    <tr>
                        <td style="width: 70%;">&nbsp;</td>
                        <td style="width: 30%; text-align: center;">
                            <strong>Stamp & Sign</strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="footer">
                <strong>Company Name:</strong>&nbsp;XYZ<br>
                <strong>Contact No:</strong>&nbsp;9876543210<br>
                <strong>Address:</strong>&nbsp;Location A<br>
                <strong>GST No:</strong>&nbsp;123456789<br>
            </td>
        </tr>
    </table>

</body>

</html>