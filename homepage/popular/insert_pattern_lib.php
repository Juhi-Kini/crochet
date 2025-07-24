<?php
$conn = new mysqli("localhost", "root", "", "juhi"); // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];

    $image = $_FILES['image']['name'];
    $pdf = $_FILES['pdf']['name'];

    $imagePath = "uploads/images/" . basename($image);
    $pdfPath = "uploads/pdfs/" . basename($pdf);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath) && move_uploaded_file($_FILES['pdf']['tmp_name'], $pdfPath)) {
        $sql = "INSERT INTO pattern_library (name, image, pdf) VALUES ('$name', '$imagePath', '$pdfPath')";
        if ($conn->query($sql)) {
            // Redirect to the same page to prevent form resubmission
            header("Location: insert_pattern_lib.php?success=1");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "File upload failed!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert New Pattern</title>
    <style>
        /* Background styling */
        body {
            margin: 0;
            padding: 0;
            background: url('../img/background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        /* Centered form container */
        .container {
            width: 400px; /* Set a fixed width */
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    margin: 50px auto;
    text-align: center;
        }

        /* Form inputs */
        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        /* Upload buttons */
        input[type="file"], input[type="text"]  {
            width: 100%; /* Make input fields fit inside the container */
    max-width: 100%; /* Prevent overflowing */
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box; /* Includes padding in width calculation */
        }

        /* Submit button */
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            cursor: pointer;
            font-size: 18px;
            border-radius: 5px;
            transition: 0.3s;
        }

        button:hover {
            background: #218838;
        }
        .success-message {
    color: green;
    font-weight: bold;
    background: #d4edda;
    padding: 10px;
    border-radius: 5px;
    text-align: center;
    width: fit-content;
    margin: 20px auto;
    border: 1px solid #c3e6cb;
}


    </style>
</head>
<body>
<?php if (isset($_GET['success'])) { ?>
    <div id="success-message" style="background-color: #d4edda; color: green; padding: 10px; border-radius: 5px; text-align: center; font-weight: bold;">
        Pattern saved successfully!
    </div>
    <script>
        // Remove success parameter from URL after 3 seconds
        setTimeout(() => {
            const url = new URL(window.location.href);
            url.searchParams.delete('success');
            window.history.replaceState({}, document.title, url);
        }, 3000); // 3 seconds delay before removing
    </script>
<?php } ?>

    <div class="container">
        <h2>Insert New Pattern</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Pattern Name" required>
            <input type="file" name="image" accept="image/*"required>
            <input type="file" name="pdf" accept="application/pdf"required>
            <button type="submit" name="submit">Upload Pattern</button>
        </form>
    </div>
    <a href="../admin_panel/products.html">← Go Back to Page</a>

</body>
</html>

