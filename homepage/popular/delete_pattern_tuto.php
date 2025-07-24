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

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // Fetch image path
    $query = $conn->prepare("SELECT pattern_image FROM pattern_tutorials WHERE id = ?");
    $query->bind_param("i", $delete_id);
    $query->execute();
    $query->bind_result($image_path);
    $query->fetch();
    $query->close();

    // Delete image file from server
    if (!empty($image_path) && file_exists($image_path)) {
        unlink($image_path);
    }

    // Fetch video path
    $query = $conn->prepare("SELECT tutorial_video FROM pattern_tutorials WHERE id = ?");
    $query->bind_param("i", $delete_id);
    $query->execute();
    $query->bind_result($video_path);
    $query->fetch();
    $query->close();

    // Delete image file from server
    if (!empty($video_path) && file_exists($video_path)) {
        unlink($video_path);
    }


    // Delete pattern from database
    $stmt = $conn->prepare("DELETE FROM pattern_tutorials WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();

    header("Location: delete_pattern_tuto.php");
    exit();
}

// Fetch all patterns
$result = $conn->query("SELECT id, pattern_name, pattern_image FROM pattern_tutorials");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Crochet Patterns</title>
</head>
<body>

    <h2>Delete Crochet Patterns</h2>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <?php while ($row = $result->fetch_assoc()) : ?>
            <div style="border: 1px solid #000; padding: 10px; text-align: center;">
                <strong><?php echo htmlspecialchars($row['pattern_name']); ?></strong><br>
                <img src="<?php echo $row['pattern_image']; ?>" alt="Pattern Image" style="width: 100px; height: 100px;"><br>
                <button onclick="confirmDelete(<?php echo $row['id']; ?>)">Delete</button>
            </div>
        <?php endwhile; ?>
    </div>
    <a href="../admin_panel/products.html">← Go Back to Page</a>

    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this pattern?")) {
                window.location.href = "delete_pattern_tuto.php?delete_id=" + id;
            }
        }
    </script>

</body>
</html>

<?php
$conn->close();
?>
