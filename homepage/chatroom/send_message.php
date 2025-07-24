<?php
include 'db_config.php';

$username = $_POST['username'];
$message = $_POST['message'];

if (!empty($username) && !empty($message)) {
  $stmt = $conn->prepare("INSERT INTO chat_messages (username, message) VALUES (?, ?)");
  $stmt->bind_param("ss", $username, $message);
  $stmt->execute();
  $stmt->close();
}
$conn->close();
?>
