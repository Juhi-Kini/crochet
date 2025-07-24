<?php
include 'db_connect.php'; // connect to DB
session_start();
$userId = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);
$name = $data['name'];
$patternData = json_encode($data['data']);

$sql = "INSERT INTO pixel_patterns (user_id, name, pattern_data) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iss", $userId, $name, $patternData);
$stmt->execute();

$response = [];
if ($stmt->affected_rows > 0) {
  $response['success'] = true;
  $response['pattern_id'] = $stmt->insert_id; // return the new pattern ID
} else {
  $response['success'] = false;
}
echo json_encode($response);
?>
