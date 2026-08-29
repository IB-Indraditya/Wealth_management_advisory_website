<?php
include 'incl/header.php';
include 'incl/nav.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "apricussite");
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $cpassword = $_POST['password'];

    $conn->query("INSERT INTO admins (username, email, password) VALUES ('$username','$email','$password', '$cpassword')");
    echo "<script>alert('Admin registered successfully!'); window.location='login.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* background: linear-gradient(135deg, #ff6600, #ff9900);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; */
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        .btn-custom {
            background-color: #ff6600 !important;
            color: #fff !important;
        }
        .btn-custom:hover {
            background: white !important;
            color: #e65c00 !important;
            border: solid 1px #e65c00 !important;
        }
    </style>
</head>
<body>
    <div class="container pt-5">
        <div class="row justify-content-center">
            <div class="col-md-5 mt-5 mb-4">
                <div class="card p-4 mt-4">
                    <h3 class="text-center mb-4">Admin Registration</h3>
                    <form method="post">
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>
                    <p class="text-center mt-3 mb-0">
                        Already registered? <a href="login.php" class="text-decoration-none text-danger fw-bold">Login here</a>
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
