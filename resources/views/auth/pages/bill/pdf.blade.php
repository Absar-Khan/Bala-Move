<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
    <table style="border: none; margin-top: 60px;">
      <tr>
        <td>
        <table id="unique-invoice-table" style="border: none;">
            <tr>
                <td colspan="2" class="header" style="border-left: none; border-right: none; border-top: none; padding-top: 5px; padding-bottom: 6px; margin-top: 15px;  ">
                <strong>Invoice</strong>
                </td>
            </tr>
            <tr style="padding-top: 5px; padding-bottom: 6px;">
                <td style="border-left: none; border-right: none; padding-top: 5px; padding-bottom: 6px;">
                <strong>Bill No:</strong>&nbsp;3462
                </td>
                <td style="border-right: none; border-left: none; padding-top: 5px; padding-bottom: 6px;" >
                <strong>Date:</strong>&nbsp;03-4-2024
                </td>
            </tr>
            <tr>
                <td class="no-border11" style="padding-top: 7px; padding-bottom: 8px;">
                <strong>Name:</strong>
                <span class="blank-line"></span>
                </td>
                <td style="padding-top: 7px; padding-bottom: 8px;">&nbsp;</td>
            </tr>
            <tr>
                <td class="no-border11" style="padding-top: 7px; padding-bottom: 8px;">
                <strong>Mobile No:</strong>
                <span class="blank-line"></span>
                </td>
                <td class="no-border11" style="padding-top: 7px; padding-bottom: 8px;">
                <strong>GST:</strong>
                <span class="blank-line"></span>
                </td>
            </tr>
            <tr>
                <td class="no-border" style="padding-top: 5px; padding-bottom: 13px;">
                <strong>Vehicle No:</strong>
                <span class="blank-line"></span>
                </td>
                <td class="no-border" style="padding-top: 5px; padding-bottom: 13px;">
                <strong>Moving Date:</strong>
                <span class="blank-line"></span>
                </td>
            </tr>
        </table>

        </td>
      </tr>

      <tr>
        <td>
          <!-- Parent table -->
          <table style="border: none; border-collapse: collapse; border-spacing: 0" >
            <tr>
              <td style=" width: 50%;  vertical-align: top; border-left: none;  border-right: none;  border-top: none; border-bottom: none;  " >
                    <!-- Left child table -->
                    <table style=" border: none; border-collapse: collapse;  border-spacing: 0;" >

                        <!-- From -->
                        <tr >
                            <td style="height: 85px; border-left: none; border-right: none; border-top: none; border-bottom: none; padding-top: 8px;  padding-bottom: 6px;">
                                <strong>From:</strong>
                            </td>
                            <td style="border-left: none; border-right: none; border-top: none; border-bottom: none; padding-top: 10px; padding-bottom: 6px;">
                                <div class="breakheight" style="padding-bottom: 6px;">
                                <strong>Name:</strong>
                                <div>XYZ Insurance</div>
                                </div>
                                <div class="breakheight" style="padding-top: 7px;">
                                <strong>Address:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>
                                <div>&nbsp;&nbsp;&nbsp;Location A</div>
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
                            <td style="height: 50px; border-left: none; padding-top: 25px; border-right: none; border-top: none; border-bottom: none;">
                                <strong>To:</strong>
                            </td>
                            <td style="border-left: none; border-right: none; padding-top: 16px; border-top: none; border-bottom: none;">
                                <div class="breakheight" style="padding-bottom: 6px; padding-top: 12px;">
                                <strong>Name:</strong>
                                <div>ABC Transport</div>
                                </div>
                                <div class="breakheight" style="padding-top: 7px;">
                                <strong>Address:</strong>
                                <div>&nbsp;&nbsp;&nbsp;Location B</div>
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
              <td style=" width: 50%; vertical-align: top;  border-right: none;  border-top: none; border-bottom: none;" >
                <!-- Right child table -->
                <table style=" border: none; border-collapse: collapse; border-spacing: 0;">
                  <tr>
                    <td style="
                        padding-top: 6px;
                                    padding-bottom: 6px;
                        border-left: none;
                        border-right: none;
                        border-top: none;
                        border-bottom: none;  ">FREIGHT
                    </td>
                  </tr>
                  <tr>
                    <td style=" padding-top: 6px;
                                    padding-bottom: 6px;   border-left: none; border-right: none; ">PACKING </td>
                  </tr>
                  <tr>
                    <td style="
                  padding-top: 6px;
                                    padding-bottom: 6px;
                 border-left: none;
                 border-right: none;
                   ">LOADING</td>
                  </tr>
                  <tr>
                    <td style="
                  padding-top: 6px;
                                    padding-bottom: 6px;
                 border-left: none;
                 border-right: none;
                   ">UNLOADING</td>
                  </tr>
                  <tr>
                    <td style="
                  padding-top: 6px;
                                    padding-bottom: 6px;
                 border-left: none;
                 border-right: none;
                   ">STORAGE</td>
                  </tr>
                  <tr>
                    <td  style="   padding-top: 6px;
                                    padding-bottom: 6px;
                 border-left: none;
                 border-right: none;
                   ">CAR</td>
                  </tr>
                  <tr>
                    <td  style="
                  padding-top: 6px;
                                    padding-bottom: 6px;
                 border-left: none;
                 border-right: none; border-bottom: none;
                   "><strong>$ Total</strong></td>
                  </tr>
                  <tr>
                    <td  style=" text-align: center;
                  padding-top: 6px;
                                    padding-bottom: 6px;
                 border-left: none;
                 border-right: none; border-bottom: none;
                   ">GST</td>
                  </tr>
                  <tr>
                    <td  style=" padding-top: 6px;
                                    padding-bottom: 6px;
                 border-top: none;
                 border-left: none;
                 border-right: none;
                   ">%</td>
                  </tr>
                  <tr>
                    <td style="
                 padding-top: 10px;
                                  padding-bottom: 10px;

                 border-left: none;
                 border-right: none;
                 border-bottom: none;
                   "><strong>Total</strong></td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <tr>
        <td>
            <table style="border: none;">
                <tr style="">
                    <td colspan="3" class="header" style=" border-top: none; padding-top: 5px; padding-bottom: 6px;
                    border-left: none;
                    border-right: none;" > <strong> Payment Methods </strong></td>
                </tr>
                <tr class="checkbox-group">
                <td style="border: none; padding-top: 8px; padding-bottom: 4px; ">
                        <div style="vertical-align: middle; text-align: center;">
                            <label for="cash" style="display: inline-block;">CASH</label>
                            <input type="checkbox" id="cash" style="vertical-align: middle;" />
                        </div>
                </td>

                    <td style="border: none; padding-top: 8px; padding-bottom: 4px;">
                        <div style="vertical-align: middle; text-align: center;">
                            <label for="cash" style="display: inline-block;">BANK TRANSFER</label>
                            <input type="checkbox" id="cash" style="vertical-align: middle;" />
                        </div>
                    </td>
                    <td style="border: none; padding-top: 8px; padding-bottom: 4px;">
                        <div style="vertical-align: middle; text-align: center;">
                            <label for="cash" style="display: inline-block;">ONLINE UPI</label>
                            <input type="checkbox" id="cash" style="vertical-align: middle;" />
                        </div>
                    </td>
                </tr>
            </table>
        </td>
      </tr>
      <tr>
        <td>
          <table style="border: none;">
            <tr>
              <td style="width: 70% ; height: 100px; border-top: none; border-bottom: none;
                    border-left: none; margin-top: 15px;
                    border-right: none;">&nbsp;</td>
              <td style="width: 30%; text-align: center; border-top: none; border-bottom: none;
                    border-right: none; margin-top: 15px;">
                <strong>Stamp & Sign</strong>
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td class="footer">
          <strong>Company Name:</strong>&nbsp;XYZ<br />
          <strong>Contact No:</strong>&nbsp;9876543210<br />
          <strong>Address:</strong>&nbsp;Location A<br />
          <strong>GST No:</strong>&nbsp;123456789<br />
        </td>
      </tr>
    </table>
  </body>
</html>
