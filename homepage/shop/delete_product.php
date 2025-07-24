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
    $query = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $query->bind_param("i", $delete_id);
    $query->execute();
    $query->bind_result($image_path);
    $query->fetch();
    $query->close();

    // Delete image file from server
    if (!empty($image_path) && file_exists($image_path)) {
        unlink($image_path);
    }

    // Delete pattern from database
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();

    header("Location: delete_product.php");
    exit();

}

// Fetch all patterns
$result = $conn->query("SELECT id, name, image, price FROM products");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Crochet Products</title>
</head>
<body>

    <h2>Delete Crochet Products</h2>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <?php while ($row = $result->fetch_assoc()) : ?>
            <div style="border: 1px solid #000; padding: 10px; text-align: center;">
                <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                <img src="<?php echo $row['image']; ?>" alt="Product Image" style="width: 100px; height: 100px;"><br>
                <button style="background-color: deeppink" onclick="confirmDelete(<?php echo $row['id']; ?>)">Delete</button>
            </div>
        <?php endwhile; ?>
    </div>
    <a href="../admin_panel/products.html">← Go Back to Page</a>

    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this pattern?")) {
                window.location.href = "delete_product.php?delete_id=" + id;
            }
        }
    </script>

</body>
</html>

<?php
$conn->close();
?>