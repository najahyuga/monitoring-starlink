<!DOCTYPE html>
<html>
<head>
    <title>Reminder Due Account Starlink</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        h2 {
            color: #0056b3;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reminder Due Account Starlink</h2>
        <p>Berikut adalah daftar akun yang akan segera kadaluarsa:</p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Acc #STarlink</th>
                    <th>Kode Akun</th>
                    <th>Expired Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bills as $index => $bill)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $bill->account_id }}</strong></td>
                    <td><strong>{{ $bill->account_code }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($bill->expired_date)->format('d M Y') }} ({{ ceil($bill->days_remaining) }} hari)</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <footer class="text-center mt-4">
            <p>Terima kasih.</p>
            <p>&copy; Copyright FIBERNET</p>
        </footer>

    </div>
</body>
</html>
