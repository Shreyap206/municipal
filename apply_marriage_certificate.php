<?php
session_start();
include("db/connection.php");

// Initialize variables for messages
$success = $error = "";

if (!isset($_SESSION['user_id']) && !isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['uid'];
$user_name = $_SESSION['user_name'] ?? 'User';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_application'])) {
    
    // Sanitize husband details
    $husband_name = mysqli_real_escape_string($conn, $_POST['husband_name']);
    $husband_dob = mysqli_real_escape_string($conn, $_POST['husband_dob']);
    $husband_aadhaar = mysqli_real_escape_string($conn, $_POST['husband_aadhaar']);
    
    // Sanitize wife details
    $wife_name = mysqli_real_escape_string($conn, $_POST['wife_name']);
    $wife_dob = mysqli_real_escape_string($conn, $_POST['wife_dob']);
    $wife_aadhaar = mysqli_real_escape_string($conn, $_POST['wife_aadhaar']);

    // Sanitize marriage details
    $marriage_date = mysqli_real_escape_string($conn, $_POST['marriage_date']);
    $marriage_location = mysqli_real_escape_string($conn, $_POST['marriage_location']);

    // Sanitize witness details
    $witness_1_name = mysqli_real_escape_string($conn, $_POST['witness_1_name']);
    $witness_2_name = mysqli_real_escape_string($conn, $_POST['witness_2_name']);

    // Validation
    if(empty($husband_name) || empty($husband_aadhaar) || empty($wife_name) || empty($wife_aadhaar) || empty($marriage_date) || empty($marriage_location)) {
        $error = "Please fill out all the required fields.";
    } elseif(!isset($_POST['declaration'])) {
        $error = "You must agree to the declaration.";
    } else {
        // File Uploads Processing
        $upload_dir = "uploads/marriage/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $uploaded_files = [
            'doc_husband_aadhaar' => '',
            'doc_wife_aadhaar' => '',
            'doc_joint_photo' => '',
            'doc_marriage_proof' => ''
        ];

        $upload_err = false;

        foreach($uploaded_files as $field_name => $val) {
            if(isset($_FILES[$field_name]) && $_FILES[$field_name]['error'] == 0) {
                $ext = strtolower(pathinfo($_FILES[$field_name]['name'], PATHINFO_EXTENSION));
                $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
                if(in_array($ext, $allowed)) {
                    $new_name = $field_name . "_" . time() . "_" . rand(1000,9999) . "." . $ext;
                    move_uploaded_file($_FILES[$field_name]['tmp_name'], $upload_dir . $new_name);
                    $uploaded_files[$field_name] = $upload_dir . $new_name;
                } else {
                    $error = "Invalid file type for $field_name. Only PDF and JPG/PNG allowed.";
                    $upload_err = true;
                    break;
                }
            } else {
                $error = "Please upload all 4 required documents.";
                $upload_err = true;
                break;
            }
        }

        if(!$upload_err) {
            // INSERT INTO database
            $sql = "INSERT INTO marriage_certificates (
                user_id, husband_name, husband_dob, husband_aadhaar, 
                wife_name, wife_dob, wife_aadhaar, 
                marriage_date, marriage_location, 
                witness_1_name, witness_2_name,
                doc_husband_aadhaar, doc_wife_aadhaar, doc_joint_photo, doc_marriage_proof,
                status, applied_date
            ) VALUES (
                '$user_id', '$husband_name', '$husband_dob', '$husband_aadhaar',
                '$wife_name', '$wife_dob', '$wife_aadhaar',
                '$marriage_date', '$marriage_location',
                '$witness_1_name', '$witness_2_name',
                '{$uploaded_files['doc_husband_aadhaar']}', '{$uploaded_files['doc_wife_aadhaar']}', '{$uploaded_files['doc_joint_photo']}', '{$uploaded_files['doc_marriage_proof']}',
                'Pending', NOW()
            )";

            if(mysqli_query($conn, $sql)) {
                $success = "Marriage Certificate application submitted successfully! It is now pending admin review.";
            } else {
                $error = "Failed to submit application: " . mysqli_error($conn);
            }
        }
    }
}

// Fetch history
$history = mysqli_query($conn, "SELECT * FROM marriage_certificates WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for Marriage Certificate | Citizen Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { 
            background: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #2e6bdc, #1f4b8f);
            padding: 15px 25px;
        }

        .page-title {
            color: #1f4b8f;
            font-weight: 800;
            text-align: center;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .form-section {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 25px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            background: #f8fafc;
            padding: 12px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            color: #1f4b8f;
            display: flex;
            align-items: center;
        }

        .section-header i { margin-right: 10px; }

        .section-body { padding: 25px; }

        .form-label {
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            background-color: white;
            border-color: #2e6bdc;
            box-shadow: 0 0 0 3px rgba(46, 107, 220, 0.1);
        }

        .file-upload-bttn {
            background: #0056b3;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            width: 100%;
            margin-bottom: 10px;
            transition: 0.3s;
        }
        .file-upload-bttn:hover { background: #004494; }

        input[type="file"] { display: none; }

        .btn-submit {
            background: #0056b3;
            color: white;
            font-weight: 700;
            padding: 12px 40px;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: 0.3s;
            border: none;
        }
        .btn-submit:hover { background: #004494; transform: translateY(-2px); }

        /* Status badges */
        .status-badge { padding: 6px 12px; border-radius: 30px; font-size: 0.85rem; font-weight: 600; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="apply_certificate.php">
            <i class="fa-solid fa-arrow-left me-2"></i> POST PORTAL
        </a>
        <div class="d-flex text-white align-items-center">
            <i class="fa-solid fa-user-circle me-2 fs-4"></i>
            <span class="fw-semibold">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
        </div>
    </div>
</nav>

<div class="container pb-5">
    
    <h2 class="page-title"><i class="fa-solid fa-ring me-2"></i>Apply for Marriage Certificate</h2>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="mb-5">
        
        <!-- SECTION 1: Husband Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-user-tie"></i> Groom (Husband) Details</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="husband_name" class="form-control" required placeholder="e.g. Rahul Sharma">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="husband_dob" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Aadhaar Number</label>
                        <input type="text" name="husband_aadhaar" class="form-control" required placeholder="12-digit Aadhaar Number">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: Wife Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-user"></i> Bride (Wife) Details</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="wife_name" class="form-control" required placeholder="e.g. Priya Patel">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="wife_dob" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Aadhaar Number</label>
                        <input type="text" name="wife_aadhaar" class="form-control" required placeholder="12-digit Aadhaar Number">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: Marriage Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-church"></i> Marriage Details</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Date of Marriage</label>
                        <input type="date" name="marriage_date" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location of Marriage (Venue / Address)</label>
                        <input type="text" name="marriage_location" class="form-control" required placeholder="City, State, Pincode">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: Witness Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-users"></i> Witnesses</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Witness 1 Full Name</label>
                        <input type="text" name="witness_1_name" class="form-control" required placeholder="First Witness">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Witness 2 Full Name</label>
                        <input type="text" name="witness_2_name" class="form-control" required placeholder="Second Witness">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 5: Upload Documents -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-file-arrow-up"></i> Upload Documents</div>
            <div class="section-body">
                <div class="row g-3 text-center">
                    <div class="col-md-3">
                        <label for="doc_husband_aadhaar" class="file-upload-bttn">Husband Aadhaar</label>
                        <input type="file" name="doc_husband_aadhaar" id="doc_husband_aadhaar" required onchange="updateLabel(this)">
                        <div class="small text-muted" id="lbl_doc_husband_aadhaar">No file chosen</div>
                    </div>
                    <div class="col-md-3">
                        <label for="doc_wife_aadhaar" class="file-upload-bttn">Wife Aadhaar</label>
                        <input type="file" name="doc_wife_aadhaar" id="doc_wife_aadhaar" required onchange="updateLabel(this)">
                        <div class="small text-muted" id="lbl_doc_wife_aadhaar">No file chosen</div>
                    </div>
                    <div class="col-md-3">
                        <label for="doc_joint_photo" class="file-upload-bttn">Joint Photo</label>
                        <input type="file" name="doc_joint_photo" id="doc_joint_photo" required onchange="updateLabel(this)">
                        <div class="small text-muted" id="lbl_doc_joint_photo">No file chosen</div>
                    </div>
                    <div class="col-md-3">
                        <label for="doc_marriage_proof" class="file-upload-bttn">Marriage Proof (Card)</label>
                        <input type="file" name="doc_marriage_proof" id="doc_marriage_proof" required onchange="updateLabel(this)">
                        <div class="small text-muted" id="lbl_doc_marriage_proof">No file chosen</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DECLARATION & SUBMIT -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-check-square"></i> Declaration</div>
            <div class="section-body text-center">
                <div class="form-check d-inline-block text-start mb-4">
                    <input class="form-check-input" type="checkbox" name="declaration" id="declaration" required>
                    <label class="form-check-label fw-semibold text-dark" for="declaration">
                        We hereby declare that the information provided above is true and correct to the best of our knowledge.
                    </label>
                </div><br>
                <button type="submit" name="submit_application" class="btn btn-submit"><i class="fa-solid fa-paper-plane me-2"></i>Submit Application</button>
            </div>
        </div>
    </form>

    <!-- App History -->
    <h4 class="fw-bold text-dark mt-5 mb-4"><i class="fa-solid fa-clock-rotate-left"></i> My Marriage Certificate Applications</h4>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 px-4">Ref ID</th>
                        <th class="py-3">Couple Name</th>
                        <th class="py-3">Marriage Date</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($history) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($history)): ?>
                            <tr>
                                <td class="px-4 fw-bold text-secondary">#MAR-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($row['husband_name']) . ' & ' . htmlspecialchars($row['wife_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['marriage_date'])); ?></td>
                                <td>
                                    <?php if($row['status'] == 'Pending'): ?>
                                        <span class="status-badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> Pending</span>
                                    <?php elseif($row['status'] == 'Approved'): ?>
                                        <span class="status-badge bg-success text-white"><i class="fa-solid fa-check-circle me-1"></i> Approved</span>
                                    <?php else: ?>
                                        <span class="status-badge bg-danger text-white"><i class="fa-solid fa-xmark-circle me-1"></i> Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end px-4">
                                    <?php if($row['status'] == 'Approved'): ?>
                                        <a href="generate_marriage_certificate_pdf.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
                                            <i class="fa-solid fa-download me-1"></i> Download Certificate
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light border rounded-pill text-muted fw-bold" disabled>Processing...</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No applications found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function updateLabel(input) {
        var label_id = "lbl_" + input.id;
        var label = document.getElementById(label_id);
        if(input.files && input.files.length > 0) {
            label.innerText = input.files[0].name;
            label.classList.add("text-success");
            label.classList.remove("text-muted");
        } else {
            label.innerText = "No file chosen";
            label.classList.remove("text-success");
            label.classList.add("text-muted");
        }
    }
</script>
</body>
</html>
