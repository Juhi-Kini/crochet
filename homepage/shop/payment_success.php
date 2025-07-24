<?php
session_start();
$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$dbname = "juhi"; 

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = $_GET["order_id"] ?? null;

if (!$order_id) {
    die("Invalid request.");
}

// Fetch payment details
$query = "SELECT * FROM payment WHERE order_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();

if (!$payment) {
    die("No payment found for this order.");
}

// Only update status when user clicks "Confirm Payment"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $update_payment = "UPDATE payment SET status = 'Success' WHERE order_id = ?";
    $stmt = $conn->prepare($update_payment);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    
    // Refresh payment details after update
    $query = "SELECT * FROM payment WHERE order_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation</title>
    <style>
        .success-container { width: 50%; margin: auto; text-align: center; padding: 20px; border: 1px solid #ccc; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .btn { background: green; color: white; padding: 10px; border: none; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="success-container">
        <h2>✅ Payment Confirmation</h2>
        <p>Order ID: <?= $payment["order_id"] ?></p>
        <p>Total: Rs <?= number_format($payment["amount"], 2) ?></p>
        <p>Payment Method: <?= $payment["method"] ?></p>
        <p>Status: <b><?= $payment["status"] ?></b></p>

        <?php if ($payment["status"] !== "Success"): ?>
            <form method="post">
                <button type="submit" class="btn">Confirm Payment</button>
            </form>
        <?php else: ?>
            <p>✅ Payment Successful!</p>
        <?php endif; ?>

        <br><br>
        <a href="index.php" class="btn">Continue Shopping</a>
    </div>
</body>
</html>
