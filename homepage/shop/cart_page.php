<?php

$host = "localhost"; // Change if needed
$user = "root"; // Change your database username
$pass = ""; // Change your database password
$dbname = "juhi"; // Your database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
if (!isset($_SESSION['user_id'])) {
    // User not logged in
    header("Location: ../profile/login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Fetch cart items with product details
$query = "SELECT cart.id, cart.product_id, cart.quantity, products.name, products.price, products.image 
          FROM cart 
          INNER JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <style>
        .cart-container {
            width: 60%;
            margin: auto;
            text-align: center;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .cart-item img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        .remove-btn {
            background: red;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="cart-container">
        <h2>Your Shopping Cart</h2>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <div class='cart-item'>
                    <img src='" . $row['image'] . "' alt='Product'>
                    <span>" . $row['name'] . "</span>
                    <span>Quantity: " . $row['quantity'] . "</span>
                    <span>Rs " . number_format($row['price'], 2) . "</span>
                    <form method='POST' action='remove_from_cart.php'>
                        <input type='hidden' name='cart_id' value='" . $row['id'] . "'>
                        <button type='submit' class='remove-btn'>Remove</button>
                    </form>
                </div>";
            }
        } else {
            echo "<p>Your cart is empty.</p>";
        }
        ?>
        <a href="checkout.php" class="btn"><button>Proceed to Checkout</button></a>
        <div>
        <br>
        <a href="index.php">← Continue Shopping</a>
    </div></div>
</body>
</html>
