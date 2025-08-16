<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
       .order-card {
    width: 100%;
    max-width: 900px; /* wider for laptop screens */
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    background: #fff;
    padding: 30px;
    animation: fadeIn 0.6s ease;
}

/* Make it even wider for very large screens */
@media (min-width: 1400px) {
    .order-card {
        max-width: 1100px;
    }
}

/* Ensure padding adjusts on smaller devices */
@media (max-width: 768px) {
    .order-card {
        padding: 20px;
    }
}

        .order-card h3 {
            font-weight: bold;
            background: linear-gradient(45deg, #007bff, #00c6ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .form-label {
            font-weight: 600;
        }
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #00c6ff);
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,123,255,0.4);
        }
        .alert {
            border-radius: 8px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container my-4">
    <div class="order-card">
        <h3 class="mb-4 text-center">📝 Create Order</h3>

        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif

        <form action="{{ route('account.orders.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Room</label>
                <select name="room" class="form-select" required>
                    <option value="">Select Room</option>
                    <option value="Room 1">Room 1</option>
                    <option value="Room 2">Room 2</option>
                    <option value="Room 3">Room 3</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Gender</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Male" required>
                    <label class="form-check-label">Male</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="Female" required>
                    <label class="form-check-label">Female</label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Race</label>
                <select name="race" class="form-select" required>
                    <option value="">Select Race</option>
                    <option value="Malay">Malay</option>
                    <option value="Chinese">Chinese</option>
                    <option value="Indian">Indian</option>
                    <option value="Others">Others</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Check-in Time</label>
                <input type="time" id="checkin_time" name="checkin_time" class="form-control" readonly required>
            </div>

            <div class="mb-3">
                <label class="form-label">Service</label>
                <select id="service" name="service" class="form-select" required>
                    <option value="">Select Service</option>
                    @foreach($services as $srv)
                        <option value="{{ $srv['name'] }}" data-price="{{ $srv['price'] }}" data-discount="{{ $srv['discount'] }}">
                            {{ $srv['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Amount (RM)</label>
                <input type="text" id="total_amount" name="total_amount" class="form-control" readonly required>
            </div>

            <div class="mb-3">
                <label class="form-label">Discount Amount (RM)</label>
                <input type="text" id="discount_amount" name="discount_amount" class="form-control" readonly required>
            </div>

            <div class="mb-3">
                <label class="form-label">Payment Type</label>
                <select name="payment_type" class="form-select" required>
                    <option value="">Select Payment Method</option>
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                    <option value="E-wallet">E-wallet</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Payment Remark</label>
                <textarea name="payment_remark" class="form-control" rows="3" placeholder="Optional"></textarea>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">✅ Check In</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap 5 JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Auto-update Check-in Time to current time
function updateCurrentTime() {
    let now = new Date();
    let hours = String(now.getHours()).padStart(2, '0');
    let minutes = String(now.getMinutes()).padStart(2, '0');
    document.getElementById('checkin_time').value = `${hours}:${minutes}`;
}
setInterval(updateCurrentTime, 1000);
updateCurrentTime();

// Auto-update price & discount when service changes
document.getElementById('service').addEventListener('change', function(){
    var price = this.options[this.selectedIndex].getAttribute('data-price');
    var discount = this.options[this.selectedIndex].getAttribute('data-discount');
    document.getElementById('total_amount').value = price ? price : '';
    document.getElementById('discount_amount').value = discount ? discount : '';
});
</script>

</body>
</html>
