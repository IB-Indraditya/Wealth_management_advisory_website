<?php
include 'incl/header.php';
include 'incl/nav.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "apricussite");
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admins WHERE username='$username'");
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = $admin['username'];
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid login credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* body {
            background: linear-gradient(135deg, #ff6600, #ff9900);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        } */
        .card {
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        .btn-custom {
            background-color: #ff6600 !important;
            color: #fff !important;
        }
        .btn-custom:hover {
            background-color: #fff !important;
            color: #ff6600 !important;
            border: solid 1px #ff6600 !important;
        }
    </style>
</head>
<body>
    <div class="container pt-5">
        <div class="row justify-content-center mt-5 mb-5">
            <div class="col-md-5 mt-5">
                <div class="card p-4">
                    <h3 class="text-center mb-4">Admin Login</h3>
                    <form method="post">
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <p class="text-center mt-3 mb-0">
                        No account? <a href="registration.php" class="text-decoration-none text-danger fw-bold">Register here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include 'incl/footer.php';
?>
