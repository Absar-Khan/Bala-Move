<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ ucfirst($type) }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            background-color: #ffffff;
            color: #000000;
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
            background-color: #ED1C24;
            color: #fff;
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
            /* padding: 5px; */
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

        /* Target specific table using the id */
        #unique-invoice-table tr:nth-child(3) td,
        #unique-invoice-table tr:nth-child(4) td,
        #unique-invoice-table tr:nth-child(5) td {
            border: none;
        }

        #unique-invoice-table .header {
            border-left: none;
            border-right: none;
        }


        .blank-line {
            display: inline-block;
            /* Makes the line an inline element */
            width: 50%;
            /* Adjust the width of the blank line */
            border-bottom: 1px solid black;
            /* Draws the blank line */
            margin-left: 5px;
        }

        table {
            border-collapse: collapse;
            /* Ensures borders collapse */
            border: 1px solid black;
            /* Default border for tables */
        }

        .no-border11-table {
            border: none;
            /* Removes the table's main borders */
        }

        .no-border11-table td {
            border: none;
            /* Ensures no inner borders in the specific table */
        }
    </style>
</head>

<body>
    @php
        $stampBase64 = null;

        if ($data) {
            $stampPath = $data?->booking?->company?->user->stamp();

            if (filter_var($stampPath, FILTER_VALIDATE_URL)) {
                try {
                    $stampContent = file_get_contents($stampPath); // Fetch the content from the URL
                    $stampBase64 = 'data:image/png;base64,' . base64_encode($stampContent); // Encode it as Base64
                } catch (\Exception $e) {
                    $stampBase64 = null; // Handle the case where the URL is not accessible
                }
            } else {
                $stampBase64 = null; // Handle invalid URL
            }
        }
        if ($data) {
            $signaturePath = $data?->booking?->user->profile();
            if (filter_var($signaturePath, FILTER_VALIDATE_URL)) {
                try {
                    $signatureContent = file_get_contents($signaturePath); // Fetch the content from the URL
                    $signatureBase64 = 'data:image/png;base64,' . base64_encode($signatureContent); // Encode it as Base64
                } catch (\Exception $e) {
                    $signatureBase64 = null; // Handle the case where the URL is not accessible
                }
            } else {
                $signatureBase64 = null; // Handle invalid URL
            }
        }
    @endphp
    <table style="border: none; margin-top: 60px;">
        <tr>
            <td>
                <table id="unique-invoice-table" style="border: none;">
                    <tr>
                        <td colspan="2" class="header"
                            style="border-left: none; border-right: none; border-top: none; padding-top: 5px; padding-bottom: 6px; margin-top: 15px;  ">
                            <strong>{{ ucfirst($type) }}</strong>
                        </td>
                    </tr>
                    <tr style="padding-top: 5px; padding-bottom: 6px;">
                        <td style="border-left: none; border-right: none; padding-top: 5px; padding-bottom: 6px;">
                            <strong>Bill No:</strong>&nbsp;{{ $data?->number }}
                        </td>
                        <td style="border-right: none; border-left: none; padding-top: 5px; padding-bottom: 6px;">
                            <strong>Date:</strong>&nbsp;{{ \Carbon\Carbon::parse($data?->date)->format('d-m-Y') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="no-border11" style="padding-top: 7px; padding-bottom: 8px;">
                            <strong>Name:</strong>
                            <span class="blank-line">{{ $data?->name }}</span>
                        </td>
                        <td style="padding-top: 7px; padding-bottom: 8px;">&nbsp;</td>

                    </tr>
                    <tr>
                        <td class="no-border11" style="padding-top: 3px; padding-bottom: 8px; border: none;">
                            <strong>C/O:</strong>
                            <span class="blank-line">{{ $data?->co }}</span>
                        </td>
                        <td style="padding-top: 7px; padding-bottom: 8px; border: none; ">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="no-border11" style="padding-top: 7px; padding-bottom: 8px;">
                            <strong>Mobile No:</strong>
                            <span class="blank-line">{{ $data?->mobile }}</span>
                        </td>

                        @if ($data?->gst_number)
                            <td class="no-border11" style="padding-top: 7px; padding-bottom: 8px;">
                                <strong>GST:</strong>
                                <span class="blank-line">{{ $data?->gst_number }}</span>
                            </td>
                        @endif
                    </tr>

                    <tr style="border:4px solid white !important;">
                        <td class="no-border"
                            style="padding-top: 5px; padding-bottom: 13px; border-right: 4px solid white;">
                            <strong>Vehicle No:</strong>
                            <span class="blank-line">{{ $data?->vehicle_number }}</span>
                        </td>

                        <td class="no-border"
                            style="padding-top: 5px; padding-bottom: 13px; border-left:4px solid white !important;">
                            <strong>Moving Date:</strong>
                            <span class="blank-line">{{ \Carbon\Carbon::parse($data?->moving_date)->format('d-m-Y') }}</span>
                        </td>
                    </tr>

                    {{-- <tr>
                        <td class="no-border11" style="padding-top: 3px; padding-bottom: 8px; border: none;">
                            <strong>C/O:</strong>
                            <span class="blank-line">{{ $data?->co }}</span>
                        </td>
                        <td style="padding-top: 7px; padding-bottom: 8px; border: none; ">&nbsp;</td>
                    </tr> --}}



                </table>

            </td>
        </tr>

        <tr>
            <td>
                <!-- Parent table -->
                <table style="border: none; border-collapse: collapse; border-spacing: 0">
                    <tr>
                        <td
                            style=" width: 50%;  vertical-align: top; border-left: none;  border-right: none;  border-top: none; border-bottom: none;  ">
                            <!-- Left child table -->
                            <table style=" border: none; border-collapse: collapse;  border-spacing: 0;">

                                <!-- From -->
                                <tr>
                                    <td
                                        style="height: 85px; border-left: none; border-right: none; border-top: none; border-bottom: none; padding-top: 8px;  padding-bottom: 6px;">
                                        <strong>From:</strong>
                                    </td>
                                    <td
                                        style="border-left: none; border-right: none; border-top: none; border-bottom: none; padding-top: 10px; padding-bottom: 6px;">
                                        <div class="breakheight" style="padding-bottom: 6px;">
                                            <strong>Name:</strong>
                                            <div>{{ $data?->from_name }}</div>
                                        </div>
                                        <div class="breakheight" style="padding-top: 7px;">
                                            <strong>Address:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;{{ $data?->from_details }}</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                    </td>
                                </tr>

                                <!-- To -->
                                <tr>
                                    <td
                                        style="height: 50px; border-left: none; padding-top: 25px; border-right: none; border-top: none; border-bottom: none;">
                                        <strong>To:</strong>
                                    </td>
                                    <td
                                        style="border-left: none; border-right: none; padding-top: 16px; border-top: none; border-bottom: none;">
                                        <div class="breakheight" style="padding-bottom: 6px; padding-top: 12px;">
                                            <strong>Name:</strong>
                                            <div>{{ $data?->to_name }}</div>
                                        </div>
                                        <div class="breakheight" style="padding-top: 7px;">
                                            <strong>Address:</strong>
                                            <div>&nbsp;&nbsp;&nbsp;{{ $data?->to_details }}</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                        <div class="breakheight">
                                            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                            <div>&nbsp;&nbsp;&nbsp;</div>
                                        </div>
                                    </td>
                                </tr>

                            </table>
                        </td>
                        <td
                            style=" width: 50%; vertical-align: top;  border-right: none;  border-top: none; border-bottom: none;">
                            <!-- Right child table -->

                            <table>
                                <!-- Freight -->
                                @if ($data?->freight_visibility == 'exclude')
                                    <tr>
                                        <td class="column" style="padding-top: 9px; padding-bottom: 9px;">
                                            FREIGHT (exc):
                                        </td>
                                        <td class="right-align33"
                                            style="width: 50%; padding-top: 9px; padding-bottom: 9px; text-align: center; ">
                                            <!-- Empty cell for layout -->
                                            {{ $data?->freight_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->freight_visibility == 'include')
                                    <tr>
                                        <td class="column">
                                            FREIGHT (inc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            --
                                        </td>
                                    </tr>
                                @endif

                                <!-- Packing -->
                                @if ($data?->packing_visibility == 'exclude')
                                    <tr>
                                        <td class="column">
                                            PACKING (exc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            {{ $data?->packing_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->packing_visibility == 'include')
                                    <tr>
                                        <td class="column" style="padding-top: 9px; padding-bottom: 9px;">
                                            PACKING (inc):
                                        </td>
                                        <td class="right-align"
                                            style="padding-top: 9px; padding-bottom: 9px; text-align:center;">
                                            <!-- Empty cell for layout -->
                                            --
                                        </td>
                                    </tr>
                                @endif
                                <!-- Loading -->
                                @if ($data?->loading_visibility == 'exclude')
                                    <tr>
                                        <td class="column" style="padding-top: 9px; padding-bottom: 9px;">
                                            LOADING (exc):
                                        </td>
                                        <td class="right-align"
                                            style="padding-top: 9px; padding-bottom: 9px; text-align:center; ">
                                            <!-- Empty cell for layout -->
                                            {{ $data?->loading_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->loading_visibility == 'include')
                                    <tr>
                                        <td class="column">
                                            LOADING (inc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            --
                                        </td>
                                    </tr>
                                @endif

                                <!-- Unloading -->
                                {{-- @dd($data?->unloading_visibility == 'exclude') --}}
                                @if ($data?->unloading_visibility == 'exclude')
                                    <tr>
                                        <td class="column">
                                            UNLOADING (exc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            {{ $data?->unloading_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->unloading_visibility == 'include')
                                    <tr>
                                        <td class="column" style="padding-top: 9px; padding-bottom: 9px; ">
                                            UNLOADING (inc):
                                        </td>
                                        <td class="right-align"
                                            style="padding-top: 9px; padding-bottom: 9px; text-align:center; ">
                                            <!-- Empty cell for layout -->
                                            --
                                        </td>
                                    </tr>
                                @endif

                                @if ($data?->unpacking_visibility == 'exclude')
                                    <tr>
                                        <td class="column">
                                            UNPACKING (exc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            {{ $data?->unpacking_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->unpacking_visibility == 'include')
                                    <tr>
                                        <td class="column">
                                            UNPACKING (inc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            --
                                        </td>
                                    </tr>
                                @endif

                                @if ($data?->insurance_visibility == 'exclude')
                                    <tr>
                                        <td class="column">
                                            INSURANCE (exc):
                                        </td>
                                        <td class="right-align">
                                            <!-- Empty cell for layout -->
                                            {{ $data?->unpacking_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->insurance_visibility == 'include')
                                    <tr>
                                        <td class="column">
                                            INSURANCE (inc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            --
                                        </td>
                                    </tr>
                                @endif
                                <!-- Unloading -->
                                @if ($data?->storage_visibility == 'exclude')
                                    <tr>
                                        <td class="column">
                                            STORAGE (exc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            {{ $data?->storage_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->storage_visibility == 'include')
                                    <tr>
                                        <td class="column">
                                            STORAGE (inc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            --
                                        </td>
                                    </tr>
                                @endif

                                <!-- Storage -->
                                {{-- @if ($data?->storage_visibilit == 'exclude')
                                    <tr>
                                        <td class="column">
                                            STORAGE (exc):
                                        </td>
                                        <td class="right-align">
                                            @dd($data?->storage_value)
                                            {{ $data?->storage_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->storage_visibilit == 'include')
                                    <tr>
                                        <td class="column">
                                            STORAGE (inc):
                                        </td>
                                        <td class="right-align">
                                            --
                                        </td>
                                    </tr>
                                @endif --}}

                                <!-- Car -->
                                @if ($data?->car_visibility == 'exclude')
                                    <tr>
                                        <td class="column">
                                            CAR (exc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            {{ $data?->car_value }}
                                        </td>
                                    </tr>
                                @elseif($data?->car_visibility == 'include')
                                    <tr>
                                        <td class="column">
                                            CAR (inc):
                                        </td>
                                        <td class="right-align" style="text-align: center">
                                            <!-- Empty cell for layout -->
                                            --
                                        </td>
                                    </tr>
                                @endif

                                @php

                                    $formatter = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
                                    $subtotalInWords = $formatter->format($data?->subtotal);
                                    $totalInWords = $formatter->format($data?->total);
                                @endphp
                                <tr>
                                    <td class="column"
                                        style="padding: 10px; border: 1px solid #000000; text-align: left; font-family: Arial, sans-serif;">
                                        <strong>Sub Total:</strong>
                                    </td>
                                    <td class="column"
                                        style="padding: 10px; border: 1px solid #000000; text-align: center; font-family: DejaVu Sans, sans-serif;">
                                        <strong>
                                            <span style="font-size: 1.2em; color: #555;">₹</span>
                                            {{ number_format($data?->subtotal, 2) }}
                                            <br>
                                            <span style="font-size: 0.9em; color: #888;">({{ $subtotalInWords }}
                                                rupees)</span>
                                        </strong>
                                    </td>
                                </tr>
                                @if ($data?->gst_visibility)
                                    <tr>
                                        <td class="column">
                                            GST :
                                        </td>
                                        <td class="right-align">
                                            @if ($data?->gst_visibility === 'include')
                                                <span style="color: green; font-weight: bold;">Include</span>
                                            @else
                                                <span style="color: red; font-weight: bold;">Extra</span>
                                            @endif
                                        </td>

                                    </tr>
                                @endif
                                @if ($data?->storage_gst_type)
                                    <tr>
                                        <td class="column">
                                            GST Type:
                                        </td>
                                        <td class="right-align">
                                            @if ($data?->storage_gst_type)
                                                <strong>{{ ' ' . Str::ucfirst($data?->storage_gst_type) }}</strong>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                                @if ($data?->gst_percentage)
                                    <tr>
                                        <td class="column">

                                            GST Percentage: <strong>{{ $data?->gst_percentage }} %</strong>

                                        </td>
                                        <td class="right-align">
                                            @if ($data?->gst_percentage)
                                                <span>{{ $data?->gst_percentage / 100 }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endif


                                <!-- Total -->
                                <tr>
                                    <td class="column"
                                        style="padding: 10px; border: 1px solid #000000; text-align: left; font-family: Arial, sans-serif;">
                                        <strong>Total:</strong>
                                    </td>
                                    <td class="column"
                                        style="padding: 10px; border: 1px solid #000000; text-align: center; font-family: DejaVu Sans, sans-serif;">
                                        <strong>
                                            <span style="font-size: 1.2em; color: #000000;">₹</span>
                                            {{ number_format($data->total, 2) }}
                                            <br>
                                            <span style="font-size: 0.9em; color: #888;">({{ $totalInWords }}
                                                rupees)</span>
                                        </strong>
                                    </td>
                                </tr>
                            </table>



                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        @if ($data?->payment_type)
            <tr>
                <td>
                    <table style="border: none;">
                        <tr style="">
                            <td colspan="3" class="header"
                                style=" border-top: none; padding-top: 5px; padding-bottom: 6px;
                    border-left: none;
                    border-right: none;">
                                <strong> Payment Methods </strong>
                            </td>
                        </tr>
                        <tr class="checkbox-group">
                            <td style="border: none; padding-top: 8px; padding-bottom: 4px; ">
                                <div style="vertical-align: middle; text-align: center;">
                                    <label for="cash" style="display: inline-block;">CASH</label>
                                    <input type="checkbox" id="cash" style="vertical-align: middle;"
                                        {{ $data?->payment_type == 'cash' ? 'checked' : '' }} />
                                </div>
                            </td>

                            <td style="border: none; padding-top: 8px; padding-bottom: 4px;">
                                <div style="vertical-align: middle; text-align: center;">
                                    <label for="cash" style="display: inline-block;">BANK TRANSFER</label>
                                    <input type="checkbox" id="cash" style="vertical-align: middle;"
                                        {{ $data?->payment_type == 'bank' ? 'checked' : '' }} />
                                </div>
                            </td>
                            <td style="border: none; padding-top: 8px; padding-bottom: 4px;">
                                <div style="vertical-align: middle; text-align: center;">
                                    <label for="cash" style="display: inline-block;">ONLINE UPI</label>
                                    <input type="checkbox" id="cash"
                                        style="vertical-align: middle;"{{ $data?->payment_type == 'upi' ? 'checked' : '' }} />
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        @endif
        <tr>
            <td>
                <table style="border: none;">
                    <tr>
                        <td
                            style="width: 70% ; height: 100px; border-top: none; border-bottom: none;
                    border-left: none; margin-top: 15px;
                    border-right: none;">
                            &nbsp;

                            <strong>Remark:</strong>
                            {{ $data->remarks ?? '-' }}

                        </td>
                        <td
                            style="width: 30%; text-align: center; border-top: none; border-bottom: none; border-right: none; margin-top: 15px;">
                            <br>
                            <strong>Signature:</strong>&nbsp;
                            @if ($signatureBase64)
                                <img src="{{ $signatureBase64 }}" alt="Signature"
                                    style="max-width: 100px; max-height: 50px;">
                            @else
                                No Signature
                            @endif
                            <br /><br><br>

                            @if ($type == 'invoice')
                                <strong>Stamp:</strong>&nbsp;
                                @if ($data)
                                    <img src="{{ $stampBase64 }}" alt="Stamp"
                                        style="max-width: 100px; max-height: 50px;">
                                @else
                                    No Stamp
                                @endif
                            @endif

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="footer">
                <p><strong>Company Name:</strong> {{ auth()->user()?->company?->name??'-' }}</p>
                <p><strong>Company Address:</strong> {{ json_decode(auth()->user()?->company?->address)[0]??'-' }}</p>
                <p><strong>Number:</strong> {{ json_decode(auth()->user()?->company?->address_number)[0]??'-' }}</p>
                @if ($data?->gst_number)
                    <strong>GST No:</strong>&nbsp;{{ $data?->gst_number }}<br />
                @endif
                <p><strong>Email:</strong> {{auth()->user()?->company?->email}}</p>
                <p><strong>Website:</strong> {{auth()->user()?->company?->domain}}</p>
            </td>
        </tr>
        <tr>
            <td class="footer">
                <p>This receipt is computer-generated and does not require a physical signature.!</p>
                <x-footer />
            </td>
        </tr>
    </table>

</body>

</html>
