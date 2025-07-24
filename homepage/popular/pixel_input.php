<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $width = (int)$_POST['width'];
    $height = (int)$_POST['height'];

    if ($width > 0 && $width <= 192 && $height > 0 && $height <= 192) {
        $_SESSION['grid_width'] = $width;
        $_SESSION['grid_height'] = $height;
        header('Location: pixel_grid.php');
        exit();
    } else {
        echo "Width and Height must be between 1 and 192.";
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixel Grid Size</title>
    <link rel="icon" type="image/jpg" href="logo.jpg">
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #333; /* Dark background */
            margin: 0;
            
            background-size: cover;
            background-position: center;
        }

        .modal-content {
            
            color: black; /* White modal background */
            padding: 30px 40px;
            width: 500px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            background: #fff;
            border: 2px solid rgb(255, 255, 255);
            backdrop-filter: blur(5px);
        }

        .modal-content p {
            margin-bottom: 20px;
            color: black; /* Slightly darker text */
        }

        .grid-size {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .grid-size input {
            width: 100px;
            padding: 10px;
            border: none;
            outline: none;
            border: 2px solid rgba(0, 0, 0, 0.2);
            border-radius: 100px;
            text-align: center;
            margin: 0 5px; /* Space between inputs and 'x' */
            padding: 30px;
        }

        .grid-size span {
            margin: 0 5px; /* Space around the 'x' */
            color: #333;
            font-weight: bold;
        }

        button {
            background-color: #ff9900; /* Orange button */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #e68a00; /* Darker orange on hover */
        }

    </style>
</head>
<body>

    <div class="modal-content">
    <form method="post">
        <h2>Pixel Grid size</h2>
        <p>(Maximum grid size 192 * 192)</p>
        <div class="grid-size">
            <input type="number" placeholder="64" name="width" max="192" min="1" required>
            <span>X</span>
            <input type="number" placeholder="64" name="height" max="192" min="1" reuqired>
        </div>
        <button style="text-decoration: none; color: black;">Confirm</button>
    </div>
</form>
</body>
</html>