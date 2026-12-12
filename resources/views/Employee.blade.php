
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Employee Information</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 12px #00000015;
        }

        th, td {
            padding: 14px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #f1f5f9;
        }

        tr:hover {
            background: #dbeafe;
        }
    </style>
</head>

<body>

    <h2>Employee Information</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Salary ($)</th>
                <th>Age</th>
                <th>Address</th>
            </tr>
        </thead>

        <tbody>
            @foreach($employees as $key => $employee)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $employee['full_name'] }}</td>
                    <td>{{ $employee['gender'] }}</td>
                    <td>{{ $employee['salary'] }}</td>
                    <td>{{ $employee['age'] }}</td>
                    <td>{{ $employee['address'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
