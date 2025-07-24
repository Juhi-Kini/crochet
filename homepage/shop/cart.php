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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_to_cart"])) {
    $product_id = $_POST["product_id"];
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../profile/login.php");
        exit();
    }
    $user_id = $_SESSION['user_id'];
    
    // Check if item is already in cart
    $check_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $check_cart->bind_param("ii", $user_id, $product_id);
    $check_cart->execute();
    $result = $check_cart->get_result();

    if ($result->num_rows > 0) {
        // If product already in cart, update quantity
        $update_cart = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $update_cart->bind_param("ii", $user_id, $product_id);
        $update_cart->execute();
    } else {
        // Insert new product into cart
        $insert_cart = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $insert_cart->bind_param("ii", $user_id, $product_id);
        $insert_cart->execute();
    }
}

header("Location: index.php"); // Redirect to the cart page
exit();
?>
