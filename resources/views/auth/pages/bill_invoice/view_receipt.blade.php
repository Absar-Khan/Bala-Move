<x-layouts.auth page-title="Invoice Receipt" sub-title="Bill Receipt">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .container {
            width: 100%;
            border: 1px solid black;
            padding: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid black;
            padding-bottom: 10px;
        }

        .header .left,
        .header .right {
            width: 48%;
        }

        .section {
            border-bottom: 1px solid black;
            margin: 10px 0;
            padding-bottom: 10px;
        }

        .section-title {
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
        }

        .inline {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
        }
    </style>
    <x-auth.card>
        <div class="container">
            <div class="header">
                <div class="left">
                    <div>Logo</div>
                    <div>Name: ________________________</div>
                    <div>Address: _____________________</div>
                    <div>Contact No: _________________</div>
                </div>
                <div class="right">
                    <div>Email ID: ______________________</div>
                    <div>Website: ______________________</div>
                    <div>GST No: _______________________</div>
                </div>
            </div>

            <!-- LR and Freight Details Section -->
            <div class="section">
                <div class="inline">
                    <!-- Left: LR Details -->
                    <div style="width: 48%;">
                        <div>Lr No: _______________________</div>
                        <div>Lr Date: _____________________</div>
                    </div>

                    <!-- Right: Freight Details -->
                    <div style="width: 48%;">
                        <div class="section-title">Freight Details</div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Details</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Freight</td>
                                    <td>_________________</td>
                                </tr>
                                <tr>
                                    <td>Loading</td>
                                    <td>_________________</td>
                                </tr>
                                <tr>
                                    <td>Unloading</td>
                                    <td>_________________</td>
                                </tr>
                                <tr>
                                    <td>Packing</td>
                                    <td>_________________</td>
                                </tr>
                                <tr>
                                    <td>GST</td>
                                    <td>_________________</td>
                                </tr>
                                <tr>
                                    <td>Total</td>
                                    <td>_________________</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Notice Section -->
            <div class="section">
                <div class="section-title">Notice</div>
                <div>_______________________________</div>
            </div>

            <!-- Consignor Details -->
            <div class="section">
                <div class="section-title">Consignor Details</div>
                <div>Name: __________________________</div>
                <div>Address: _______________________</div>
                <div>GST: ___________________________</div>
                <div>Mobile: ________________________</div>
            </div>

            <!-- Consignee Details -->
            <div class="section">
                <div class="section-title">Consignee Details</div>
                <div>Name: __________________________</div>
                <div>Address: _______________________</div>
                <div>GST: ___________________________</div>
                <div>Mobile: ________________________</div>
            </div>

            <!-- Goods Description -->
            <table class="table">
                <thead>
                    <tr>
                        <th>No. of Packets</th>
                        <th>Goods Description</th>
                        <th>Weight (Actual)</th>
                        <th>Weight (Charged)</th>
                        <th>Details</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>_________________</td>
                        <td>_________________</td>
                        <td>_________________</td>
                        <td>_________________</td>
                        <td>_________________</td>
                        <td>_________________</td>
                    </tr>
                </tbody>
            </table>

            <!-- Footer -->
            <div class="footer">
                <div>Note: ____________________________</div>
                <div>Goods Value: ____________________</div>
                <div>Invoice No: ____________________</div>
                <div>Date: __________________________</div>
            </div>
        </div>
    </x-auth.card>
</x-layouts.auth>
