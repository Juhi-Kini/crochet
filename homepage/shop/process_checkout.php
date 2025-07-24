<?php
session_start();

// DB Connection
$conn = new mysqli("localhost", "root", "", "juhi");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}

$user_id = $_SESSION['user_id'];

// Get form data
$full_name = $_POST['full_name'];
$phone_number = $_POST['phone_number'];
$country = $_POST['country'];
$city = $_POST['city'];
$shipping_address = $_POST['shipping_address'];
$total_price = $_POST['total_price'];

// 1. Insert customer info
$customer_sql = "INSERT INTO customer (full_name, phone_number, country, city, shipping_address) VALUES (?, ?, ?, ?, ?)";
$customer_stmt = $conn->prepare($customer_sql);
if (!$customer_stmt) {
    die("Prepare failed: " . $conn->error);
}
$customer_stmt->bind_param("sssss", $full_name, $phone_number, $country, $city, $shipping_address);


if ($customer_stmt->execute()) {
    $customer_id = $customer_stmt->insert_id;

    // 2. Insert order info
    $order_sql = "INSERT INTO orders (customer_id, user_id, total_price) VALUES (?, ?, ?)";
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("iid", $customer_id, $user_id, $total_price);

    if ($order_stmt->execute()) {
        $order_id = $conn->insert_id; // Get the last inserted order ID
header("Location: order_confirmation.php?order_id=" . $order_id);
exit;

                // Optional: clear cart or redirect to a thank you page
    } else {
        echo "❌ Failed to place order: " . $order_stmt->error;
    }

    $order_stmt->close();
} else {
    echo "❌ Failed to save customer info: " . $customer_stmt->error;
}

$customer_stmt->close();
$conn->close();
?>
