<?php
$conn = new mysqli("localhost", "root", "", "apricussite");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO contact_us (full_name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $message);

    if ($stmt->execute()) {
        header("Location: thankyou.php"); // optional
        exit();
    } else {
        echo "Error submitting request.";
    }
}
?>
