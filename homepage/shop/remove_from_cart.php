<?php
session_start();
$host = "localhost"; // Change if needed
$user = "root"; // Change your database username
$pass = ""; // Change your database password
$dbname = "juhi"; // Your database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cart_id = $_POST["cart_id"];

    $delete_cart = $conn->prepare("DELETE FROM cart WHERE id = ?");
    $delete_cart->bind_param("i", $cart_id);
    $delete_cart->execute();
}

header("Location: cart_page.php");
exit();
?>
