<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "juhi");

// Handle delete
if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    $conn->query("DELETE FROM registerr WHERE id = $deleteId");
    echo "<script>alert('User deleted'); window.location='users.php';</script>";
    exit;
}

// Fetch all users
$results = $conn->query("SELECT * FROM registerr");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Card</title>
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
        justify-content: center;
        gap: 20px;
        padding: 20px;
    }

    .card {
        border: 3px solid black;
        border-radius: 15px;
        padding: 30px;
        width: 300px;
        font-family: Arial, sans-serif;
        background: white;
    }

    .btn {
        display: inline-block;
        padding: 10px 25px;
        border: 3px solid black;
        border-radius: 15px;
        text-align: center;
        cursor: pointer;
        margin-top: 20px;
        text-decoration: none;
        color: #6b46c1;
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
  <div class="dashboard-title">User Details</div>

<div class="container">
<?php while ($user = $results->fetch_assoc()) { ?>
    <div class="card">
        <p><strong>User id:</strong> <?= $user['id'] ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <a class="btn" href="users.php?delete_id=<?= $user['id'] ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete user</a>
    </div>
<?php } ?>
</div>
</body>
</html>
