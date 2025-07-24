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

$user_id = $_SESSION['user_id'];

// Fetch cart items and calculate total price
$query = "SELECT cart.quantity, products.name, products.price 
          FROM cart 
          INNER JOIN products ON cart.product_id = products.id 
          WHERE cart.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total_price = 0;
$cart_items = [];

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eee;
            text-align: center;
        }
        .checkout-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: #4B4DAF;
            border-radius: 10px;
            color: white;
        }
        h2, h3 {
            margin-bottom: 10px;
        }
        .order-summary {
            text-align: left;
            padding: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .order-summary p {
            margin: 5px 0;
        }
        label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-size: 14px;
        }
        input, select, textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 5px 0;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            display: block;
            box-sizing: border-box;
        }
        textarea {
            height: 60px;
            resize: none;
        }
        .checkout-btn {
            background: #4ADE80;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Checkout</h2>

    <h3>Order Summary</h3>
    <div class="order-summary">
        <?php foreach ($cart_items as $item): ?>
            <p><?= $item['name'] ?> (x<?= $item['quantity'] ?>) - Rs <?= number_format($item['price'] * $item['quantity'], 2) ?></p>
        <?php endforeach; ?>
        <strong>Total: Rs <?= number_format($total_price, 2) ?></strong>
    </div>

    <form method="POST" action="process_checkout.php" class="checkout-form">
        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Phone Number</label>
        <input type="text" name="phone_number" required>

        <label>Country</label>
        <select name="country" required>
            <option value="">Choose..</option>
            <option value="USA">USA</option>
            <option value="India">India</option>
            <option value="UK">UK</option>
        </select>

        <label>City</label>
        <select name="city" required>
            <option value="">Choose..</option>
            <option value="New York">New York</option>
            <option value="Delhi">Delhi</option>
            <option value="London">London</option>
        </select>

        <label>Shipping Address</label>
        <textarea name="shipping_address" required placeholder="Enter Shipping Address"></textarea>

        <input type="hidden" name="total_price" value="<?= $total_price ?>">

        <button type="submit" class="checkout-btn">Place Order</button>
    </form>
</div>

</body>
</html>
