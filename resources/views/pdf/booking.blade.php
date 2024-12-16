<!DOCTYPE html>
<html>
<head>
    <title>Booking Quotation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1, h2, h3 {
            color: #333;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #888;
        }
    </style>
</head>
<body>
    <h1>Booking Quotation</h1>
    <p><strong>Booking ID:</strong> {{ $booking->id }}</p>
    <p><strong>Customer Name:</strong> {{ $booking->customer_name }}</p>
    <p><strong>Service:</strong> {{ $booking->service }}</p>

    <hr />

    <p>{{ $customMessage }}</p>
    <p>{{ $additionalInfo }}</p>

    <div class="footer">
        <p>&copy; {{ date('Y') }} Our Company</p>
    </div>
</body>
</html>
