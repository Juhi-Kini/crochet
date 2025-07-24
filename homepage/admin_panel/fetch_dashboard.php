<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$db = "juhi";

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$response = [];

$response['total_pendings'] = '0';
$response['completed_payments'] = $conn->query("SELECT IFNULL(SUM(amount),0) as total FROM payment WHERE status='completed'")->fetch_assoc()['total'];
$response['orders'] = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$response['products'] = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$response['normal_users'] = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='normal'")->fetch_assoc()['count'];
$response['admin_users'] = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='admin'")->fetch_assoc()['count'];
$response['total_accounts'] = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$response['messages'] = $conn->query("SELECT COUNT(*) as count FROM messages WHERE status='new'")->fetch_assoc()['count'];

echo json_encode($response);
?>
