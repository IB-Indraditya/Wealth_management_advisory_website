<?php
include 'incl/header.php';
include 'incl/nav2.php';
session_start();
$conn = new mysqli("localhost", "root", "", "fooddelivery");

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
    exit();
}

// Fetch user details
$username = $_SESSION['username'];
$result = $conn->query("SELECT * FROM users WHERE username='$username'");
$user = $result->fetch_assoc();

// Fetch all posted food items
$food_items = $conn->query("SELECT * FROM foodpost ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .food-card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .food-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .food-body {
            padding: 15px;
        }
        .food-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .food-desc {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 10px;
        }
        .food-price {
            color: #ff6600;
            font-weight: bold;
        }
        .card{
            min-height: 420px !important;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="text-center mb-4">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h2>
        <h4 class="fw-bold mb-4">Available Food Items</h4>
        <form action="checkout.php" method="post">
            <div class="row">
                <?php while ($row = $food_items->fetch_assoc()): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card food-card shadow-sm border-0">
                            <img src="<?php echo $row['food_image']; ?>" alt="<?php echo htmlspecialchars($row['food_name']); ?>" class="food-img">
                            <div class="food-body">
                                <h5 class="food-title"><?php echo htmlspecialchars($row['food_name']); ?></h5>
                                <p class="food-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                                <div class="food-price">₹<?php echo number_format($row['price'], 2); ?></div>
                                
                                <!-- Quantity Selector -->
                                <div class="d-flex align-items-center mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary minus-btn" data-id="<?php echo $row['id']; ?>">–</button>
                                    <input type="number" name="quantities[<?php echo $row['id']; ?>]" 
                                        class="form-control text-center mx-2 quantity-input" 
                                        value="0" min="0" style="width: 60px;">
                                    <button type="button" class="btn btn-sm btn-outline-secondary plus-btn" data-id="<?php echo $row['id']; ?>">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-warning btn-lg">Proceed to Checkout</button>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('.plus-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.parentElement.querySelector('.quantity-input');
                input.value = parseInt(input.value) + 1;
            });
        });

        document.querySelectorAll('.minus-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.parentElement.querySelector('.quantity-input');
                if (parseInt(input.value) > 0) {
                    input.value = parseInt(input.value) - 1;
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include 'incl/footer.php';
?>
