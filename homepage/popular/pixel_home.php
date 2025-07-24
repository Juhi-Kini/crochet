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

$user_id = $_SESSION['user_id'];
$res = $conn->query("SELECT * FROM pixel_patterns WHERE user_id = $user_id");

$patternData = '';
if (isset($_GET['pattern_id'])) {
    $pattern_id = intval($_GET['pattern_id']);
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
    $stmt = $conn->prepare("SELECT data FROM pixel_patterns WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $pattern_id, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->bind_result($patternData);
    $stmt->fetch();
    $stmt->close();
    echo "<script>const loadedPatternId = $pattern_id;</script>";
    echo "<script>const loadedData = " . json_encode($patternData) . ";</script>";
}

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$searchTermSafe = $conn->real_escape_string($searchTerm);

$sql = "SELECT * FROM pixel_patterns WHERE user_id = $user_id";

if (!empty($searchTermSafe)) {
    $sql .= " AND name LIKE '%$searchTermSafe%'";
}

$res = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Pixel Grid</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            
        }
        .pattern {
            display: inline-block;
            margin: 10px;
            border: 1px solid #999;
            padding: 5px;
            cursor: pointer;
            text-align: center;
        }
        /* Top Navigation Bar */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background:rgb(221, 105, 213);
            padding: 25px 30px;
            color: white;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            padding: 0;
        }

        .nav-links li {
            display: inline;
        }

        .nav-links a {
            text-decoration: none;
            color: white;
            font-size: 20px;
            transition: color 0.3s ease-in-out;
        }

        .nav-links a:hover {
            color:rgb(196, 17, 127); /* Google-style yellow */
        }
        /* Search and My Charts Section */
        .top-section {
            display: flex;
            align-items: center;
            margin: 20px;
        }
        .search-bar {
            display: flex;
            align-items: center;
            border: 2px solid black;
            padding: 8px 15px;
            border-radius: 20px;
            width: 200px;
            font-weight: bold;
        }
        .search-bar img {
            width: 20px;
            height: 20px;
            margin-right: 5px;
        }
        .charts-header {
            margin-left: 20px;
            font-size: 30px;
            font-weight: bold;
        }
        /* Filter and Grid Icons */
        
        /* Create New Section */
        .content {
            display: flex;
            align-items: flex-start;
            margin: 20px;
        }
        .create-box {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .create-box .box {
            width: 80px;
            height: 30px;
            border-radius: 20px;
            border: 2px solid black;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 40px;
        }
        .create-box span {
            margin-top: 5px;
        }

  </style>
</head>
<body>
<!-- HEADER SECTION -->
<header class="header">
    <div class="logo">Crocheting</div>
    <ul class="nav-links">
        <li><a href="../index.html">Home</a></li>
        <li><a href="../chatroom/community.html">Community</a></li>
        <li><a href="../shop/index.php">Shop</a></li>
        <li><a href="../chatrooom/about_us.html">About Us</a></li>
        <li><a href="../profile/profile.php">Profile</a></li>
    </ul>
</header>

    <!-- Search and My Charts Section -->
    <div class="top-section">
    <form method="get" style="display: flex; align-items: center;">
    <div class="search-bar">
        <img src="search-logo.png" alt="Search">
        <input type="text" name="search" placeholder="Search" style="border: none; outline: none; background: transparent; font-weight: bold;">
    </div>
</form>
        <div class="charts-header">My Charts</div>
            </div>

    <!-- Create New Section -->
    <div class="content">
        <div class="create-box">
            <a href="pixel_input.php" style="text-decoration: none;">
            <div class="box" style="color: black;">+</div></a>
            <span>create new</span>
        </div>
    </div>

<?php while ($row = $res->fetch_assoc()): ?>
    <div class="pattern" onclick="editPattern(<?= $row['id'] ?>)" data-pattern='<?= htmlspecialchars($row['pattern_data']) ?>'>
    <canvas width="100" height="100" style="border: 1px solid #ccc;"></canvas>
    <div><?= htmlspecialchars($row['name']) ?></div>
</div>
<?php endwhile; ?>

<script>
function editPattern(id) {
    window.location.href = 'pixel_grid.php?id=' + id;
}
function getGridData() {
    const pixels = document.querySelectorAll('.pixel');
    return Array.from(pixels).map(pixel => pixel.style.backgroundColor || 'white');
}


window.onload = () => {
    const patterns = document.querySelectorAll('.pattern');
    patterns.forEach(pattern => {
        const patternData = pattern.getAttribute('data-pattern');
        if (!patternData) return;

        const data = JSON.parse(patternData);
        const canvas = pattern.querySelector('canvas');
        const ctx = canvas.getContext('2d');

        const pixelCount = data.length;
        const gridSize = Math.sqrt(pixelCount); // assuming square grid
        const pixelSize = canvas.width / gridSize;

        for (let i = 0; i < pixelCount; i++) {
            const x = (i % gridSize) * pixelSize;
            const y = Math.floor(i / gridSize) * pixelSize;
            ctx.fillStyle = data[i];
            ctx.fillRect(x, y, pixelSize, pixelSize);
        }
    }); };
</script>

</body>
</html>
