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
$userId = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);
$patternId = $data['id'];
$patternData = json_encode($data['data']);

$sql = "UPDATE pixel_patterns SET pattern_data = ? WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $patternData, $patternId, $userId);
$stmt->execute();

$response = [];
$response['success'] = $stmt->affected_rows >= 0; // allow update with same data
echo json_encode($response);
?>
