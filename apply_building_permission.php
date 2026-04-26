<?php
session_start();
include("db/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? "User";
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $business_name = mysqli_real_escape_string($conn, $_POST['business_name']); // Storing project name here
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $type = "Building Permission";
    
    // File upload
    $documentPath = null;
    if (isset($_FILES['document']) && $_FILES['document']['error'] !== UPLOAD_ERR_NO_FILE) {
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
        $uploadDir = "uploads/licenses/";
        
        $absUploadDir = __DIR__ . "/" . $uploadDir;
        if (!is_dir($absUploadDir)) {
            mkdir($absUploadDir, 0777, true);
        }
        
        $fileName = uniqid("build_") . "_" . basename($_FILES["document"]["name"]);
        $targetFilePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES["document"]["tmp_name"], __DIR__ . "/" . $targetFilePath)) {
            $documentPath = $targetFilePath;
        } else {
            $error = "Failed to upload document.";
        }
    } else {
        $error = "Property Blueprint / Registry document is required.";
    }

    if(empty($error)) {
        $query = "INSERT INTO licenses_permissions (user_id, type, business_name, address, document) 
                  VALUES ('$user_id', '$type', '$business_name', '$address', '$documentPath')";
                  
        if (mysqli_query($conn, $query)) {
            $success = "Building Permission application submitted successfully! Reference ID: " . mysqli_insert_id($conn);
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply Building Permission | Citizen Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #2e6bdc, #1f4b8f);">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php"><i class="fa-solid fa-city me-2"></i> Municipal Portal</a>
        <div class="d-flex text-white">
            <span class="me-3">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <a href="apply_permission.php" class="text-white text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Back to Licenses</a>
        </div>
    </div>
</nav>

<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <div class="rounded-circle d-inline-flex justify-content-center align-items-center text-white mb-3" style="width:70px; height:70px; background: linear-gradient(135deg, #1DD1A1, #10AC84); font-size: 2rem;">
                    <i class="fa-regular fa-building"></i>
                </div>
                <h3 class="fw-bold text-dark">Apply for Building Permission</h3>
                <p class="text-muted">Request authorization for new residential or commercial property construction.</p>
            </div>

            <?php if($success): ?>
                <div class="alert alert-success border-0 shadow-sm"><i class="fa-solid fa-check-circle me-2"></i> <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-danger border-0 shadow-sm"><i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold text-muted">Owner / Appplicant Name</label>
                    <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($user_name); ?>" readonly>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold text-muted">Project Name (or Property Type) <span class="text-danger">*</span></label>
                    <input type="text" name="business_name" class="form-control" placeholder="e.g. 2-Story Residential Home" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-muted">Construction Address / Plot Info <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control" rows="3" placeholder="Enter complete physical address of the construction site" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-muted">Upload Property Blueprint / Registry <span class="text-danger">*</span></label>
                    <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.png" required>
                    <div class="form-text text-muted small mt-1"><i class="fa-solid fa-info-circle"></i> Allowed formats: PDF, JPG, PNG (Max size: 5MB)</div>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold" style="background: linear-gradient(135deg, #2e6bdc, #1f4b8f); border:none;">
                    Submit Application <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
