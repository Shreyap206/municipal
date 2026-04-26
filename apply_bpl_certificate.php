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
    
    // Sanitize basic details
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $aadhaar = mysqli_real_escape_string($conn, $_POST['aadhaar']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $father_husband_name = mysqli_real_escape_string($conn, $_POST['father_husband_name']);

    // Sanitize address details
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    $house_no = mysqli_real_escape_string($conn, $_POST['house_no']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $is_permanent_address = isset($_POST['is_permanent_address']) ? 1 : 0;

    // Sanitize family details
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $total_members = (int)$_POST['total_members'];
    $annual_income = (float)$_POST['annual_income'];
    $is_govt_employee = mysqli_real_escape_string($conn, $_POST['is_govt_employee']);
    $govt_employee_details = mysqli_real_escape_string($conn, $_POST['govt_employee_details']);
    $ration_card_no = mysqli_real_escape_string($conn, $_POST['ration_card_no']);
    $ration_card_type = mysqli_real_escape_string($conn, $_POST['ration_card_type']);
    $ration_card_applicant = mysqli_real_escape_string($conn, $_POST['ration_card_applicant']);
    $ration_card_reason = mysqli_real_escape_string($conn, $_POST['ration_card_reason']);

    // Sanitize economic information
    $sources = isset($_POST['source_of_income']) ? implode(", ", $_POST['source_of_income']) : "";
    $source_of_income = mysqli_real_escape_string($conn, $sources);
    $type_of_house = mysqli_real_escape_string($conn, $_POST['type_of_house']);
    $ownership_of_house = mysqli_real_escape_string($conn, $_POST['ownership_of_house']);
    $pays_income_tax = mysqli_real_escape_string($conn, $_POST['pays_income_tax']);

    // Validation
    if(empty($full_name) || empty($mobile) || empty($aadhaar) || empty($annual_income) || empty($ration_card_no)) {
        $error = "Please fill out all the required fields marked with *.";
    } elseif(!isset($_POST['declaration'])) {
        $error = "You must select the declaration checkbox to proceed.";
    } else {
        // File Uploads Processing
        $upload_dir = "uploads/bpl/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $uploaded_files = [
            'doc_aadhaar' => '',
            'doc_ration' => '',
            'doc_income' => '',
            'doc_other' => ''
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
                // optional check if some are not strictly required, but usually BPL needs all 4 or 3
                if($field_name != 'doc_other') {
                    $error = "Please upload all required mandatory documents.";
                    $upload_err = true;
                    break;
                }
            }
        }

        if(!$upload_err) {
            // INSERT INTO database
            $sql = "INSERT INTO bpl_certificates (
                user_id, full_name, dob, gender, mobile, aadhaar, email, father_husband_name,
                state, district, taluka, village, house_no, pincode, is_permanent_address,
                category, total_members, annual_income, is_govt_employee, govt_employee_details,
                ration_card_no, ration_card_type, ration_card_applicant, ration_card_reason,
                source_of_income, type_of_house, ownership_of_house, pays_income_tax,
                doc_aadhaar, doc_ration, doc_income, doc_other,
                status, applied_date
            ) VALUES (
                '$user_id', '$full_name', '$dob', '$gender', '$mobile', '$aadhaar', '$email', '$father_husband_name',
                '$state', '$district', '$taluka', '$village', '$house_no', '$pincode', '$is_permanent_address',
                '$category', '$total_members', '$annual_income', '$is_govt_employee', '$govt_employee_details',
                '$ration_card_no', '$ration_card_type', '$ration_card_applicant', '$ration_card_reason',
                '$source_of_income', '$type_of_house', '$ownership_of_house', '$pays_income_tax',
                '{$uploaded_files['doc_aadhaar']}', '{$uploaded_files['doc_ration']}', '{$uploaded_files['doc_income']}', '{$uploaded_files['doc_other']}',
                'Pending', NOW()
            )";

            if(mysqli_query($conn, $sql)) {
                $success = "BPL Certificate application submitted successfully! It is now pending admin review.";
            } else {
                $error = "Failed to submit application: " . mysqli_error($conn);
            }
        }
    }
}

// Fetch history
$history = mysqli_query($conn, "SELECT * FROM bpl_certificates WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for BPL Certificate | Citizen Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; }
        .navbar { background: linear-gradient(135deg, #2e6bdc, #1f4b8f); padding: 15px 25px; }
        .page-title { color: #1f4b8f; font-weight: 800; text-align: center; margin-top: 30px; margin-bottom: 5px; }
        .form-section { background: white; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 25px; overflow: hidden; }
        .section-header { background: #f8fafc; padding: 12px 20px; border-bottom: 1px solid #e2e8f0; font-weight: 700; color: #1f4b8f; display: flex; align-items: center; }
        .section-header i { margin-right: 10px; }
        .section-body { padding: 25px; }
        .form-label { font-weight: 600; color: #475569; font-size: 0.85rem; }
        .form-label .req { color: red; margin-left: 2px;}
        .form-control, .form-select { border-radius: 8px; padding: 10px 15px; background-color: #f8fafc; border: 1px solid #cbd5e1; font-size: 0.95rem; }
        .form-control:focus, .form-select:focus { background-color: white; border-color: #2e6bdc; box-shadow: 0 0 0 3px rgba(46, 107, 220, 0.1); }
        .file-upload-bttn { background: transparent; color: #0d6efd; border: none; padding: 0; cursor: pointer; font-weight: 600; font-size: 0.85rem; text-decoration: none; transition: 0.3s; }
        .file-upload-bttn:hover { text-decoration: underline; color: #004494; }
        input[type="file"] { display: none; }
        .btn-submit { background: #0056b3; color: white; font-weight: 700; padding: 12px 40px; border-radius: 8px; font-size: 1.1rem; transition: 0.3s; border: none; width: auto; min-width: 250px; display: inline-flex; justify-content: center; align-items: center;}
        .btn-submit:hover { background: #004494; transform: translateY(-2px); }
        .status-badge { padding: 6px 12px; border-radius: 30px; font-size: 0.85rem; font-weight: 600; }
        
        .upload-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            background: #f8fafc;
            display: flex;
            align-items: center;
        }
        .upload-icon {
            font-size: 1.5rem;
            color: #0d6efd;
            margin-right: 15px;
            background: #e9ecef;
            padding: 10px 15px;
            border-radius: 8px;
        }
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
    
    <h2 class="page-title">Apply for BPL Certificate</h2>
    <p class="text-center text-muted mb-5">Below information is required to apply for BPL (Below Poverty Line) Certificate.</p>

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
        
        <!-- SECTION 1: Personal Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-user"></i> 1. Personal Details</div>
            <div class="section-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Full Name of Applicant <span class="req">*</span></label>
                        <input type="text" name="full_name" class="form-control" placeholder="Enter full name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date of Birth <span class="req">*</span></label>
                        <input type="date" name="dob" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Gender <span class="req">*</span></label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mobile Number <span class="req">*</span></label>
                        <input type="text" name="mobile" class="form-control" placeholder="Enter mobile number" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Aadhaar Number <span class="req">*</span></label>
                        <input type="text" name="aadhaar" class="form-control" placeholder="Enter Aadhaar number" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email ID (optional)</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email id">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Father's / Husband's Name <span class="req">*</span></label>
                        <input type="text" name="father_husband_name" class="form-control" placeholder="Enter father's / husband's name" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: Address Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-house-user"></i> 2. Address Details</div>
            <div class="section-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label">State <span class="req">*</span></label>
                        <select name="state" class="form-select" required>
                            <option value="Maharashtra">Maharashtra</option>
                            <option value="Gujarat">Gujarat</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">District <span class="req">*</span></label>
                        <select name="district" class="form-select" required>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Pune">Pune</option>
                            <option value="Nashik">Nashik</option>
                            <option value="Nagpur">Nagpur</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Taluka / City <span class="req">*</span></label>
                        <input type="text" name="taluka" class="form-control" placeholder="Enter taluka / city" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Village / Area <span class="req">*</span></label>
                        <input type="text" name="village" class="form-control" placeholder="Enter village / area" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">House No. / Building Name <span class="req">*</span></label>
                        <input type="text" name="house_no" class="form-control" placeholder="Enter house no. / building name" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">PIN Code <span class="req">*</span></label>
                        <input type="text" name="pincode" class="form-control" placeholder="Enter pincode" required>
                    </div>
                    <div class="col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_permanent_address" id="is_permanent_address" value="1">
                            <label class="form-check-label text-muted small" for="is_permanent_address">
                                This is my permanent address
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: Family Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-users"></i> 3. Family Details</div>
            <div class="section-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label">Category <span class="req">*</span></label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="SC">SC</option>
                            <option value="ST">ST</option>
                            <option value="OBC">OBC</option>
                            <option value="General">General</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Total Family Members <span class="req">*</span></label>
                        <input type="number" name="total_members" class="form-control" placeholder="Enter total members" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Annual Family Income (in ₹) <span class="req">*</span></label>
                        <input type="number" name="annual_income" class="form-control" placeholder="Enter annual income" required>
                    </div>
                    
                    <div class="col-md-6 pt-2">
                        <label class="form-label d-block">Whether any family member is a Govt. Employee? <span class="req">*</span></label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input border-primary" type="radio" name="is_govt_employee" value="Yes" required> <label class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input border-primary" type="radio" name="is_govt_employee" value="No" checked required> <label class="form-check-label">No</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">If Yes, please specify</label>
                        <input type="text" name="govt_employee_details" class="form-control" placeholder="Enter details">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Ration Card Number <span class="req">*</span></label>
                        <input type="text" name="ration_card_no" class="form-control" placeholder="Enter ration card number" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ration Card Type <span class="req">*</span></label>
                        <select name="ration_card_type" class="form-select" required>
                            <option value="">Select Ration Card Type</option>
                            <option value="Yellow">Yellow (BPL)</option>
                            <option value="Orange">Orange</option>
                            <option value="White">White</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Is Ration Card in Applicant Name? <span class="req">*</span></label>
                        <select name="ration_card_applicant" class="form-select" required>
                            <option value="">Select Yes / No</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="col-md-12 d-flex align-items-center">
                        <div class="form-check" style="margin-right: 15px; white-space: nowrap;">
                            <input class="form-check-input" type="checkbox" disabled>
                            <label class="form-check-label text-muted small">If Ration Card is not in applicant name, please specify reason</label>
                        </div>
                        <input type="text" name="ration_card_reason" class="form-control flex-grow-1" placeholder="Enter reason">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- SECTION 4: Economic Information -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-indian-rupee-sign"></i> 4. Economic Information</div>
            <div class="section-body">
                <div class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label d-block mb-3">Main Source of Income <span class="req">*</span></label>
                        <div class="d-flex flex-wrap gap-4">
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="source_of_income[]" value="Daily Wage"> <label class="form-check-label">Daily Wage</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="source_of_income[]" value="Agriculture"> <label class="form-check-label">Agriculture</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="source_of_income[]" value="Business"> <label class="form-check-label">Business</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="source_of_income[]" value="Private Job"> <label class="form-check-label">Private Job</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="source_of_income[]" value="Pension"> <label class="form-check-label">Pension</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="source_of_income[]" value="Other"> <label class="form-check-label">Other</label></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Type of House <span class="req">*</span></label>
                        <select name="type_of_house" class="form-select" required>
                            <option value="">Select Type of House</option>
                            <option value="Kutcha">Kutcha (Mud/Thatch)</option>
                            <option value="Pucca">Pucca (Brick/Cement)</option>
                            <option value="Semi-Pucca">Semi-Pucca</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ownership of House <span class="req">*</span></label>
                        <select name="ownership_of_house" class="form-select" required>
                            <option value="">Select Ownership</option>
                            <option value="Owned">Owned</option>
                            <option value="Rented">Rented</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Do you pay Income Tax? <span class="req">*</span></label>
                        <select name="pays_income_tax" class="form-select" required>
                            <option value="">Select Yes / No</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 5: Upload Documents -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-file-lines"></i> 5. Upload Documents</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="upload-card">
                            <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                            <div>
                                <label for="doc_aadhaar" class="file-upload-bttn">Upload Aadhaar Card <span class="req">*</span></label>
                                <div class="small text-muted mb-1">PDF / JPG / PNG (Max. 2 MB)</div>
                                <div class="small fw-bold text-danger" id="lbl_doc_aadhaar" style="font-size:0.75rem;">No file chosen</div>
                                <input type="file" name="doc_aadhaar" id="doc_aadhaar" required onchange="updateLabel(this)">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="upload-card">
                            <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                            <div>
                                <label for="doc_ration" class="file-upload-bttn">Upload Ration Card <span class="req">*</span></label>
                                <div class="small text-muted mb-1">PDF / JPG / PNG (Max. 2 MB)</div>
                                <div class="small fw-bold text-danger" id="lbl_doc_ration" style="font-size:0.75rem;">No file chosen</div>
                                <input type="file" name="doc_ration" id="doc_ration" required onchange="updateLabel(this)">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="upload-card">
                            <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                            <div>
                                <label for="doc_income" class="file-upload-bttn">Upload Income Proof <span class="req">*</span></label>
                                <div class="small text-muted mb-1">PDF / JPG / PNG (Max. 2 MB)</div>
                                <div class="small fw-bold text-danger" id="lbl_doc_income" style="font-size:0.75rem;">No file chosen</div>
                                <input type="file" name="doc_income" id="doc_income" required onchange="updateLabel(this)">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="upload-card">
                            <div class="upload-icon"><i class="fa-solid fa-upload"></i></div>
                            <div>
                                <label for="doc_other" class="file-upload-bttn">Upload Any Other Document</label>
                                <div class="small text-muted mb-1">PDF / JPG / PNG (Max. 2 MB)</div>
                                <div class="small fw-bold text-danger" id="lbl_doc_other" style="font-size:0.75rem;">No file chosen</div>
                                <input type="file" name="doc_other" id="doc_other" onchange="updateLabel(this)">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DECLARATION & SUBMIT -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-shield"></i> 6. Declaration</div>
            <div class="section-body text-center">
                <div class="form-check d-inline-block text-start mb-4">
                    <input class="form-check-input mt-1 border-primary" type="checkbox" name="declaration" id="declaration" required>
                    <label class="form-check-label text-dark small" for="declaration">
                        I hereby declare that the information provided above is true and correct to the best of my knowledge and belief.
                    </label>
                </div><br>
                <button type="submit" name="submit_application" class="btn-submit"><i class="fa-solid fa-paper-plane me-2"></i> Submit Application</button>
            </div>
        </div>
    </form>

    <!-- App History -->
    <h4 class="fw-bold text-dark mt-5 mb-4"><i class="fa-solid fa-clock-rotate-left"></i> My BPL Certificate Applications</h4>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 px-4">Ref ID</th>
                        <th class="py-3">Applicant Name</th>
                        <th class="py-3">Ration Card No</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($history) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($history)): ?>
                            <tr>
                                <td class="px-4 fw-bold text-secondary">#BPL-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['ration_card_no']); ?></td>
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
                                        <a href="generate_bpl_certificate_pdf.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
                                            <i class="fa-solid fa-download me-1"></i> Download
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
            label.classList.remove("text-danger");
        } else {
            label.innerText = "No file chosen";
            label.classList.remove("text-success");
            label.classList.add("text-danger");
        }
    }
</script>
</body>
</html>
