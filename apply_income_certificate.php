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
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $aadhaar = mysqli_real_escape_string($conn, $_POST['aadhaar']);

    // Sanitize address details
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $district = mysqli_real_escape_string($conn, $_POST['district']);
    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    $full_address = mysqli_real_escape_string($conn, $_POST['full_address']);

    // Sanitize family details
    $head_of_family = mysqli_real_escape_string($conn, $_POST['head_of_family']);
    $relationship = mysqli_real_escape_string($conn, $_POST['relationship']);
    $family_members_count = (int)$_POST['family_members_count'];
    $family_members_info = mysqli_real_escape_string($conn, $_POST['family_members_info']);

    // Sanitize income details
    $occupation = mysqli_real_escape_string($conn, $_POST['occupation']);
    $annual_income = (float)$_POST['annual_income'];
    
    // Checkboxes
    $sources = isset($_POST['source_of_income']) ? implode(", ", $_POST['source_of_income']) : "";
    $source_of_income = mysqli_real_escape_string($conn, $sources);

    // Validation
    if(empty($full_name) || empty($mobile) || empty($aadhaar) || empty($full_address) || empty($annual_income)) {
        $error = "Please fill out all the required fields.";
    } elseif(!isset($_POST['declaration'])) {
        $error = "You must agree to the declaration.";
    } else {
        // File Uploads Processing
        $upload_dir = "uploads/income/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $uploaded_files = [
            'doc_aadhaar' => '',
            'doc_address' => '',
            'doc_income' => '',
            'doc_photo' => ''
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
            $sql = "INSERT INTO income_certificates (
                user_id, full_name, dob, gender, mobile, email, aadhaar, 
                state, district, taluka, village, full_address, 
                head_of_family, relationship, family_members_count, family_members_info,
                occupation, source_of_income, annual_income,
                doc_aadhaar, doc_address, doc_income, doc_photo,
                status, applied_date
            ) VALUES (
                '$user_id', '$full_name', '$dob', '$gender', '$mobile', '$email', '$aadhaar',
                '$state', '$district', '$taluka', '$village', '$full_address',
                '$head_of_family', '$relationship', $family_members_count, '$family_members_info',
                '$occupation', '$source_of_income', $annual_income,
                '{$uploaded_files['doc_aadhaar']}', '{$uploaded_files['doc_address']}', '{$uploaded_files['doc_income']}', '{$uploaded_files['doc_photo']}',
                'Pending', NOW()
            )";

            if(mysqli_query($conn, $sql)) {
                $success = "Income Certificate application submitted successfully! It is now pending admin review.";
            } else {
                $error = "Failed to submit application: " . mysqli_error($conn);
            }
        }
    }
}

// Fetch history
$history = mysqli_query($conn, "SELECT * FROM income_certificates WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for Income Certificate | Citizen Portal</title>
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
    
    <h2 class="page-title">Apply for Income Certificate</h2>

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
            <div class="section-header"><i class="fa-solid fa-id-card"></i> Personal Details</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" name="mobile" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email ID (optional)</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Aadhaar Number / ID Proof</label>
                        <input type="text" name="aadhaar" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: Address Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-house"></i> Address Details</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">State</label>
                        <select name="state" class="form-select" required>
                            <option value="Maharashtra">Maharashtra</option>
                            <!-- other states -->
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">District</label>
                        <input type="text" name="district" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Taluka / City</label>
                        <input type="text" name="taluka" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Village / Area</label>
                        <input type="text" name="village" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Full Address</label>
                        <input type="text" name="full_address" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: Family Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-users"></i> Family Details</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Head of Family</label>
                        <input type="text" name="head_of_family" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Relationship with Applicant</label>
                        <select name="relationship" class="form-select" required>
                            <option value="">Select</option>
                            <option value="Self">Self</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Spouse">Spouse</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Number of Family Members</label>
                        <input type="number" name="family_members_count" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Family Members & Occupation (List names and occupations)</label>
                        <textarea name="family_members_info" class="form-control" rows="2" placeholder="e.g. John Doe - Student, Jane Doe - Teacher"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: Income Details -->
        <div class="form-section">
            <div class="section-header"><i class="fa-solid fa-sack-dollar"></i> Income Details</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Applicant Occupation</label>
                        <select name="occupation" class="form-select" required>
                            <option value="">Select</option>
                            <option value="Student">Student</option>
                            <option value="Farmer">Farmer</option>
                            <option value="Business">Business</option>
                            <option value="Employed">Employed (Govt/Private)</option>
                            <option value="Unemployed">Unemployed</option>
                        </select>
                    </div>
                    <div class="col-md-12 my-3">
                        <label class="form-label d-block">Source of Income</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="source_of_income[]" value="Salary">
                            <label class="form-check-label">Salary</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="source_of_income[]" value="Agriculture">
                            <label class="form-check-label">Agriculture</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="source_of_income[]" value="Business">
                            <label class="form-check-label">Business</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="source_of_income[]" value="Other">
                            <label class="form-check-label">Other</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Annual Income (in ₹)</label>
                        <input type="number" name="annual_income" class="form-control" required placeholder="e.g. 150000">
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
                        <label for="doc_aadhaar" class="file-upload-bttn">Upload Aadhaar Card</label>
                        <input type="file" name="doc_aadhaar" id="doc_aadhaar" required onchange="updateLabel(this)">
                        <div class="small text-muted" id="lbl_doc_aadhaar">No file chosen</div>
                    </div>
                    <div class="col-md-3">
                        <label for="doc_address" class="file-upload-bttn">Upload Address Proof</label>
                        <input type="file" name="doc_address" id="doc_address" required onchange="updateLabel(this)">
                        <div class="small text-muted" id="lbl_doc_address">No file chosen</div>
                    </div>
                    <div class="col-md-3">
                        <label for="doc_income" class="file-upload-bttn">Upload Income Proof</label>
                        <input type="file" name="doc_income" id="doc_income" required onchange="updateLabel(this)">
                        <div class="small text-muted" id="lbl_doc_income">No file chosen</div>
                    </div>
                    <div class="col-md-3">
                        <label for="doc_photo" class="file-upload-bttn">Upload Passport Size Photo</label>
                        <input type="file" name="doc_photo" id="doc_photo" required onchange="updateLabel(this)">
                        <div class="small text-muted" id="lbl_doc_photo">No file chosen</div>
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
                        I hereby declare that the information provided above is true and correct to the best of my knowledge.
                    </label>
                </div><br>
                <button type="submit" name="submit_application" class="btn btn-submit">Submit Application</button>
            </div>
        </div>
    </form>

    <!-- App History -->
    <h4 class="fw-bold text-dark mt-5 mb-4"><i class="fa-solid fa-clock-rotate-left"></i> My Income Certificate Applications</h4>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 px-4">Ref ID</th>
                        <th class="py-3">Applicant Name</th>
                        <th class="py-3">Annual Income</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-end px-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($history) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($history)): ?>
                            <tr>
                                <td class="px-4 fw-bold text-secondary">#INC-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td>₹ <?php echo number_format($row['annual_income'], 2); ?></td>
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
                                        <a href="generate_income_certificate_pdf.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill fw-bold">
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
