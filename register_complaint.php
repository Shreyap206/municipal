<?php
session_start();
include("db/connection.php");

// Initialize variables for messages
$success = $error = "";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $date = $_POST['date'] ?? date('Y-m-d');

    // Get latitude and longitude
    $latitude = isset($_POST['latitude']) ? floatval($_POST['latitude']) : null;
    $longitude = isset($_POST['longitude']) ? floatval($_POST['longitude']) : null;

    // Validation
    if (empty($title) || empty($category) || empty($description) || empty($date)) {
        $error = "All fields except image are required.";
    } elseif ($latitude === null || $longitude === null) {
        $error = "Please select a location on the map.";
    } else {
        // Handle image upload if exists
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['image']['type'];
            $fileSize = $_FILES['image']['size'];
            $tmpName = $_FILES['image']['tmp_name'];

            if (!in_array($fileType, $allowedTypes)) {
                $error = "Only JPG, PNG, and GIF images are allowed.";
            } elseif ($fileSize > 5 * 1024 * 1024) {
                $error = "Image size should not exceed 5MB.";
            } else {
                $uploadDir = "uploads/complaints/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = uniqid("complaint_") . "." . $ext;
                $imagePath = $uploadDir . $imageName;

                if (!move_uploaded_file($tmpName, $imagePath)) {
                    $error = "Failed to upload image.";
                }
            }
        }

        if (!$error) {
            // Escape strings for SQL
            $titleSQL = mysqli_real_escape_string($conn, $title);
            $categorySQL = mysqli_real_escape_string($conn, $category);
            $descriptionSQL = mysqli_real_escape_string($conn, $description);
            $dateSQL = mysqli_real_escape_string($conn, $date);
            $imageSQL = $imagePath ? "'" . mysqli_real_escape_string($conn, $imagePath) . "'" : "NULL";

            $sql = "INSERT INTO complaints (user_id, title, category, description, complaint_date, status, created_at, leader_id, image, latitude, longitude)
                    VALUES ('$user_id', '$titleSQL', '$categorySQL', '$descriptionSQL', '$dateSQL', 'Pending', NOW(), NULL, $imageSQL, '$latitude', '$longitude')";

            if (mysqli_query($conn, $sql)) {
                $success = "Complaint submitted successfully.";
            } else {
                $error = "Database error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Complaint</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body { font-family: Arial; margin: 0; background: #f4f6f9; }
        .navbar {
            background: #2e6bdc;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
        }
        .navbar a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background: #2e6bdc;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }
        .success { color: green; text-align: center; margin-bottom: 10px; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        label { font-weight: bold; margin-top: 15px; display: block; }
        #map { height: 300px; width: 100%; margin-top: 10px; border: 1px solid #ccc; }
    </style>

    <!-- Google Maps API - replace YOUR_API_KEY -->
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>

    <script>
        let map, marker;

        function initMap() {
            // Default location (center of your city or country)
           const defaultPos = { lat: 21.1458, lng: 79.0882 }; // Nagpur

            map = new google.maps.Map(document.getElementById("map"), {
                center: defaultPos,
                zoom: 12,
            });

            marker = new google.maps.Marker({
                position: defaultPos,
                map: map,
                draggable: true,
            });

            // Set initial input values
            document.getElementById('latitude').value = defaultPos.lat;
            document.getElementById('longitude').value = defaultPos.lng;

            // Update inputs on marker drag end
            marker.addListener('dragend', function() {
                const pos = marker.getPosition();
                document.getElementById('latitude').value = pos.lat();
                document.getElementById('longitude').value = pos.lng();
            });

            // Update marker and inputs on map click
            map.addListener('click', function(event) {
                marker.setPosition(event.latLng);
                document.getElementById('latitude').value = event.latLng.lat();
                document.getElementById('longitude').value = event.latLng.lng();
            });
        }
    </script>

</head>
<body>

<div class="navbar">
    <div>DIGITAL MUNICIPAL SYSTEM</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <span>Welcome, <?php echo htmlspecialchars($user_name); ?></span>
    </div>
</div>

<div class="container">
    <h2>Register Complaint</h2>

    <?php if ($success): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="title">Complaint Title</label>
        <input type="text" id="title" name="title" required>

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <option value="">Select Category</option>
            <option value="Road Issue">Road Issue</option>
            <option value="Garbage">Garbage</option>
            <option value="Water Supply">Water Supply</option>
            <option value="Electricity">Electricity</option>
        </select>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5" required></textarea>

        <label for="date">Date</label>
        <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>

        <label for="location">Select Location on Map</label>
        <div id="map"></div>

        <input type="hidden" name="latitude" id="latitude" required>
        <input type="hidden" name="longitude" id="longitude" required>

        <label for="image">Upload Image</label>
        <input type="file" id="image" name="image" accept="image/*">

        <button type="submit">Submit Complaint</button>
    </form>
</div>

</body>
</html>