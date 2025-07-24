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

$order_id = $_GET["order_id"];



// Fetch order details
$query = "SELECT * FROM orders WHERE id = ?";
$stmt = $conn->prepare(query: $query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

$que = "SELECT * FROM customer WHERE id = ?";
$stm = $conn->prepare(query: $que);
$stm->bind_param("i", $customer_id);
$stm->execute();
$res = $stm->get_result();
$cust = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        .confirmation-container { width: 50%; margin: auto; text-align: center; padding: 20px; border: 1px solid #ccc; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        .btn { background: blue; color: white; padding: 10px; border: none; cursor: pointer; margin-top: 10px; }
        .popup { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border: 2px solid #333; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); width: 300px; text-align: center; }
        .close-btn { background: red; color: white; padding: 5px 10px; border: none; cursor: pointer; margin-top: 10px; }
    </style>
    <script>
        
        function showPaymentPopup() {
    var paymentMethod = document.getElementById("payment_method").value;
    var popupContent = document.getElementById("popup-content");

    if (paymentMethod === "GPay") {
    popupContent.innerHTML = `
        <h3>GPay Payment</h3>
<form action="payment_success.php" method="POST">
    <input type="hidden" name="order_id" value="<?= $order["id"] ?>">
    <label>Enter GPay Number or UPI ID:</label><br>
    <input type="text" name="upi_input" required><br><br>
    <input type="hidden" name="method" value="GPay">
    <input type="hidden" name="amount" value="<?= $order["total_price"] ?>">
    <button class="close-btn" onclick='processCardPayment("${paymentMethod}")'>Pay Now</button>
</form>

    `;
}

 else if (paymentMethod === "Credit Card") {
        popupContent.innerHTML = `
            <h3>Credit Card Payment</h3>
            <input type='text' id='card_number' placeholder='Card Number'><br>
            <input type='text' id='cvv' placeholder='CVV'><br>
            <button class='close-btn' onclick='processCardPayment("${paymentMethod}")'>Pay Now</button>
        `;
    } 
    else if (paymentMethod === "Debit Card") {
        popupContent.innerHTML = `
            <h3>Debit Card Payment</h3>
            <input type='text' id='card_number' placeholder='Card Number'><br>
            <input type='text' id='cvv' placeholder='CVV'><br>
            <button class='close-btn' onclick='processCardPayment("${paymentMethod}")'>Pay Now</button>
        `;
    } 
    else {
        popupContent.innerHTML = "<h3>Select a payment method first!</h3><button class='close-btn' onclick='closePopup()'>Close</button>";
    }

    document.getElementById("payment-popup").style.display = "block";
}

//for payment Successful
function processCardPayment(paymentMethod) {
    var orderId = <?= json_encode($order["id"]) ?>;
    var amount = <?= json_encode($order["total_price"]) ?>;
    
    fetch("process_payment.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "order_id=" + orderId + "&amount=" + amount + "&payment_method=" + paymentMethod
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "success") {
            window.location.href = "payment_success.php?order_id=" + orderId;
        } else {
            alert("Payment failed! Try again.");
        }
    })
    .catch(error => console.error("Error:", error));
}

function closePopup() {
            document.getElementById("payment-popup").style.display = "none";
        }

    </script>
</head>
<body>
    <div class="confirmation-container">
        <h2>Thank You! Your Order has been Placed.</h2>
        <p>Order ID: <?= $order["id"] ?></p>
        <p>Total Price: Rs <?= number_format($order["total_price"], 2) ?></p>
        <p>Shipping Address: <?= $cust["shipping_address"] ?></p>

        <label for="payment_method"><b>Payment Mode:</b></label>
        <select id="payment_method">
            <option value="">Select Payment Method</option>
            <option value="GPay">GPay</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
        </select>

        <button class="btn" onclick="showPaymentPopup()">Pay Now</button>
        <br><br>
        <a href="index.php" class="btn">Continue Shopping</a>
    </div>

    <!-- Payment Popup -->
    <div id="payment-popup" class="popup">
        <div id="popup-content"></div>
    </div>
</body>
</html>
