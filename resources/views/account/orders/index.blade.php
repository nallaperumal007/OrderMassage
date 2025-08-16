<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        h2 {
            font-weight: bold;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        thead th {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        tbody td {
            font-size: 14px;
        }
        .table-hover tbody tr:hover {
            background-color: #f0f8ff;
            transform: scale(1.01);
            transition: all 0.2s ease-in-out;
        }
        .shadow-sm {
            box-shadow: 0px 4px 15px rgba(0,0,0,0.05) !important;
        }
        .text-success {
            font-weight: bold;
        }
        @media (max-width: 768px) {
            h2 {
                font-size: 20px;
            }
            thead {
                display: none;
            }
            tbody tr {
                display: block;
                margin-bottom: 1rem;
                border-bottom: 2px solid #eee;
            }
            tbody td {
                display: flex;
                justify-content: space-between;
                padding: 8px;
                border: none !important;
            }
            tbody td::before {
                content: attr(data-label);
                font-weight: bold;
                color: #555;
            }
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="mb-4 text-primary text-center">📋 My Orders</h2>

    @if($orders->isEmpty())
        <div class="alert alert-info text-center shadow-sm">No orders found.</div>
    @else
        <div class="table-responsive shadow-sm rounded bg-white">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>#</th>
                        <th>Room</th>
                        <th>Gender</th>
                        <th>Race</th>
                        <th>Check-in Time</th>
                        <th>Service</th>
                        <th>Total Amount (RM)</th>
                        <th>Discount Amount (RM)</th>
                        <th>Payment Type</th>
                        <th>Payment Remark</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td data-label="#"> {{ $loop->iteration }}</td>
                            <td data-label="Room">{{ $order->room }}</td>
                            <td data-label="Gender">{{ $order->gender }}</td>
                            <td data-label="Race">{{ $order->race }}</td>
                            <td data-label="Check-in Time">{{ $order->checkin_time }}</td>
                            <td data-label="Service">{{ $order->service }}</td>
                            <td data-label="Total Amount" class="text-success">{{ number_format($order->total_amount, 2) }}</td>
                            <td data-label="Discount Amount" class="text-danger">{{ number_format($order->discount_amount, 2) }}</td>
                            <td data-label="Payment Type">{{ $order->payment_type }}</td>
                            <td data-label="Payment Remark">{{ $order->payment_remark ?? '-' }}</td>
                            <td data-label="Created At">{{ $order->created_at->format('d M Y h:i A') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
