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


if (!isset($_SESSION['user_id'])) {
    header("Location: ../profile/login.php");
    exit;
}
$width = $_SESSION['grid_width'] ?? 64;
$height = $_SESSION['grid_height'] ?? 64;

if (isset($_GET['id'])) {
    $pattern_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT pattern_data FROM pixel_patterns WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $pattern_id, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->bind_result($patternData);
    $stmt->fetch();
    $stmt->close();

    echo "<script>const loadedPatternId = $pattern_id;</script>";
    echo "<script>const loadedData = " . json_encode($patternData) . ";</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pixel Grid</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #333;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            overflow: auto;
        }

        #app {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .toolbar, .bottom-toolbar {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 10px 0;
        }

        .toolbar button, .bottom-toolbar button {
            padding: 5px 10px;
            background-color: #444;
            border: none;
            color: #fff;
            cursor: pointer;
            border-radius: 5px;
        }

        .toolbar button:hover, .bottom-toolbar button:hover {
            background-color: #555;
        }

        .main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            width: 100%;
            padding: 10px;
            overflow-x: auto;
        }

        #grid {
            display: grid;
            gap: 1px;
            background-color: #000;
            flex-shrink: 0;
            margin: 0 auto;
        }

        .pixel {
            width: 20px;
            height: 20px;
            border: 1px solid #ccc;
            background: white;
        }

        .color-palette {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-self: center;
            margin-left: auto;
        }

        .color {
            width: 30px;
            height: 30px;
            border: 2px solid #444;
            cursor: pointer;
            border-radius: 5px;
        }

        .color:hover {
            border-color: #fff;
        }

        #customColor::-webkit-color-swatch-wrapper,
        #customColor::-webkit-color-swatch {
            padding: 0;
            border: 2px solid #444;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div id="app" data-width="<?= $width ?>" data-height="<?= $height ?>">
    <div class="toolbar">
        <button onclick="savePattern()">Save Grid</button>
        <button id="importImage">Import Image</button>
        <input type="file" id="imageInput" accept="image/*" hidden>
        <button onclick="exportImage('png')">Export Image</button>
    </div>

    <div class="main-container">
        <div id="grid"></div>

        <div class="color-palette">
            <?php
            $colors = ['white', 'black', 'red', 'green', 'blue', 'yellow', 'purple', 'orange', 'pink', 'brown', 'cyan'];
            foreach ($colors as $color) {
                echo "<div class='color' style='background-color: $color;' data-color='$color'></div>";
            }
            ?>
            <canvas id="paletteCanvas" width="30" height="30" style="border: 2px solid #444; border-radius: 5px; cursor: pointer;"></canvas>
        </div>
    </div>

    <div class="bottom-toolbar">
        <button id="zoomIn">Zoom In</button>
        <button id="zoomOut">Zoom Out</button>
        <button id="undo">Undo</button>
        <button id="redo">Redo</button>
    </div>
</div>

<script>
const app = document.getElementById('app');
const width = parseInt(app.dataset.width);
const height = parseInt(app.dataset.height);
const grid = document.getElementById('grid');
grid.style.gridTemplateColumns = `repeat(${width}, 20px)`;
grid.style.gridTemplateRows = `repeat(${height}, 20px)`;

const colorPalette = document.querySelectorAll('.color');
let selectedColor = 'black';
let history = [];
let redoStack = [];
let savedPatternId = null;

// Create grid pixels
for (let i = 0; i < width * height; i++) {
    const pixel = document.createElement('div');
    pixel.className = 'pixel';
    pixel.onclick = () => {
        const previousColor = pixel.style.backgroundColor || 'white';
        pixel.style.backgroundColor = selectedColor;
        history.push({ cell: pixel, previousColor });
        redoStack = [];
    };
    grid.appendChild(pixel);
}

// Save pattern logic
function getGridData() {
    const pixels = document.querySelectorAll('.pixel');
    return Array.from(pixels).map(p => p.style.backgroundColor || 'white');
}

function savePattern() {
    const gridData = getGridData();
    let patternName;

    if (!savedPatternId) {
        patternName = prompt("Enter pattern name:");
        if (!patternName) return;
        fetch('save_pattern.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name: patternName, data: gridData })
        })
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                alert("Pattern saved!");
                savedPatternId = result.pattern_id;
            } else {
                alert("Save failed.");
            }
        });
    } else {
        fetch('update_pattern.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: savedPatternId, data: gridData })
        })
        .then(res => res.json())
        .then(result => {
            alert(result.success ? "Changes updated!" : "Update failed.");
        });
    }
}

// Import image and fill grid
document.getElementById('importImage').onclick = () => document.getElementById('imageInput').click();

document.getElementById('imageInput').onchange = (e) => {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (event) {
        const img = new Image();
        img.onload = function () {
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, width, height);
            const imageData = ctx.getImageData(0, 0, width, height).data;
            const pixels = document.querySelectorAll('.pixel');
            for (let i = 0; i < width * height; i++) {
                const [r, g, b] = [imageData[i * 4], imageData[i * 4 + 1], imageData[i * 4 + 2]];
                pixels[i].style.backgroundColor = `rgb(${r},${g},${b})`;
            }
        };
        img.src = event.target.result;
    };
    reader.readAsDataURL(file);
};

function exportImage(type = 'png') {
    const canvas = document.querySelector('canvas');
    if (!canvas) return alert("Canvas not found!");

    const link = document.createElement('a');
    const filename = prompt("Enter file name:", "pixel-art");
    if (!filename) return;

    link.download = filename + '.' + type;
    link.href = canvas.toDataURL("image/" + type);
    link.click();
}

// Color picker handlers
colorPalette.forEach(color => {
    color.onclick = () => selectedColor = color.dataset.color;
});

// Undo / Redo
document.getElementById('undo').onclick = () => {
    const last = history.pop();
    if (last) {
        redoStack.push({ cell: last.cell, previousColor: last.cell.style.backgroundColor });
        last.cell.style.backgroundColor = last.previousColor;
    }
};

document.getElementById('redo').onclick = () => {
    const redo = redoStack.pop();
    if (redo) {
        history.push({ cell: redo.cell, previousColor: redo.cell.style.backgroundColor });
        redo.cell.style.backgroundColor = redo.previousColor;
    }
};

// Zoom controls
let zoom = 1;
document.getElementById('zoomIn').onclick = () => {
    zoom += 0.1;
    grid.style.transform = `scale(${zoom})`;
};
document.getElementById('zoomOut').onclick = () => {
    zoom = Math.max(0.5, zoom - 0.1);
    grid.style.transform = `scale(${zoom})`;
};

// Rainbow Palette Canvas
const paletteCanvas = document.getElementById('paletteCanvas');
const ctx = paletteCanvas.getContext('2d');

function createColorPalette() {
    const gradient = ctx.createLinearGradient(0, 0, paletteCanvas.width, 0);
    gradient.addColorStop(0, 'red');
    gradient.addColorStop(0.17, 'yellow');
    gradient.addColorStop(0.34, 'lime');
    gradient.addColorStop(0.51, 'cyan');
    gradient.addColorStop(0.68, 'blue');
    gradient.addColorStop(0.85, 'magenta');
    gradient.addColorStop(1, 'red');
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, paletteCanvas.width, paletteCanvas.height);

    const brightness = ctx.createLinearGradient(0, 0, 0, paletteCanvas.height);
    brightness.addColorStop(0, 'rgba(255,255,255,1)');
    brightness.addColorStop(0.5, 'rgba(255,255,255,0)');
    brightness.addColorStop(0.5, 'rgba(0,0,0,0)');
    brightness.addColorStop(1, 'rgba(0,0,0,1)');
    ctx.fillStyle = brightness;
    ctx.fillRect(0, 0, paletteCanvas.width, paletteCanvas.height);
}

paletteCanvas.onclick = (e) => {
    const rect = paletteCanvas.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    const pixel = ctx.getImageData(x, y, 1, 1).data;
    selectedColor = `rgb(${pixel[0]}, ${pixel[1]}, ${pixel[2]})`;
    alert(`Selected color: ${selectedColor}`);
};

createColorPalette();

window.addEventListener("load", () => {
  const grid = document.getElementById("grid-container");
  grid.scrollTop = (grid.scrollHeight - grid.clientHeight) / 2;
  grid.scrollLeft = (grid.scrollWidth - grid.clientWidth) / 2;
});

if (typeof loadedData !== 'undefined') {
    const colors = JSON.parse(loadedData);
    const pixels = document.querySelectorAll('.pixel');
    colors.forEach((color, index) => {
        if (pixels[index]) {
            pixels[index].style.backgroundColor = color;
        }
    });
    savedPatternId = loadedPatternId;
}

</script>
</body>
</html>
