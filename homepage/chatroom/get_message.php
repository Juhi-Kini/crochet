<?php
include 'db_config.php';

header('Content-Type: application/json');

$result = $conn->query(query: "SELECT id, username, message, reply_to FROM chat_messages ORDER BY timestamp ASC");

$messages = [];

while ($row = $result->fetch_assoc()) {
  $messages[] = $row;
}

echo json_encode($messages);

$conn->close();
?>
