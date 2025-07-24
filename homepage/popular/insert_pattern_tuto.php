<?php
$host = "localhost"; // Change if needed
$user = "root"; // Change your database username
$pass = ""; // Change your database password
$dbname = "juhi"; // Your database name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pattern_name = $_POST['pattern_name'];

    // File upload handling
    $image_path = "";
    $video_path = "";

    if (!empty($_FILES['pattern_image']['name'])) {
        $image_path = "uploads/images/" . basename($_FILES['pattern_image']['name']);
        move_uploaded_file($_FILES['pattern_image']['tmp_name'], $image_path);
    }

    if (!empty($_FILES['tutorial_video']['name'])) {
        $video_path = "uploads/videos/" . basename($_FILES['tutorial_video']['name']);
        move_uploaded_file($_FILES['tutorial_video']['tmp_name'], $video_path);
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO pattern_tutorials (pattern_name, pattern_image, tutorial_video) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $pattern_name, $image_path, $video_path);

    if ($stmt->execute()) {
        header("Location: insert_pattern_tuto.php?success=1");
        exit();
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Crochet Pattern</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    width: 90%;
    max-width: 400px; /* Ensures the container does not get too wide */
    text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            font-weight: bold;
            margin: 10px 0 5px;
            text-align: left;
        }
        input[type="text"],
        input[type="file"] {
            width: calc(100% - 16px); /* Ensures the input stays within the container */
    padding: 8px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    display: block; /* Ensures proper alignment */
    margin-left: auto;
    margin-right: auto;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            justify-content: start;
        }
        .checkbox-group label {
            margin: 0;
            font-weight: normal;
        }
        input[type="submit"] {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background: #218838;
        }
        .message {
            color: green;
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Insert New Crochet Pattern</h2>

        <?php if (isset($_GET['success']) && $_GET['success'] == 1) : ?>
            <p class="message">Pattern added successfully!</p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label>Pattern Name:</label>
            <input type="text" name="pattern_name" required>

            <label>Pattern Image:</label>
            <input type="file" name="pattern_image" accept="image/*" required>

            <label>Tutorial Video:</label>
            <input type="file" name="tutorial_video" accept="video/*" required>

            <input type="submit" value="Insert Pattern">
        </form>
    </div>

</body>
</html>
