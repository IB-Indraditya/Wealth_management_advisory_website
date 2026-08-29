<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fooddelivery");

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
    exit();
}

// Get user details
$username = $_SESSION['username'];
$user = $conn->query("SELECT * FROM users WHERE username='$username'")->fetch_assoc();
$user_id = $user['id'];

// Handle order submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_order'])) {
    $delivery_address = $_POST['delivery_address'];
    $payment_method = $_POST['payment_method'];
    $quantities = $_POST['quantities'];

    foreach ($quantities as $food_id => $qty) {
        if ($qty > 0) {
            $food = $conn->query("SELECT price FROM foodpost WHERE id=$food_id")->fetch_assoc();
            $total_price = $food['price'] * $qty;

            $stmt = $conn->prepare("INSERT INTO orders (user_id, food_id, quantity, total_price, delivery_address, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidss", $user_id, $food_id, $qty, $total_price, $delivery_address, $payment_method);
            $stmt->execute();
        }
    }

    echo "<script>alert('Order placed successfully!'); window.location='order_success.php';</script>";
    exit();
}

// Get quantities from previous page
$quantities = $_POST['quantities'] ?? [];
$selected_items = [];

foreach ($quantities as $id => $qty) {
    if ($qty > 0) {
        $food = $conn->query("SELECT * FROM foodpost WHERE id=$id")->fetch_assoc();
        $selected_items[] = ['id' => $id, 'name' => $food['food_name'], 'price' => $food['price'], 'qty' => $qty];
    }
}

if (empty($selected_items)) {
    echo "<script>alert('No items selected!'); window.location='user_dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* UPI Popup Styles */
        #upi-popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            z-index: 1000;
            text-align: center;
            width: 300px;
        }
        #upi-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
    </style>
    <script>
        function toggleUpiPopup() {
            var method = document.querySelector('select[name="payment_method"]').value;
            if (method === "UPI") {
                document.getElementById("upi-overlay").style.display = "block";
                document.getElementById("upi-popup").style.display = "block";
            } else {
                document.getElementById("upi-overlay").style.display = "none";
                document.getElementById("upi-popup").style.display = "none";
            }
        }
        function closeUpiPopup() {
            document.getElementById("upi-overlay").style.display = "none";
            document.getElementById("upi-popup").style.display = "none";
        }
    </script>
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>

    <form method="post">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Food Item</th>
                    <th>Quantity</th>
                    <th>Price (₹)</th>
                    <th>Total (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grand_total = 0;
                foreach ($selected_items as $item): 
                    $total = $item['price'] * $item['qty'];
                    $grand_total += $total;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td><?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo number_format($total, 2); ?></td>
                    <input type="hidden" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['qty']; ?>">
                </tr>
                <?php endforeach; ?>
                <tr>
                    <th colspan="3" class="text-end">Grand Total</th>
                    <th>₹<?php echo number_format($grand_total, 2); ?></th>
                </tr>
            </tbody>
        </table>

        <div class="mb-3">
            <label class="form-label">Delivery Address</label>
            <textarea name="delivery_address" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select" onchange="toggleUpiPopup()" required>
                <option value="Cash on Delivery">Cash on Delivery</option>
                <option value="UPI">UPI</option>
                <option value="Credit/Debit Card" disabled>Credit/Debit Card</option>
            </select>
        </div>

        <button type="submit" name="confirm_order" class="btn btn-success btn-lg">Place Order</button>
    </form>
</div>

<!-- UPI Payment Popup -->
<div id="upi-overlay" onclick="closeUpiPopup()"></div>
<div id="upi-popup">
    <h5>Pay via UPI</h5>
    <img src="images/qr.jpg" alt="UPI QR" style="width:200px; margin-bottom:10px;"><br>
    <a href="upi://pay?pa=144indra7@oksbi&am=<?php echo $grand_total; ?>&cu=INR" class="btn btn-primary mb-2">
        Pay ₹<?php echo number_format($grand_total, 2); ?>
    </a>
    <br>
    <button onclick="closeUpiPopup()" class="btn btn-danger">Close</button>
</div>
</body>
</html>
