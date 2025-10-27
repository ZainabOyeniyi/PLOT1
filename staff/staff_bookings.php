<?php
// session_start();
// if (!isset($_SESSION['id'])) {
//     header("Location: login.php");
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Staff Booking - Plot1 Suites</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('../images/outside.jpg') no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }

        .form-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 700px;
            margin: auto;
            margin-top: 50px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .form-title {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #222;
        }
    </style>
</head>

<body>
    <?php include('staff_header.php'); ?>
    <div class="form-container">
        <h2 class="form-title">Book a Room for a Guest</h2>
        <form action="../process_booking.php" method="POST" id="staffBookingForm">
            <div class="mb-3">
                <label for="full_name" class="form-label">Guest Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="occupation" class="form-label">Occupation</label>
                <input type="text" name="occupation" class="form-control">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email (optional)</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">Room Type</label>
                    <select name="room_type" class="form-select" id="roomType" required
                        onchange="updateRoomOptionsAndPrice()">
                        <option value="">Select</option>
                        <option value="Super Deluxe">Super Deluxe - ₦20,000</option>
                        <option value="Royal Deluxe Plus">Royal Deluxe Plus - ₦25,000</option>
                        <option value="Executive Suite">Executive Suite - ₦30,000</option>
                    </select>
                </div>
                <div class="col">
                    <label class="form-label">Room Number</label>
                    <select name="room_number" class="form-select" id="roomNumber" required></select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label for="check_in" class="form-label">Check-In</label>
                    <input type="date" name="check_in" class="form-control" id="checkIn" required>
                </div>
                <div class="col">
                    <label for="check_out" class="form-label">Check-Out</label>
                    <input type="date" name="check_out" class="form-control" id="checkOut" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select" required>
                    <option value="Cash">Cash</option>
                    <option value="Transfer">Transfer</option>
                    <option value="POS">POS</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Amount</label>
                <input type="text" name="total_amount" class="form-control" id="totalAmount" readonly>
            </div>

            <button type="submit" class="btn btn-primary w-100">Confirm Booking</button>
        </form>
    </div>

    <script>
        const roomPrices = {
            "Super Deluxe": 20000,
            "Royal Deluxe Plus": 25000,
            "Executive Suite": 30000
        };

        const roomNumbers = {
            "Super Deluxe": ["105", "201", "202"],
            "Royal Deluxe Plus": ["103", "104", "101", "203", "204", "301", "302", "303", "304", "305", "102"],
            "Executive Suite": ["105"]
        };

        function updateRoomOptionsAndPrice() {
            const roomType = document.getElementById("roomType").value;
            const roomSelect = document.getElementById("roomNumber");
            roomSelect.innerHTML = "";

            roomNumbers[roomType]?.forEach(room => {
                const opt = document.createElement("option");
                opt.value = room;
                opt.text = room;
                roomSelect.appendChild(opt);
            });

            calculateTotal();
        }

        function calculateTotal() {
            const roomType = document.getElementById("roomType").value;
            const checkIn = new Date(document.getElementById("checkIn").value);
            const checkOut = new Date(document.getElementById("checkOut").value);

            if (roomType && checkIn && checkOut && checkOut > checkIn) {
                const days = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                const amount = roomPrices[roomType] * days;
                document.getElementById("totalAmount").value = "₦" + amount.toLocaleString();
            } else {
                document.getElementById("totalAmount").value = "";
            }
        }

        document.getElementById("checkIn").addEventListener("change", calculateTotal);
        document.getElementById("checkOut").addEventListener("change", calculateTotal);
    </script>
</body>

</html>