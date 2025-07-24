<?php
$host = "localhost"; // Change if needed
$user = "root"; // Change your database username
$pass = ""; // Change your database password
$dbname = "juhi"; // Your database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pattern_id = $_POST['pattern_id'];
    $rating = $_POST['rating'];

    $stmt = $conn->prepare("INSERT INTO ratings (pattern_id, rating) VALUES (?, ?)");
    $stmt->bind_param("ii", $pattern_id, $rating);
    $stmt->execute();
    $stmt->close();

    header("Location: pattern_tuto.php");
    exit();
}
?>
