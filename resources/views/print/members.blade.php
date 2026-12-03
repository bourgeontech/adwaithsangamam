<!DOCTYPE html>
<html>
<head>
    <title>All Members</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 20px;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 22px;
            text-transform: uppercase;
        }
        .print-btn {
            display: block;
            margin: 0 auto 20px auto;
            padding: 8px 16px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        .print-btn:hover {
            background: #0056b3;
        }
        @media print {
            .print-btn {
                display: none;
            }
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: left;
        }
        th {
            background: #f8f9fa;
            font-size: 14px;
        }
        tr.family-row {
            background: #eaf5ff;
            font-weight: bold;
        }
        tr.member-row td {
            padding-left: 30px;
        }
        img {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border-radius: 10%;
            border: 1px solid #ccc;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <h2>All Members List</h2>

    <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>

    <table>
        <thead>
            <tr>
                <th style="width: 120px;">Image</th>
                <th>Name</th>
                <th>Residence No</th>
            </tr>
        </thead>
        <tbody>
            @foreach($families as $family)
                <tr class="family-row">
                    <td>
                        @if(!empty($family->image) && file_exists(public_path($family->image)))
                            <img src="{{ asset($family->image) }}" alt="Family">
                        @else
                            <img src="{{ asset('no_image.jpg') }}" alt="No Image">
                        @endif
                    </td>
                    <td>{{ $family->family_name }}</td>
                    <td>{{ $family->residence_number }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('d M Y, h:i A') }}
    </div>
</body>
</html>
