<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Membership Receipt</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .receipt-box { padding: 20px; border: 1px solid #000; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 8px; border: 1px solid #000; }
    </style>
</head>
<body>
    <div class="receipt-box">
        <h2>Membership Receipt</h2>
        <p><strong>Receipt No:</strong> {{ $membership->receipt_no }}</p>
        <p><strong>Family:</strong> {{ $membership->family->family_name }}</p>
        <p><strong>Mobile:</strong> {{ $membership->family->family_phone }}</p>
        <p><strong>Start Date:</strong> {{ $membership->start_date }}</p>
        <p><strong>End Date:</strong> {{ $membership->end_date }}</p>

        <table>
            <tr>
                <th>Amount</th>
                <td>₹ {{ number_format($membership->amount, 2) }}</td>
            </tr>
            <tr>
                <th>Payment Mode</th>
                <td>{{ $membership->payment_mode }}</td>
            </tr>
            <tr>
                <th>Transaction ID</th>
                <td>{{ $membership->transaction_id ?? '-' }}</td>
            </tr>
        </table>

        <p style="margin-top:20px; text-align:center;">
            Thank you for your contribution!
        </p>
    </div>
</body>
</html>
