<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fee Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 6px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Fee Collection Report</h2>

    <table>
        <thead>
            <tr>
                <th>Sl No</th>
                <th>Receipt No</th>
                <th>Student</th>
                <th>Student ID</th>
                <th>Class</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Payment Mode</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $i => $fee)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $fee->receipt_no }}</td>
                    <td>{{ $fee->student->name ?? '-' }}</td>
                    <td>{{ $fee->student->student_id ?? '-' }}</td>
                    <td>{{ $fee->classInfo->name ?? '-' }}</td>
                    <td>₹{{ number_format($fee->amount, 2) }}</td>
                    <td>{{ $fee->payment_date ? \Carbon\Carbon::parse($fee->payment_date)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $fee->payment_mode ?? '-' }}</td>
                    <td>{{ $fee->due_date ? \Carbon\Carbon::parse($fee->due_date)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $fee->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>