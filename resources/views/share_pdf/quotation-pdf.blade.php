<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quotation PDF</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
        }
        .quote-header {
            text-align: center;
            color: #d9534f;
        }
        .quote-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .quote-table th, .quote-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        .quote-table th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1 class="quote-header">Quotation</h1>
    {{-- <p>Name: {{$data['name']}}</p> --}}

    @if (!empty($data['tab10']['particulars']))
        <table class="quote-table">
            <thead>
                <tr>
                    <th>SR#</th>
                    <th>Particular</th>
                    <th>Amount</th>
                    <th>Unit</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['tab10']['particulars'] as $index => $particular)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $particular }}</td>
                        <td>{{ $data['tab10']['amounts'][$index] ?? '-' }}</td>
                        <td>{{ $data['tab10']['units'][$index] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No particulars available.</p>
    @endif
</body>
</html>
