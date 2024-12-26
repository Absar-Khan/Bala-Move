<!DOCTYPE html>
<html>
<head>
    <title>Your {{ ucfirst($type) }} Details</title>
</head>
<body>
    <h1>Dear Customer,</h1>
    <p>We have attached the detailed {{ ucfirst($type) }} for your booking. You can download the PDF documents below:</p>

    <ul>
        @if($type == 'moneyreceipt')
            <li><a href="{{ asset('storage/emails/money_receipt_detail/' . $booking->id . '-money_receipt_' . now()->format('Y_m_d_H_i_s') . '.pdf') }}" download>Download Money Receipt</a></li>
        @elseif($type == 'bill')
            <li><a href="{{ asset('storage/emails/bill_detail/' . $booking->id . '-bill_detail_' . now()->format('Y_m_d_H_i_s') . '.pdf') }}" download>Download Bill Detail</a></li>
        @elseif($type == 'invoice')
            <li><a href="{{ asset('storage/emails/invoice_detail/' . $booking->id . '-invoice_detail_' . now()->format('Y_m_d_H_i_s') . '.pdf') }}" download>Download Invoice Detail</a></li>
        @elseif($type == 'bilty')
            <li><a href="{{ asset('storage/emails/bilty_detail/' . $booking->id . '-bilty_detail_' . now()->format('Y_m_d_H_i_s') . '.pdf') }}" download>Download Bilty Detail</a></li>
        @elseif($type == 'carcondition')
            <li><a href="{{ asset('storage/emails/car_condition_detail/' . $booking->id . '-car_condition_' . now()->format('Y_m_d_H_i_s') . '.pdf') }}" download>Download Car Condition</a></li>
        @endif
    </ul>

    <p>If you have any questions or need further assistance, feel free to contact us.</p>

    <p>Thank you for your business!</p>
</body>
</html>
