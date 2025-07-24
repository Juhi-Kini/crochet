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

// Fetch products from database
$conn = new mysqli("localhost", "root", "", "juhi"); // Update DB credentials if needed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crochet Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
            text-align: center;
        }
        h2 {
            color: #333;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .product-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .product-card h3 {
            margin: 10px 0;
            font-size: 18px;
            color: #333;
        }
        .product-card p {
            font-size: 14px;
            color: #777;
        }
        .product-card .price {
            font-size: 16px;
            color: #007bff;
            font-weight: bold;
        }
        .product-card button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px;
            margin-top: 10px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }
        .product-card button:hover {
            background: #0056b3;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #007bff;
            padding: 25px 30px;
            color: white;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
        }

        .nav-links li {
            display: inline;
        }

        .nav-links a {
            text-decoration: none;
            color: white;
            font-size: 19px;
            transition: color 0.3s ease-in-out;
        }

        .nav-links a:hover {
            color: #f4b400; /* Google-style yellow */
        }
        .price {
    font-size: 16px;
    color: #007bff;
    font-weight: bold;
    margin-bottom: 10px; /* Space between price and button */
    display: block;
}

.cart-button {
    width: 100%; /* Ensure the button takes full width */
    text-align: center;
}

.cart-button button {
    background:rgb(15, 220, 252);
    color: white;
    border: none;
    padding: 10px;
    width: 100%;
    cursor: pointer;
    border-radius: 5px;
    font-size: 16px;
    display: block;
}

.cart-button button:hover {
    background: #0056b3;
}

    </style>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>

<!-- HEADER SECTION -->
<header class="header">
    <div class="logo">Crocheting</div>
    <ul class="nav-links">
        <li><a href="../index.html">Home</a></li>
        <li><a href="../chatroom/community.html">Community</a></li>
        <li><a href="index.php">Shop</a></li>
        <li><a href="../chatroom/about_us.html">About Us</a></li>
        <li><a href="../profile/profile.php">Profile</a></li>
    </ul>
</header>


<div class="container">
    <h2>Welcome to Crochet Shop!!!</h2>
    <a href="cart_page.php">🛒 View Cart</a> <!-- Add Cart Link Here -->
    <div class="product-grid">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='product-card'>
                    <img src='" . $row['image'] . "' alt='Product Image'>
                    <h3>" . $row['name'] . "</h3>
                    <span class='price'>Rs " . number_format($row['price'], 2) . "</span>
                    <form method='POST' action='cart.php'>
                        <input type='hidden' name='product_id' value='" . $row['id'] . "'>
                        <div class='cart-button'>
                            <button type='submit' name='add_to_cart'>Add to Cart</button>
                        </div>
                    </form>
                </div>";
            }
        } else {
            echo "<p>No products available.</p>";
        }
        $conn->close();
        ?>
    </div>
</div>

<footer style="background-color: #2d2d2d; color: white; padding: 40px 0 20px; font-family: Arial, sans-serif;">
  <div style="max-width: 1200px; margin: auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 30px; padding: 0 20px;">

    <!-- Column 1: About -->
    <div style="flex: 1 1 250px;">
      <h3 style="font-weight: bold; margin-bottom: 15px;">Crocheting</h3>
      <p style="line-height: 1.6;">
        A welcoming community for crochet lovers of all skill levels to connect, learn, and share their creations.
      </p>
      <div style="display: flex; gap: 15px; margin-top: 20px;">
        <a href="#" style="display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: background-color 0.3s; text-decoration: none;"><i class="fab fa-facebook-f"></i></a>
        <a href="#" style="display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: background-color 0.3s; text-decoration: none;"><i class="fab fa-instagram"></i></a>
        <a href="#" style="display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: background-color 0.3s; text-decoration: none;"><i class="fab fa-pinterest-p"></i></a>
        <a href="#" style="display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: background-color 0.3s; text-decoration: none;"><i class="fab fa-youtube"></i></a>
      </div>
    </div>

    <!-- Column 2: Quick Links -->
    <div style="flex: 1 1 150px;">
      <h3 style="font-weight: bold; margin-bottom: 15px;">Quick Links</h3>
      <ul style="list-style: none; padding: 0; line-height: 1.8;">
        <li><a href="../index.html" style="color: #bbb; text-decoration: none;">Home</a></li>
        <li><a href="../shop/index.php" style="color: #bbb; text-decoration: none;">Shop</a></li>
        <li><a href="../chatroom/community.html" style="color: #bbb; text-decoration: none;">Community</a></li>
        <li><a href="../chatroom/about_us.html" style="color: #bbb; text-decoration: none;">About us</a></li>
        <li><a href="../profile/profile.php" style="color: #bbb; text-decoration: none;">Profile</a></li>
      </ul>
    </div>

    <!-- Column 3: Resources -->
    <div style="flex: 1 1 200px;">
      <h3 style="font-weight: bold; margin-bottom: 15px;">Resources</h3>
      <ul style="list-style: none; padding: 0; line-height: 1.8;">
        <li><a href="../popular/pattern_lib.php" style="color: #bbb; text-decoration: none;">Pattern Library</a></li>
        <li><a href="../popular/stitch_dict.html" style="color: #bbb; text-decoration: none;">Stitch Dictionary</a></li>
        <li><a href="../popular/yarn_hook.html" style="color: #bbb; text-decoration: none;">Yarn and Hook Guides</a></li>
        <li><a href="../popular/pattern_tuto.php" style="color: #bbb; text-decoration: none;">Pattern Tutorials</a></li>
        <li><a href="../popular/pixel_home.php" style="color: #bbb; text-decoration: none;">Pixel Grid</a></li>
      </ul>
    </div>

    <!-- Column 4: Contact -->
    <div style="flex: 1 1 150px;">
      <h3 style="font-weight: bold; margin-bottom: 15px;">Contact</h3>
      <p>crochet@gmail.com</p>
    </div>

  </div>

  <div style="text-align: center; margin-top: 30px; font-size: 14px; color: #ccc;">
    © 2025 Crochet website. All rights reserved.
  </div>
</footer>

</body>
</html>
