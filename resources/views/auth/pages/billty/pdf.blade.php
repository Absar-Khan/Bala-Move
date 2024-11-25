<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            padding: 10px;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 5px;
            text-align: left;
        }

        .header, .footer {
            text-align: center;
        }

        .small-text {
            font-size: 10px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .logo {
            width: 50px;
            height: auto;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .no-border {
            border: none;
        }

        .bold {
            font-weight: bold;
        }

        .details-table td {
            padding: 8px;
        }

        .highlight {
            background-color: #f5f5f5;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <table class="no-border">
            <tr>
                <td class="no-border">
                    <img src="{{ public_path('path-to-logo.png') }}" alt="Logo" class="logo">
                </td>
                <td class="no-border text-right">
                    <p><strong>Name:</strong> XYZ</p>
                    <p><strong>Address:</strong> Location A</p>
                    <p><strong>Contact No:</strong> 9876543210</p>
                    <p><strong>Email:</strong> info@example.com</p>
                    <p><strong>Website:</strong> www.example.com</p>
                </td>
            </tr>
        </table>

        <!-- L.R. Section -->
        <table>
            <tr>
                <td class="bold">L.R. No:</td>
                <td>3482</td>
                <td class="bold">L.R. Date:</td>
                <td>03-04-2024</td>
            </tr>
            <tr>
                <td class="bold">From:</td>
                <td>Location A</td>
                <td class="bold">To:</td>
                <td>Location B</td>
            </tr>
            <tr>
                <td class="bold">Vehicle No:</td>
                <td>AB-123-CD</td>
                <td class="bold">Mobile No:</td>
                <td>9876543210</td>
            </tr>
        </table>
         <!-- Notice and Caution Section -->
        <table class="no-border">
            <tr>
                <td class="highlight">Notice:</td>
                <td>
                    <p>All claims must be submitted within 15 days of delivery.</p>
                </td>
            </tr>
            <tr>
                <td class="highlight">Caution:</td>
                <td>
                    <p>
                        Ensure proper loading and unloading to avoid damages. The transporter will not be held responsible for breakage or leakage.
                    </p>
                </td>
            </tr>
        </table>

        <!-- Consignor and Consignee Details -->
        <table>
            <tr>
                <th colspan="2">Consignor's Details</th>
                <th colspan="2">Consignee's Details</th>
            </tr>
            <tr>
                <td class="bold">Name:</td>
                <td>Jane Smith</td>
                <td class="bold">Name:</td>
                <td>John Doe</td>
            </tr>
            <tr>
                <td class="bold">Address:</td>
                <td>123 Street, City</td>
                <td class="bold">Address:</td>
                <td>456 Avenue, City</td>
            </tr>
            <tr>
                <td class="bold">GST:</td>
                <td>33BBBB1111B22G</td>
                <td class="bold">GST:</td>
                <td>33CCCC2222C33H</td>
            </tr>
            <tr>
                <td class="bold">Mobile:</td>
                <td>9876543210</td>
                <td class="bold">Mobile:</td>
                <td>9876543211</td>
            </tr>
        </table>

        <!-- Goods Description -->
        <table>
            <tr>
                <th>No of Pockets</th>
                <th>Goods Description (Said to Contain)</th>
                <th>Weight (Actual)</th>
                <th>Weight (Charged)</th>
            </tr>
            <tr>
                <td>5</td>
                <td>Textiles and Garments</td>
                <td>20kg</td>
                <td>22kg</td>
            </tr>
        </table>

        <!-- Freight and GST Payable Section -->
        <table>
            <tr>
                <td class="bold">Freight Amount:</td>
                <td>₹3,000</td>
                <td class="bold">GST Payable By:</td>
                <td>Consignor</td>
            </tr>
        </table>



        <!-- Schedule of Demurrage Charges -->
        <table>
            <tr>
                <td class="bold">Schedule of Demurrage Charges:</td>
                <td>
                    <p>₹500 per day will be charged for delay in unloading after the first 24 hours.</p>
                </td>
            </tr>
        </table>

        <!-- Footer Note -->
        <p class="small-text">Note: All transactions are subject to XYZ Transport Company terms and conditions.</p>
    </div>
</body>
</html>
