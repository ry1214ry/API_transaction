<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Incoming Data Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px;
            text-align: center;
        }

        th {
            background: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Incoming Data Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Source Account</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>Status</th>
                <th>Merchant ID</th>
                <th>Transaction Hash</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($incommingData as $data)
            <tr>
                <td>{{ $data->id }}</td>
                <td>{{ $data->customer_name }}</td>
                <td>{{ $data->src_account_id }}</td>
                <td>{{ $data->amount }}</td>
                <td>{{ $data->currency }}</td>
                <td>{{ $data->status }}</td>
                <td>{{ $data->merchant_id }}</td>
                <td>{{ $data->trx_hash }}</td>
                <td>{{ $data->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>