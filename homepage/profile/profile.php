<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "juhi");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT username, password, email FROM registerr WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $password, $email);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background-color: #f4f4f4;
      display: flex;
      flex-direction: column; /* Arrange header, title, and main vertically */
      min-height: 100vh; /* Ensure full viewport height */
    }

    .navbar {
      background-color: #fff;
      display: flex;
      justify-content: space-between;
      padding: 2rem 2rem;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      font-size: 20px;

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

    .dashboard-title {
      text-align: center;
      margin: 2rem 0 1rem;
      font-size: 2rem;
      font-weight: bold;
      color: #333;
    }

    .main {
  display: flex;
  justify-content: center;
  align-items: center;
  flex-grow: 1;
  background-color: #f0f0f0; /* Optional */
  padding-bottom: 180px; /* Adjust this value to move the container up */
}

.container {
  border: 2px solid black;
  border-radius: 10px;
  padding: 20px;
  background-color: white;
  box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
  display: flex;
  flex-direction: column;
  align-items: flex-start;
}

    .info p {
      margin-bottom: 10px;
    }

    .info span {
      font-weight: bold;
      display: inline-block;
      width: 80px; /* Adjust width as needed for alignment */
    }

    .logout-button {
      padding: 10px 20px;
      border: 2px solid black;
      border-radius: 20px;
      background-color: rgb(172, 44, 166);
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
      align-self: center; /* Center the button horizontally */
    }

    .logout-button:hover {
      background-color: #c618b4; /* Optional: Add a hover effect */
    }
    </style>
</head>
<body>

  <div class="navbar">
    <div class="logo">Crocheting<span style="color: black;"></span></div>
    <div>
      <a href="../index.html">Home</a>
      <a href="../chatroom/communtiy.html">Community</a>
      <a href="../shop/index.php">Shop</a>
      <a href="../chatroom/about_us.html">About us</a>
      <a href="#">Profile</a>
    </div>
  </div>

  <div class="dashboard-title">Welcome <?php echo htmlspecialchars($username); ?></div>
  <div class="main">
    <div class="container">
      <div class="info">
        <p><span>Username:</span> <?php echo htmlspecialchars($username); ?></p>
        <p><span>Password:</span> <?php echo htmlspecialchars($password); ?></p>
        <p><span>Email:</span> <?php echo htmlspecialchars($email); ?></p>
      </div>
      <button class="logout-button"><a href="logout.php" style="text-decoration: none; color: white;">Logout</a></button>
    </div>
  </div>

</body>
</html>
