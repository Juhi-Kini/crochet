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

// Fetch all patterns
$query = $conn->query("SELECT * FROM pattern_tutorials");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pattern and Tutorials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .header {
            background:rgb(221, 105, 213);
            color: white;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 25px;
        }
        .header a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
            font-size: 20px;
        }
        .page-title {
            
            color: black;
            padding: 10px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
        }
        .pattern-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin: 10px;
            width: 300px;
            text-align: center;
            background: white;
        }
        .pattern-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .download-btn, .rate-btn {
            color:rgb(196, 17, 127); /* Google-style yellow */
            color: white;
            padding: 8px;
            border: none;
            cursor: pointer;
            margin-top: 5px;
        }
        .download-btn:hover, .rate-btn:hover {
            color:rgb(196, 17, 127); /* Google-style yellow */
        }
    </style>
</head>

<body>

<!-- Header -->
<div class="header">
    <div><b>Crocheting</b></div>
    <div>
        <a href="../index.html">Home</a>
        <a href="../chatroom/community.html">Community</a>
        <a href="../shop/index.php">Shop</a>
        <a href="../chatroom/about_us.html">About Us</a>
        <a href="../profile/profile.php">Profile</a>
    </div>
</div>

<!-- Page Title -->
<div class="page-title">Pattern Tutorials</div>

<!-- Pattern Display -->
<div class="container">
    <?php while ($row = $query->fetch_assoc()) { ?>

        <div class="pattern-card">

            <img src="<?= $row['pattern_image'] ?>" alt="Pattern Image">
            <p><b>Pattern Name:</b> <?= $row['pattern_name'] ?></p>

            <p><b>Link:</b> 
    <a href="javascript:void(0);" class="tutorial-link" data-video="<?= $row['tutorial_video'] ?>" style="color: rgb(221, 105, 213);">Link of tutorial</a>
</p>

            <p><b>Rating:</b> <?= getAverageRating($row['id'], $conn) ?> ☆☆☆☆☆</p>
            <form action="rate.php" method="POST">

                <input type="hidden" name="pattern_id" value="<?= $row['id'] ?>">
                <select name="rating">
                    <option value="1">☆</option>
                    <option value="2">☆☆</option>
                    <option value="3">☆☆☆</option>
                    <option value="4">☆☆☆☆</option>
                    <option value="5">☆☆☆☆☆</option>
                </select>
                <button type="submit" class="rate-btn" style="background-color: rgb(221, 105, 213);">Rate this</button>

            </form>
            <form action="download.php" method="POST">
                <input type="hidden" name="video_path" value="<?= $row['tutorial_video'] ?>">
                <button type="submit" class="download-btn" style="background-color: rgb(221, 105, 213);">Download</button>
            </form>
        </div>
    <?php } ?>
</div>
<!-- Video Popup Modal -->
<div id="videoModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <video id="tutorialVideo" controls>
            <source id="videoSource" src="" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
</div>

<style>
/* Modal styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    align-items: center;
    justify-content: center;
}
.modal-content {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    position: relative;
    width: 60%;
    max-width: 800px;
}
.close {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 25px;
    cursor: pointer;
}
video {
    width: 100%;
    max-height: 450px;
}
</style>

<script>
// JavaScript for opening and closing modal
document.addEventListener("DOMContentLoaded", function() {
    let modal = document.getElementById("videoModal");
    let videoElement = document.getElementById("tutorialVideo");
    let videoSource = document.getElementById("videoSource");
    let closeBtn = document.querySelector(".close");

    document.querySelectorAll(".tutorial-link").forEach(link => {
        link.addEventListener("click", function() {
            let videoUrl = this.getAttribute("data-video");
            videoSource.src = videoUrl;
            videoElement.load();
            modal.style.display = "flex";
        });
    });

    closeBtn.addEventListener("click", function() {
        modal.style.display = "none";
        videoElement.pause();
    });

    window.addEventListener("click", function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
            videoElement.pause();
        }
    });
});
</script>

</body>
</html>

<?php
// Function to get average rating
function getAverageRating($pattern_id, $conn) {
    $result = $conn->query("SELECT AVG(rating) as avg_rating FROM ratings WHERE pattern_id = $pattern_id");
    $row = $result->fetch_assoc();
    return round($row['avg_rating'], 1) ?: "No rating yet";
}
?>
