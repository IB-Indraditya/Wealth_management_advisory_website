<?php
session_start();
$conn = new mysqli("localhost", "root", "", "fooddelivery");

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
    exit();
}

// Fetch user details
$username = $_SESSION['username'];
$user = $conn->query("SELECT * FROM users WHERE username='$username'")->fetch_assoc();
$user_id = $user['id'];

// Fetch all orders for this user
$order_result = $conn->query("
    SELECT o.id, o.quantity, o.total_price, o.status, o.order_status, o.payment_method, o.created_at, 
           f.food_name, f.food_image
    FROM orders o
    JOIN foodpost f ON o.food_id = f.id
    WHERE o.user_id = $user_id
    ORDER BY o.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .food-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .status-pending { color: orange; font-weight: bold; }
        .status-delivered { color: green; font-weight: bold; }
        .payment-paid { color: green; font-weight: bold; }
        .payment-unpaid { color: red; font-weight: bold; }
    </style>
</head>
<body>
<div class="container py-5">
    <h2 class="text-center mb-4">Your Order History</h2>

    <?php if ($order_result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Food</th>
                        <th>Quantity</th>
                        <th>Total Price (₹)</th>
                        <th>Order Status</th>
                        <th>Payment Status</th>
                        <th>Payment Method</th>
                        <th>Ordered At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $order_result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <img src="<?php echo $order['food_image']; ?>" alt="Food" class="food-img me-2">
                                <?php echo htmlspecialchars($order['food_name']); ?>
                            </td>
                            <td><?php echo $order['quantity']; ?></td>
                            <td>₹<?php echo number_format($order['total_price'], 2); ?></td>
                            <td>
                                <?php if ($order['status'] == 'Delivered'): ?>
                                    <span class="status-delivered"><?php echo $order['status']; ?></span>
                                <?php else: ?>
                                    <span class="status-pending"><?php echo $order['status']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($order['order_status'] == 'Paid'): ?>
                                    <span class="payment-paid">Paid</span>
                                <?php else: ?>
                                    <span class="payment-unpaid"><?php echo $order['order_status']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                            <td><?php echo $order['created_at']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            You have no orders yet. <a href="user_dashboard.php" class="fw-bold">Browse food items</a> to place your first order!
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="user_dashboard.php" class="btn btn-primary">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
