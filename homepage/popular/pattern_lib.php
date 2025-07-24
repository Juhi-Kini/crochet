<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patterns</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Header Styling */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgb(221, 105, 213);
            padding: 25px 30px;
            color: white;
        }

        .logo {
            font-size: 25px;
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
            font-size: 20px;
            transition: color 0.3s ease-in-out;
        }

        .nav-links a:hover {
            color: rgb(196, 17, 127);
        }

        /* Patterns Container */
        .pattern-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
            justify-content: center;
        }

        .pattern {
            width: 200px;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: transform 0.3s ease-in-out;
        }

        .pattern img {
            width: 100%;
            border-radius: 8px;
            transition: transform 0.3s ease-in-out;
        }

        .pattern:hover {
            transform: translateY(-5px);
        }

        .pattern img:hover {
            transform: scale(1.05);
        }

        .free-label {
            background: green;
            color: white;
            padding: 5px;
            font-size: 12px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 5px;
        }

        /* Download Button Styling */
        .download-btn {
            display: inline-block;
            background-color: rgb(221, 105, 213);
            color: white;
            padding: 8px 15px;
            margin-top: 10px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .download-btn:hover {
            background-color: rgb(196, 17, 127);
        }
    </style>
</head>
<body>

<!-- HEADER SECTION -->
<header class="header">
    <div class="logo">Crocheting</div>
    <ul class="nav-links">
        <li><a href="../index.html">Home</a></li>
        <li><a href="../chatroom/community.html">Community</a></li>
        <li><a href="../shop/index.php">Shop</a></li>
        <li><a href="../chatroom/about_us.html">About Us</a></li>
        <li><a href="../profile/profile.php">Profile</a></li>
    </ul>
</header>

<!-- MAIN CONTENT -->
<h2 style="text-align:center; margin-top: 20px;">Available Patterns</h2>

<div class="pattern-container">
    <?php
    $conn = new mysqli("localhost", "root", "", "juhi");
    $sql = "SELECT * FROM pattern_library ORDER BY id DESC";
    $result = $conn->query($sql);

    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="pattern">';
        echo '<img src="' . $row["image"] . '" alt="' . $row["name"] . '">';
        echo '<h3>' . $row["name"] . '</h3>';
        echo '<span class="free-label">FREE</span><br>';
        echo '<a href="' . $row["pdf"] . '" download class="download-btn">Download PDF</a>';
        echo '</div>';
    }
    ?>
</div>

</body>
</html>
