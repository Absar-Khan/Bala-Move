<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($bills as $bill)
            <tr>
                <td>{{ $bill->id }}</td>
                <td>{{ $bill->type }}</td>
                <td>{{ $bill->amount }}</td>
                <td>{{ $bill->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
