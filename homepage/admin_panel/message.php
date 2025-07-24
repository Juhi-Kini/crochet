<?php
// Replace with your DB credentials
$host = 'localhost';
$db = 'juhi';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

$sql = "SELECT name, email, subject, message FROM contact ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <style>
      body {
      font-family: Arial, sans-serif;
      margin: 0;
      background-color: #f4f4f4;
    }

    .navbar {
      background-color: #fff;
      display: flex;
      justify-content: space-between;
      padding: 1rem 2rem;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .navbar a {
      text-decoration: none;
      color: #555;
      margin: 0 1rem;
      font-weight: bold;
    }

    .navbar .logo {
      color: #6b46c1;
      font-weight: bold;
    }

        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: flex-start;
            padding: 20px;
        }
        .contact-box {
            background-color: white;
            border-radius: 15px;
            padding: 20px;
            width: 300px;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }
        .contact-box p {
            margin: 15px 0;
            font-size: 16px;
        }
        .label {
            font-weight: bold;
        }
        .dashboard-title {
      text-align: center;
      margin: 2rem 0 1rem;
      font-size: 2rem;
      font-weight: bold;
      color: #333;
    }

    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">Admin<span style="color: black;">Panel</span></div>
    <div>
      <a href="index.php">Home</a>
      <a href="products.html">Products</a>
      <a href="users.php">Users</a>
      <a href="message.php">Messages</a>
      <a href="profile.html">Profile</a>
    </div>
  </div>
  <div class="dashboard-title">Contact Form Messages</div>

<div class="container">
<?php
if ($result === false) {
    echo "Query failed: " . $conn->error;
} elseif ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<div class="contact-box">';
        echo '<p><span class="label">Username:</span> ' . htmlspecialchars($row['name']) . '</p>';
        echo '<p><span class="label">Email:</span> ' . htmlspecialchars($row['email']) . '</p>';
        echo '<p><span class="label">Subject:</span> ' . htmlspecialchars($row['subject']) . '</p>';
        echo '<p><span class="label">Message:</span> ' . nl2br(htmlspecialchars($row['message'])) . '</p>';
        echo '</div>';
    }
} else {
    echo "<p>No messages found.</p>";
}
?>
</div>

</body>
</html>
