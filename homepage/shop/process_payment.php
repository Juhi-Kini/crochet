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

$order_id = $_POST["order_id"];
$amount = $_POST["amount"];
$payment_method = $_POST["payment_method"];

// Simulate a successful payment (you can integrate a real payment gateway here)
$payment_status = "Success";

// Insert payment record into the database
$query = "INSERT INTO payment (order_id, amount, method, status) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("idss", $order_id, $amount, $payment_method, $payment_status);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "failed";
}

$stmt->close();
$conn->close();
/*
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "juhi";
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = $_POST["order_id"] ?? $_GET["order_id"];
$amount = $_POST["amount"] ?? 0;
$method = $_POST["method"] ?? '';
$status = "Success";

// Insert payment
$insert = "INSERT INTO payment (amount, method, status, date_of_payment) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($insert);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("dss", $amount, $method, $status);
$stmt->execute();

// Show confirmation
echo "<h2>Payment Successful</h2>";
echo "<p>Order ID: $order_id</p>";
echo "<p>Amount: Rs " . number_format($amount, 2) . "</p>";
echo "<p>Payment Method: $method</p>";
*/
?>
