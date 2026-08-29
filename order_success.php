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

// Fetch last order placed by this user
$order_result = $conn->query("
    SELECT o.*, f.food_name, f.food_image
    FROM orders o
    JOIN foodpost f ON o.food_id = f.id
    WHERE o.user_id = $user_id
    ORDER BY o.created_at DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .order-card {
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 20px;
            background: white;
        }
        .food-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="text-success">Thank You for Your Order!</h1>
        <p>Your order has been placed successfully. We'll deliver it shortly.</p>
    </div>

    <div class="order-card mb-4">
        <h4 class="mb-3">Your Recent Order</h4>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Food</th>
                    <th>Quantity</th>
                    <th>Total Price (₹)</th>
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
                        <td><?php echo $order['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center">
        <a href="user_dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        <a href="order_history.php" class="btn btn-secondary">View Order History</a>
    </div>
</div>
</body>
</html>
