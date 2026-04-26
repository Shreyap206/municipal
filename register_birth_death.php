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
    $reg_type = trim($_POST['reg_type']);
    $person_name = trim($_POST['person_name']);
    $gender = trim($_POST['gender']);
    $event_date = trim($_POST['event_date']);
    $father_name = trim($_POST['father_name']);
    $mother_name = trim($_POST['mother_name']);
    $place_of_event = trim($_POST['place_of_event']);
    $contact_number = trim($_POST['contact_number']);
    
    // Optional (mostly for death)
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

    // Simple Validation
    if (empty($reg_type) || empty($person_name) || empty($gender) || empty($event_date) || empty($place_of_event)) {
        $error = "Please fill all required fields.";
    } else {
        // Escape strings for SQL
        $regTypeSQL = mysqli_real_escape_string($conn, $reg_type);
        $personSQL = mysqli_real_escape_string($conn, $person_name);
        $genderSQL = mysqli_real_escape_string($conn, $gender);
        $dateSQL = mysqli_real_escape_string($conn, $event_date);
        $fatherSQL = mysqli_real_escape_string($conn, $father_name);
        $motherSQL = mysqli_real_escape_string($conn, $mother_name);
        $placeSQL = mysqli_real_escape_string($conn, $place_of_event);
        $contactSQL = mysqli_real_escape_string($conn, $contact_number);
        $reasonSQL = mysqli_real_escape_string($conn, $reason);

        $dup_check = mysqli_query($conn, "SELECT reg_id FROM birth_death_registrations WHERE user_id='$user_id' AND reg_type='$regTypeSQL' AND person_name='$personSQL' AND event_date='$dateSQL'");
        if(mysqli_num_rows($dup_check) > 0) {
            $error = "You are already registered for a $reg_type certificate for this exact person and date.";
        } else {
            // Handle File Upload
            $proof_doc = "";
            if (isset($_FILES['proof_document']) && $_FILES['proof_document']['error'] == 0) {
                $ext = pathinfo($_FILES['proof_document']['name'], PATHINFO_EXTENSION);
                $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
                if (in_array(strtolower($ext), $allowed)) {
                    $proof_doc = "proof_" . time() . "_" . rand(1000,9999) . "." . $ext;
                    if (!is_dir("uploads")) mkdir("uploads", 0777, true);
                    move_uploaded_file($_FILES['proof_document']['tmp_name'], "uploads/" . $proof_doc);
                } else {
                    $error = "Invalid file type. Only PDF and Image formats are allowed.";
                }
            }

            if(empty($error)){
                $sql = "INSERT INTO birth_death_registrations 
                        (user_id, reg_type, person_name, gender, event_date, father_name, mother_name, place_of_event, reason, contact_number, status, applied_date, proof_document)
                        VALUES 
                        ('$user_id', '$regTypeSQL', '$personSQL', '$genderSQL', '$dateSQL', '$fatherSQL', '$motherSQL', '$placeSQL', '$reasonSQL', '$contactSQL', 'Pending', NOW(), '$proof_doc')";
        
                if (mysqli_query($conn, $sql)) {
                    $reg_id = mysqli_insert_id($conn);
                    $success = "$reg_type registration successfully submitted for review.";
                    $success .= " <div class='mt-2'><a href='print_receipt.php?id=$reg_id' target='_blank' class='btn btn-light btn-sm fw-bold border'><i class='fa-solid fa-print me-1'></i> Print Application Receipt</a></div>";
                } else {
                    $error = "Database error: " . mysqli_error($conn);
                }
            }
        }


    }
}

// Fetch history
$history = mysqli_query($conn, "SELECT * FROM birth_death_registrations WHERE user_id='$user_id' ORDER BY reg_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Birth/Death | Municipal System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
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

        .form-card {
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

        .nav-tabs .nav-link {
            border-radius: 10px 10px 0 0;
            font-weight: 600;
            color: #6c757d;
        }
        
        .nav-tabs .nav-link.active {
            color: #1f4b8f;
            border-bottom: 3px solid #1f4b8f;
            background-color: transparent;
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
            <div class="form-card">
                
                <div class="header-section">
                    <h2><i class="fa-solid fa-file-pen me-2"></i> Registration Portal</h2>
                    <p class="text-muted">Register a Birth or Death for official municipal records.</p>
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

                <ul class="nav nav-tabs nav-fill mb-4" id="registrationTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="birth-tab" data-bs-toggle="tab" data-bs-target="#birth" type="button" role="tab" onclick="setRegType('Birth')">
                            <i class="fa-solid fa-baby me-1"></i> Birth Registration
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="death-tab" data-bs-toggle="tab" data-bs-target="#death" type="button" role="tab" onclick="setRegType('Death')">
                            <i class="fa-solid fa-bed me-1"></i> Death Registration
                        </button>
                    </li>
                </ul>

                <form method="POST" enctype="multipart/form-data">
                    <!-- Hidden field to store type -->
                    <input type="hidden" name="reg_type" id="reg_type" value="Birth">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="person_name" id="name_label">Name of Child <span class="text-danger">*</span></label>
                            <input type="text" id="person_name" name="person_name" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
                            <select id="gender" name="gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="event_date" id="date_label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" id="event_date" name="event_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="place_of_event" id="place_label">Place of Birth (Hospital/Home) <span class="text-danger">*</span></label>
                            <input type="text" id="place_of_event" name="place_of_event" class="form-control" placeholder="Hospital or Address" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="father_name">Father's Full Name</label>
                            <input type="text" id="father_name" name="father_name" class="form-control" placeholder="Father's Name">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="mother_name">Mother's Full Name</label>
                            <input type="text" id="mother_name" name="mother_name" class="form-control" placeholder="Mother's Name">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="contact_number">Applicant Contact Number <span class="text-danger">*</span></label>
                            <input type="text" id="contact_number" name="contact_number" class="form-control" placeholder="10-digit mobile number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="proof_document">Upload Proof Document <span class="text-muted small">(PDF/JPG/PNG)</span></label>
                            <input type="file" id="proof_document" name="proof_document" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4" id="reason_container" style="display: none;">
                        <label class="form-label" for="reason">Reason / Cause of Death</label>
                        <textarea id="reason" name="reason" class="form-control" rows="2" placeholder="Cause of death (if known)"></textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="dashboard.php" class="btn btn-light px-4 rounded-pill fw-bold">Cancel</a>
                        <button type="submit" class="btn btn-submit px-5 rounded-pill shadow-sm">
                            <i class="fa-solid fa-paper-plane me-2"></i> Submit Application
                        </button>
                    </div>
                    
                </form>
            </div>
            
            <!-- App History -->
            <h4 class="fw-bold text-dark mt-5 mb-4 align-self-start w-100"><i class="fa-solid fa-clock-rotate-left"></i> My Registration History</h4>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5 w-100">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 px-4">Ref ID</th>
                                <th class="py-3">Type</th>
                                <th class="py-3">Name / Date</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-end px-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($history) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($history)): ?>
                                    <tr>
                                        <td class="px-4 fw-bold text-secondary">#REG-<?php echo str_pad($row['reg_id'], 4, '0', STR_PAD_LEFT); ?></td>
                                        <td><span class="badge bg-<?php echo $row['reg_type'] == 'Birth' ? 'primary' : 'dark'; ?>"><?php echo htmlspecialchars($row['reg_type']); ?></span></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['person_name']); ?></strong><br>
                                            <span class="small text-muted"><i class="fa-regular fa-calendar me-1"></i> <?php echo date('d M Y', strtotime($row['event_date'])); ?></span>
                                        </td>
                                        <td>
                                            <?php if($row['status'] == 'Pending'): ?>
                                                <span class="badge rounded-pill bg-warning text-dark px-3 py-2"><i class="fa-solid fa-clock me-1"></i> Pending</span>
                                            <?php elseif($row['status'] == 'Approved'): ?>
                                                <span class="badge rounded-pill bg-success text-white px-3 py-2"><i class="fa-solid fa-check-circle me-1"></i> Approved</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-danger text-white px-3 py-2"><i class="fa-solid fa-xmark-circle me-1"></i> Rejected</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end px-4">
                                            <?php if($row['status'] == 'Approved'): ?>
                                                <a href="generate_registration_pdf.php?id=<?php echo $row['reg_id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
                                                    <i class="fa-solid fa-download me-1"></i> Download
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-light border rounded-pill text-muted fw-bold" disabled>Processing...</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">No registrations found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function setRegType(type) {
        document.getElementById('reg_type').value = type;
        
        let nameLabel = document.getElementById('name_label');
        let dateLabel = document.getElementById('date_label');
        let placeLabel = document.getElementById('place_label');
        let reasonContainer = document.getElementById('reason_container');

        if (type === 'Birth') {
            nameLabel.innerHTML = 'Name of Child <span class="text-danger">*</span>';
            dateLabel.innerHTML = 'Date of Birth <span class="text-danger">*</span>';
            placeLabel.innerHTML = 'Place of Birth (Hospital/Home) <span class="text-danger">*</span>';
            reasonContainer.style.display = 'none';
        } else {
            nameLabel.innerHTML = 'Name of Deceased <span class="text-danger">*</span>';
            dateLabel.innerHTML = 'Date of Death <span class="text-danger">*</span>';
            placeLabel.innerHTML = 'Place of Death <span class="text-danger">*</span>';
            reasonContainer.style.display = 'block';
        }
    }
</script>

</body>
</html>
