<?php
// database connection
$conn = new mysqli("localhost", "root", "", "juhi");
$user_id = 1; // You can set this dynamically based on session/login

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch customer data
$customer_sql = "SELECT * FROM customer WHERE id = $user_id";
$customer_result = $conn->query($customer_sql);
if (!$customer_result) {
    die("Customer query failed: " . $conn->error);
}
$customer = $customer_result->fetch_assoc();

// Fetch payment data
$payment_sql = "SELECT * FROM payment WHERE order_id = $order_id";
$payment_result = $conn->query($payment_sql);
if (!$payment_result) {
    die("Payment query failed: " . $conn->error);
}
$payment = $payment_result->fetch_assoc();

// Fetch order date
$order_sql = "SELECT created_at FROM orders WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 1";
$order_result = $conn->query($order_sql);
if (!$order_result) {
    die("Order query failed: " . $conn->error);
}
$order = $order_result->fetch_assoc();

// Calculate total products
$cart_sql = "SELECT SUM(quantity) as total_products FROM cart WHERE user_id = $user_id";
$cart_result = $conn->query($cart_sql);
if (!$cart_result) {
    die("Cart query failed: " . $conn->error);
}
$cart = $cart_result->fetch_assoc();
?>
