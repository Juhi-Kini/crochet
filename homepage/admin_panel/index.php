<?php
// Connect to DB
$conn = new mysqli("localhost", "root", "", "juhi");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch totals
$pending_total = 0;

$completed_query = $conn->query("SELECT SUM(amount) as total FROM payment WHERE status = 'Success'");
$completed_total = $completed_query->fetch_assoc()['total'] ?? 0;

$order_count_query = $conn->query("SELECT COUNT(*) as count FROM orders");
$order_count = $order_count_query->fetch_assoc()['count'];

$product_count_query = $conn->query("SELECT COUNT(*) as count FROM products");
$product_count = $product_count_query->fetch_assoc()['count'];

$normal_users_query = $conn->query("SELECT COUNT(*) as count FROM registerr");
$normal_users = $normal_users_query->fetch_assoc()['count'];

$admin_users = 1;

$total_accounts_query = $conn->query("SELECT COUNT(*) as count FROM registerr");
$total_accounts = $total_accounts_query->fetch_assoc()['count'];

$messages_query = $conn->query("SELECT COUNT(*) as count FROM contact");
$new_messages = $messages_query->fetch_assoc()['count'];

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

    .dashboard-title {
      text-align: center;
      margin: 2rem 0 1rem;
      font-size: 2rem;
      font-weight: bold;
      color: #333;
    }

    .dashboard {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1.5rem;
      padding: 0 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }

    .box {
      background: #fff;
      padding: 1.5rem;
      text-align: center;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      transition: 0.3s;
    }

    .box:hover {
      transform: scale(1.03);
    }

    .amount {
      font-size: 1.8rem;
      font-weight: bold;
      color: #6b46c1;
      margin-bottom: 1rem;
    }

    .label {
      color: #6b46c1;
      font-weight: 500;
      background-color: #f0e7ff;
      padding: 0.5rem 1rem;
      border-radius: 5px;
      display: inline-block;
    }
    /* 2) The pop‑over itself (hidden by default) */
    .profile-popover {
      display: none;
      position: absolute;
      top: 120%;      /* drop it just below the icon */
      right: 0;       /* align its right edge with the icon */
      width: 220px;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 12px;
      z-index: 100;
    }

    /* little arrow pointing up */
    .profile-popover::before {
      content: "";
      position: absolute;
      top: -8px;
      right: 12px;
      border-width: 8px;
      border-style: solid;
      border-color: transparent transparent #ccc transparent;
    }
    .profile-popover::after {
      content: "";
      position: absolute;
      top: -7px;
      right: 12px;
      border-width: 7px;
      border-style: solid;
      border-color: transparent transparent #fff transparent;
    }

    /* show when .active */
    .profile-container.active .profile-popover {
      display: block;
    }

    .profile-popover p {
      margin: 6px 0;
      font-size: 14px;
      color: #333;
    }
    .profile-popover p span {
      font-weight: bold;
      color: #555;
    }

    .logout-btn {
      display: block;
      margin-top: 10px;
      text-align: center;
      padding: 8px 0;
      background: #d64417;
      color: #fff;
      text-decoration: none;
      border-radius: 4px;
      font-size: 14px;
    }
    .logout-btn:hover {
      background: #b83e14;
    }

    /* reset the icon button */
    #profileBtn {
      background: none;
      border: none;
      cursor: pointer;
      padding: 4px;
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

  <div class="dashboard-title">DASHBOARD</div>

  <div class="dashboard">
    <div class="box">
      <div class="amount">Rs<?= number_format($pending_total, 2) ?>/–</div>
      <div class="label">total pendings</div>
    </div>
    <div class="box">
      <div class="amount">Rs<?= number_format($completed_total, 2) ?>/–</div>
      <div class="label">completed payments</div>
    </div>
    <div class="box">
      <div class="amount"><?= $order_count ?></div>
      <div class="label">order placed</div>
    </div>
    <div class="box">
      <div class="amount"><?= $product_count ?></div>
      <div class="label">products added</div>
    </div>
    <div class="box">
      <div class="amount"><?= $normal_users ?></div>
      <div class="label">normal users</div>
    </div>
    <div class="box">
      <div class="amount"><?= $admin_users ?></div>
      <div class="label">admin users</div>
    </div>
    <div class="box">
      <div class="amount"><?= $total_accounts ?></div>
      <div class="label">total accounts</div>
    </div>
    <div class="box">
      <div class="amount"><?= $new_messages ?></div>
      <div class="label">new messages</div>
    </div>
  </div>

</body>
</html>
