<?php
$host = "localhost";
$dbname = "juhi";
$username = "root";
$password = ""; // Use your MySQL password here

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
