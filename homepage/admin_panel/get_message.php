<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "juhi";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

header('Content-Type: application/json');

$result = $conn->query(query: "SELECT id, username, message, reply_to FROM chat_messages ORDER BY timestamp ASC");

$messages = [];

while ($row = $result->fetch_assoc()) {
  $messages[] = $row;
}

echo json_encode($messages);

$conn->close();
?>
