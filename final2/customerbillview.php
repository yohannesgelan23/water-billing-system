<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>View Bills - Bishoftu Water Billing</title>
    <style>
        body {
            background-color: #e0f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #004d40;
            padding: 20px;
            max-width: 900px;
            margin: 0 auto;
        }

        h2 {
            text-align: center;
            color: #00796b;
            margin-bottom: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        th, td {
            padding: 0.8rem;
            border: 1px solid #004d40;
            text-align: center;
        }

        th {
            background-color: #004d40;
            color: white;
        }

        .paid {
            color: green;
            font-weight: 600;
        }

        .unpaid {
            color: red;
            font-weight: 600;
        }

        .btn-pay {
            background-color: #004d40;
            color: white;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-pay:hover {
            background-color: #00796b;
        }
    </style>
</head>
<body>
    <h2>My Water Bills</h2>

    <table>
        <thead>
            <tr>
                <th>Billing Cycle</th>
                <th>Meter Number</th>
                <th>Amount Due (ETB)</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>July 2025</td>
                <td>12345</td>
                <td>350.00</td>
                <td>2025-08-10</td>
                <td class="unpaid">Unpaid</td>
                <td><a href="pay_bill.html?bill=123" class="btn-pay">Pay Now</a></td>
            </tr>
            <tr>
                <td>June 2025</td>
                <td>12345</td>
                <td>320.00</td>
                <td>2025-07-10</td>
                <td class="paid">Paid</td>
                <td>–</td>
            </tr>
            <!-- More rows dynamically included -->
        </tbody>
    </table>
</body>
</html>
