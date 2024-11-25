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
            padding-top: 120px; /* To avoid overlapping header content */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        .no-border {
            border: none !important;
        }
    </style>
</head>
<body>
    <!-- Fixed Header -->
    <div class="header">
        <h1>SAI PACKERS & MOVERS</h1>
        <p>E-1/7/C-9, Nandanvan Apt, Sec-10, Nerul(W), Navi Mumbai-400706</p>
        <p>Contact: saipackers.1995@gmail.com | GST NO: 27BDEPK1758D1ZP</p>
    </div>

    <!-- Content -->
    <div class="page">
        <table>
            <thead>
                <tr>
                    <th>SR. NO</th>
                    <th>Particular</th>
                    <th>Unit</th>
                    <th>Charges</th>
                </tr>
            </thead>
            <tbody>
                <!-- Dynamic Rows -->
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
                <!-- Add more rows to trigger page breaks -->
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Page {PAGE_NUM} of {PAGE_COUNT}</p>
    </div>
</body>
</html>
