<?php
// Database configuration
$host = 'localhost';     // or 127.0.0.1
$db   = 'juhi';
$user = 'root'; // change this to your DB username
$pass = ''; // change this to your DB password

// Create DB connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve data
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $subject = htmlspecialchars(trim($_POST["subject"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO contact (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    // Execute and give feedback
    if ($stmt->execute()) {
        echo "<script>
            alert('Your message has been sent successfully!');
            window.location.href = 'about_us.html';
        </script>";
        exit();
    }
    
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();

$conn->close();
?>
