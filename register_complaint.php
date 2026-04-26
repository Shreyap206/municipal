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
    } elseif (empty($latitude) || empty($longitude)) {
        $error = "Please search and select a specific location on the Map.";
    } else {
        // Handle image upload if exists
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['image']['type'];
            $fileSize = $_FILES['image']['size'];
            $tmpName = $_FILES['image']['tmp_name'];

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $error = "Upload error code: " . $_FILES['image']['error'];
            } elseif (!in_array($fileType, $allowedTypes)) {
                $error = "Only JPG, PNG, and GIF images are allowed.";
            } elseif ($fileSize > 5 * 1024 * 1024) {
                $error = "Image size should not exceed 5MB.";
            } else {
                $uploadDir = "uploads/complaints/";
                $absUploadDir = __DIR__ . "/" . $uploadDir;
                if (!is_dir($absUploadDir)) {
                    mkdir($absUploadDir, 0777, true);
                }
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = uniqid("complaint_") . "." . $ext;
                $dbImagePath = $uploadDir . $imageName;
                $absImagePath = $absUploadDir . $imageName;

                if (!move_uploaded_file($tmpName, $absImagePath)) {
                    $error = "Failed to move uploaded image. Please check directory permissions.";
                } else {
                    $imagePath = $dbImagePath;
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
                $success = "Complaint successfully registered & sent to administration.";
            } else {
                $error = "Database error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Complaint | Municipal System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

    <style>
        body { 
            background: linear-gradient(135deg, #f4f7f6 0%, #e0e8f5 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #2e6bdc, #1f4b8f);
            padding: 15px 25px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #2e6bdc, #1f4b8f);
            color: white;
            font-weight: 600;
            padding: 12px;
            border-radius: 8px;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(46, 107, 220, 0.3);
            color: white;
        }

        .complaint-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.06);
            padding: 40px;
            margin-top: 40px;
            margin-bottom: 40px;
            border: none;
        }

        .header-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .header-section h2 {
            color: #1f4b8f;
            font-weight: 800;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            background-color: #f8f9fa;
        }

        .form-control:focus, .form-select:focus {
            background-color: white;
            border-color: #2e6bdc;
            box-shadow: 0 0 0 0.25rem rgba(46, 107, 220, 0.15);
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        #map { 
            height: 350px; 
            width: 100%; 
            border-radius: 12px;
            border: 2px solid #5793f7;
            margin-top: 5px;
        }

        .map-instructions {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .coordinates-badge {
            display: inline-block;
            background: #e9ecef;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            color: #495057;
            font-family: monospace;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fa-solid fa-city me-2"></i> DIGITAL MUNICIPAL
        </a>
        <div class="d-flex text-white align-items-center">
            <i class="fa-solid fa-user-circle me-2 fs-4"></i>
            <span class="fw-semibold">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="complaint-card">
                
                <div class="header-section">
                    <h2>Register a Complaint</h2>
                    <p class="text-muted">Help us improve the city. Use the map to pinpoint the exact location.</p>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show border-0" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show border-0" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="title">Complaint Title <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="E.g. Broken street light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="category">Category <span class="text-danger">*</span></label>
                            <select id="category" name="category" class="form-select" required>
                                <option value="">Select a Category</option>
                                <option value="Road Issue">Road Issue</option>
                                <option value="Garbage">Garbage / Sanitation</option>
                                <option value="Water Supply">Water Supply / Leaks</option>
                                <option value="Electricity">Electricity / Lighting</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Detailed Description <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" class="form-control" rows="4" placeholder="Please describe the issue clearly..." required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="date">Date of Incident / Observation <span class="text-danger">*</span></label>
                            <input type="date" id="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="image">Upload Image Proof (Optional)</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-4 mt-2">
                        <label class="form-label mb-0"><i class="fa-solid fa-location-dot text-danger me-2"></i>Pin Exact Location on Map <span class="text-danger">*</span></label>
                        <p class="map-instructions">Use the search icon 🔍 in the map to find your area, then click on the map to place the red pin exactly where the issue is.</p>
                        
                        <div id="map"></div>
                        
                        <div class="coordinates-badge" id="coord-display">
                            Lat: Not Selected | Lng: Not Selected
                        </div>

                        <!-- Hidden inputs to send to database -->
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                    </div>

                    <button type="submit" class="btn btn-submit w-100">
                        <i class="fa-solid fa-paper-plane me-2"></i> Submit Complaint
                    </button>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Leaflet Map Scripts -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
    // Initialize map centered on Nagpur
    let map = L.map('map').setView([21.1458, 79.0882], 12);

    // Load OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker;

    // Handle clicking/tapping on the map to place a pin
    function setPin(latlng) {
        if (marker) {
            map.removeLayer(marker);
        }
        
        // Add dragged and dropped marker
        marker = L.marker(latlng, {draggable: true}).addTo(map);
        
        // Update hidden fields and display text
        updateCoordinates(latlng.lat, latlng.lng);

        // When marker is dragged manually
        marker.on('dragend', function (event) {
            let position = marker.getLatLng();
            updateCoordinates(position.lat, position.lng);
        });
    }

    // Function to populate the inputs
    function updateCoordinates(lat, lng) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        document.getElementById('coord-display').innerHTML = `Lat: ${lat.toFixed(5)} | Lng: ${lng.toFixed(5)}`;
    }

    // Assign click event listener to the map
    map.on('click', function(e) {
        setPin(e.latlng);
    });

    // Add geocoder search control (magnifying glass)
    let geocoder = L.Control.geocoder({
        defaultMarkGeocode: false,
        placeholder: "Search for street, area...",
        collapsed: false // Keep it open for easy discovery
    }).on('markgeocode', function(e) {
        // When a search result is clicked
        let center = e.geocode.center;
        map.setView(center, 15);
        setPin(center);
    }).addTo(map);
    
</script>

</body>
</html>