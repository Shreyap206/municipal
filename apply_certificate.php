<?php
session_start();
include("db/connection.php");

// Consistent session naming
if(!isset($_SESSION['user_id']) && !isset($_SESSION['uid'])){
    header("Location:login.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['uid'];
$user_name = $_SESSION['user_name'] ?? "User";

$msg="";
$error="";

if(isset($_POST['apply'])){

    $type=$_POST['type'];

    $file=$_FILES['doc']['name'];
    $tmp=$_FILES['doc']['tmp_name'];
    $size=$_FILES['doc']['size'];

    $ext=strtolower(pathinfo($file,PATHINFO_EXTENSION));

    $allowed=["pdf","jpg","jpeg","png","gif","webp","bmp","tiff","doc","docx","txt","xls","xlsx"];

    if(!in_array($ext,$allowed)){
        $error="Only Documents (PDF, Word, Excel) and Images are allowed.";
    }
    elseif($size > 20971520){
        $error="File size must be less than 20MB.";
    }
    else{
        $newname=time().rand(1000,9999).".".$ext;
        
        if(!is_dir("uploads")) mkdir("uploads", 0777, true);

        move_uploaded_file($tmp,"uploads/".$newname);

        mysqli_query($conn,"INSERT INTO certificates
        (user_id,certificate_type,document,status)
        VALUES('$user_id','$type','$newname','Pending')");

        $msg="Certificate application submitted successfully.";
    }
}

/* Apply History */
$history=mysqli_query($conn,"SELECT * FROM certificates WHERE user_id='$user_id' ORDER BY cert_id DESC");

/* Calculate Approved Certificates Counts */
$income_q = @mysqli_query($conn, "SELECT COUNT(*) as cnt FROM income_certificates WHERE user_id='$user_id' AND status='Approved'");
$income_count = $income_q ? mysqli_fetch_assoc($income_q)['cnt'] : 0;

$domicile_q = @mysqli_query($conn, "SELECT COUNT(*) as cnt FROM domicile_certificates WHERE user_id='$user_id' AND status='Approved'");
$domicile_count = $domicile_q ? mysqli_fetch_assoc($domicile_q)['cnt'] : 0;

$bd_q = @mysqli_query($conn, "SELECT COUNT(*) as cnt FROM birth_death_registrations WHERE user_id='$user_id' AND status='Approved'");
$bd_count = $bd_q ? mysqli_fetch_assoc($bd_q)['cnt'] : 0;

$marriage_q = @mysqli_query($conn, "SELECT COUNT(*) as cnt FROM marriage_certificates WHERE user_id='$user_id' AND status='Approved'");
$marriage_count = $marriage_q ? mysqli_fetch_assoc($marriage_q)['cnt'] : 0;

$bpl_q = @mysqli_query($conn, "SELECT COUNT(*) as cnt FROM bpl_certificates WHERE user_id='$user_id' AND status='Approved'");
$bpl_count = $bpl_q ? mysqli_fetch_assoc($bpl_q)['cnt'] : 0;

$generic_q = @mysqli_query($conn, "SELECT COUNT(*) as cnt FROM certificates WHERE user_id='$user_id' AND status='Approved'");
$generic_count = $generic_q ? mysqli_fetch_assoc($generic_q)['cnt'] : 0;

$total_approved_certs = $income_count + $domicile_count + $bd_count + $marriage_count + $bpl_count + $generic_count;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply Certificate | Citizen Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --sidebar-width: 250px;
            --primary: #1f4b8f;
            --secondary: #2e6bdc;
            --bg-light: #f4f7f6;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* SIDEBAR (Matches Dashboard) */
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding-top: 15px;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 800;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav li {
            padding: 5px 15px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
        }

        .sidebar-nav a i {
            width: 25px;
            font-size: 1.1rem;
        }

        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #495057;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--secondary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-right: 12px;
        }

        /* CONTAINER */
        .dashboard-container {
            padding: 30px;
            flex: 1;
        }

        .page-title {
            font-weight: 800;
            color: #2b3a4a;
            margin-bottom: 25px;
        }

        /* OPTION CARDS */
        .card-option {
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 20px;
            border: none;
            color: white;
            position: relative;
            overflow: hidden;
            height: 100%;
            padding: 35px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }

        .card-option::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: inherit;
            filter: brightness(1.15);
            z-index: -1;
            transition: opacity 0.4s;
            opacity: 0;
        }

        .card-option:hover::before {
            opacity: 1;
        }

        .card-option:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .card-option i {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0.95;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.15));
        }
        
        .card-option h5 {
            font-weight: 700;
            margin: 0;
            font-size: 1.15rem;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .bg-income { background: linear-gradient(135deg, #11998e, #38ef7d); }
        .bg-domicile { background: linear-gradient(135deg, #2b5876, #4e4376); }
        .bg-birth-death { background: linear-gradient(135deg, #ff9a9e, #fecbef); color: #2d3748; }
        .bg-marriage { background: linear-gradient(135deg, #ff0844, #ffb199); }
        .bg-trade { background: linear-gradient(135deg, #0ba360, #3cba92); }
        .bg-building { background: linear-gradient(135deg, #30cfd0, #330867); }
        .bg-bpl { background: linear-gradient(135deg, #f093fb, #f5576c); }

        /* FORM BOX */
        .content-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
            border: none;
            padding: 30px;
        }

        #formBox {
            display: none;
            max-width: 600px;
            margin: 0 auto;
        }

        .file-upload-wrapper {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            background: #f8fafc;
            position: relative;
            transition: 0.3s;
        }
        
        .file-upload-wrapper:hover {
            border-color: var(--secondary);
            background: #f1f5f9;
        }

        .file-upload-wrapper input[type="file"] {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        /* TABLE */
        .table > :not(caption) > * > * {
            padding: 15px 20px;
            border-bottom-color: #f0f0f0;
            vertical-align: middle;
        }

        .table th {
            font-weight: 600;
            color: #6c757d;
            background-color: #f8f9fa;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->



<nav class="sidebar pe-none d-lg-block">
    <a href="dashboard.php" class="sidebar-brand pe-auto">
        <i class="fa-solid fa-city me-2"></i> DIGITAL MUNICIPAL
    </a>
    <ul class="sidebar-nav pe-auto">
        <li>
            <a href="dashboard.php" <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php') echo 'class="active"'; ?>><i class="fa-solid fa-house"></i> Dashboard</a>
        </li>
        <li>
            <a href="register_complaint.php" <?php if(basename($_SERVER['PHP_SELF']) == 'register_complaint.php') echo 'class="active"'; ?>><i class="fa-solid fa-pen-to-square"></i> Register Complaint</a>
        </li>
        <li>
            <a href="view_complaint.php" <?php if(basename($_SERVER['PHP_SELF']) == 'view_complaint.php') echo 'class="active"'; ?>><i class="fa-solid fa-clipboard-list"></i> My Complaints</a>
        </li>
        <li>
            <a href="pay_tax.php" <?php if(basename($_SERVER['PHP_SELF']) == 'pay_tax.php') echo 'class="active"'; ?>><i class="fa-solid fa-file-invoice-dollar"></i> Pay Tax</a>
        </li>
        <li>
            <a href="apply_permission.php" <?php if(basename($_SERVER['PHP_SELF']) == 'apply_permission.php') echo 'class="active"'; ?>><i class="fa-solid fa-file-signature"></i> Licenses & Permissions</a>
        </li>
        <li>
            <a href="apply_certificate.php" <?php if(in_array(basename($_SERVER['PHP_SELF']), ['apply_certificate.php', 'apply_income_certificate.php', 'apply_domicile_certificate.php', 'apply_bpl_certificate.php', 'register_birth_death.php', 'apply_marriage_certificate.php'])) echo 'class="active"'; ?>>
                <div class="d-flex w-100 align-items-center justify-content-between">
                    <div><i class="fa-solid fa-folder-tree"></i> Certificate Hub</div>
                    <?php if(isset($total_approved_certs) && $total_approved_certs > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?php echo $total_approved_certs; ?></span>
                    <?php endif; ?>
                </div>
            </a>
        </li>
        <li style="margin-top: 10px; margin-bottom: 5px; padding-left: 15px; font-size: 0.75rem; color: #a0aec0; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">Account & Support</li>
        <li>
            <a href="profile.php" <?php if(basename($_SERVER['PHP_SELF']) == 'profile.php') echo 'class="active"'; ?>><i class="fa-solid fa-user"></i> My Profile</a>
        </li>
        <?php
        $unread_count = 0;
        if(isset($_SESSION['user_id']) || isset($_SESSION['uid'])){
            $nav_uid = $_SESSION['user_id'] ?? $_SESSION['uid'];
            $notif_q = @mysqli_query($conn, "SELECT COUNT(*) as cnt FROM notifications WHERE user_id='$nav_uid' AND status='Unread'");
            if($notif_q){
                $notif_r = mysqli_fetch_assoc($notif_q);
                $unread_count = $notif_r['cnt'];
            }
        }
        ?>
        <li>
            <a href="notices.php" <?php if(basename($_SERVER['PHP_SELF']) == 'notices.php') echo 'class="active"'; ?>>
                <div class="d-flex w-100 align-items-center justify-content-between">
                    <div><i class="fa-solid fa-bell"></i> Notices</div>
                    <?php if($unread_count > 0): ?>
                        <span class="badge bg-danger rounded-pill"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </div>
            </a>
        </li>
        <li>
            <a href="feedback.php" <?php if(basename($_SERVER['PHP_SELF']) == 'feedback.php') echo 'class="active"'; ?>><i class="fa-solid fa-comment-dots"></i> Feedback</a>
        </li>
        <li>
            <a href="faq.php" <?php if(basename($_SERVER['PHP_SELF']) == 'faq.php') echo 'class="active"'; ?>><i class="fa-solid fa-circle-question"></i> Help / FAQ</a>
        </li>
        <li>
            <a href="contact.php" <?php if(basename($_SERVER['PHP_SELF']) == 'contact.php') echo 'class="active"'; ?>><i class="fa-solid fa-envelope"></i> Contact Us</a>
        </li>
    </ul>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
    
    <!-- TOPBAR -->
    <header class="topbar">
        <div>
            <!-- Toggle button for mobile -->
            <button class="btn btn-light d-lg-none"><i class="fa-solid fa-bars"></i></button>
        </div>
        <div class="d-flex align-items-center">
            <div class="topbar-user me-3">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                </div>
                <span><?php echo htmlspecialchars($user_name); ?></span>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <!-- DASHBOARD CONTAINER -->
    <div class="dashboard-container">
        <h3 class="page-title">Apply for a Certificate</h3>

        <!-- CERTIFICATE OPTIONS -->
        <div class="row g-4 mb-5" id="cardSection">
            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to dedicated income certificate workflow -->
                <div class="card-option bg-income text-center" onclick="window.location.href='apply_income_certificate.php'">
                    <i class="fa-solid fa-money-check-dollar mb-3 position-relative" style="font-size: 3.5rem;">
                        <?php if($income_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.9rem; font-family: sans-serif;">
                                <?php echo $income_count; ?>
                            </span>
                        <?php endif; ?>
                    </i>
                    <h5>Income Certificate</h5>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to dedicated domicile certificate workflow -->
                <div class="card-option bg-domicile text-center" onclick="window.location.href='apply_domicile_certificate.php'">
                    <i class="fa-solid fa-map-location-dot mb-3 position-relative" style="font-size: 3.5rem;">
                        <?php if($domicile_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.9rem; font-family: sans-serif;">
                                <?php echo $domicile_count; ?>
                            </span>
                        <?php endif; ?>
                    </i>
                    <h5>Domicile Certificate</h5>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to dedicated registration workflow -->
                <div class="card-option bg-birth-death text-center" style="color: #2d3748;" onclick="window.location.href='register_birth_death.php'">
                    <i class="fa-solid fa-file-medical mb-3 position-relative" style="font-size: 3.5rem;">
                        <?php if($bd_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.9rem; font-family: sans-serif;">
                                <?php echo $bd_count; ?>
                            </span>
                        <?php endif; ?>
                    </i>
                    <h5>Birth & Death Certificate</h5>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to dedicated marriage certificate workflow -->
                <div class="card-option bg-marriage text-center" onclick="window.location.href='apply_marriage_certificate.php'">
                    <i class="fa-solid fa-ring mb-3 position-relative" style="font-size: 3.5rem;">
                        <?php if($marriage_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.9rem; font-family: sans-serif;">
                                <?php echo $marriage_count; ?>
                            </span>
                        <?php endif; ?>
                    </i>
                    <h5>Marriage Certificate</h5>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <!-- Redirects to dedicated bpl certificate workflow -->
                <div class="card-option bg-bpl text-center" onclick="window.location.href='apply_bpl_certificate.php'">
                    <i class="fa-solid fa-hands-holding-circle mb-3 position-relative" style="font-size: 3.5rem;">
                        <?php if($bpl_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.9rem; font-family: sans-serif;">
                                <?php echo $bpl_count; ?>
                            </span>
                        <?php endif; ?>
                    </i>
                    <h5>BPL Certificate</h5>
                </div>
            </div>
        </div>

        <!-- APPLICATION FORM -->
        <div class="content-card" id="formBox">
            <div class="text-center mb-4">
                <h4 id="formTitle" class="fw-bold text-primary"></h4>
                <p class="text-muted">Please upload the required proof document (PDF, JPG, PNG).</p>
            </div>

            <form method="post" enctype="multipart/form-data" onsubmit="showProgress()">
                <input type="hidden" name="type" id="typeInput">

                <div class="file-upload-wrapper mb-4">
                    <i class="fa-solid fa-cloud-arrow-up fs-1 text-primary mb-2"></i>
                    <h6 class="mb-1 text-dark">Click or drag file to this area to upload</h6>
                    <p class="text-muted small mb-0">Single file upload. Max 2MB.</p>
                    <input type="file" name="doc" required onchange="previewFile(this)">
                </div>

                <!-- Preview Area -->
                <div class="text-center mb-3">
                    <img id="preview" style="max-height: 150px; display: none; border-radius: 8px; border: 1px solid #ddd; padding: 5px; margin: 0 auto;">
                    <span id="file-name" class="d-block mt-2 text-primary fw-bold" style="display:none;"></span>
                </div>

                <!-- Progress Bar -->
                <div class="progress mb-4" id="progressBar" style="display:none; height: 10px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" style="width: 100%"></div>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" onclick="backCards()" class="btn btn-light px-4 rounded-pill fw-bold">Cancel</button>
                    <button name="apply" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm">Submit Application</button>
                </div>
            </form>
        </div>

        <!-- APPLICATION HISTORY -->
        <div class="content-card mt-5" id="historySection">
            <h4 class="mb-4 fw-bold text-dark"><i class="fa-solid fa-clock-rotate-left me-2"></i> Application History</h4>
            
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Certificate Type</th>
                            <th>Date Applied</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($history) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($history)): ?>
                                <tr>
                                    <td><span class="text-secondary fw-bold">#<?php echo $row['cert_id']; ?></span></td>
                                    <td><strong><?php echo htmlspecialchars($row['certificate_type']); ?> Certificate</strong></td>
                                    <td class="text-muted"><i class="fa-regular fa-calendar-alt me-1"></i> <?php echo date('d M Y - h:i A', strtotime($row['applied_date'] ?? 'now')); ?></td>
                                    <td>
                                        <?php if($row['status'] == 'Pending'): ?>
                                            <span class="status-badge bg-warning text-dark"><i class="fa-regular fa-clock me-1"></i>Pending</span>
                                        <?php elseif($row['status'] == 'Approved'): ?>
                                            <span class="status-badge bg-success text-white mb-2 d-inline-block"><i class="fa-solid fa-check me-1"></i>Approved</span><br>
                                            <a href="generate_certificate_pdf.php?id=<?php echo $row['cert_id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" style="font-size: 0.8rem; padding: 4px 10px;">
                                                <i class="fa-solid fa-download me-1"></i> Download
                                            </a>
                                        <?php else: ?>
                                            <span class="status-badge bg-danger text-white"><i class="fa-solid fa-xmark me-1"></i>Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="fa-regular fa-folder-open fs-2 mb-2 d-block"></i> No certificate applications found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function openForm(type){
        document.getElementById("cardSection").style.display="none";
        document.getElementById("historySection").style.display="none";
        document.getElementById("formBox").style.display="block";
        document.getElementById("formTitle").innerHTML = "Apply for " + type + " Certificate";
        document.getElementById("typeInput").value = type;
        
        // Reset file input and preview
        document.getElementById("preview").style.display="none";
        document.getElementById("file-name").style.display="none";
        document.querySelector("input[type=file]").value = "";
    }

    function backCards(){
        document.getElementById("cardSection").style.display="flex";
        document.getElementById("historySection").style.display="block";
        document.getElementById("formBox").style.display="none";
    }

    function previewFile(input){
        let file = input.files[0];
        if(!file) return;

        let fileNameDisplay = document.getElementById("file-name");
        fileNameDisplay.innerText = file.name;
        fileNameDisplay.style.display = "block";

        if(file.type.startsWith("image")){
            let reader = new FileReader();
            reader.onload = function(e){
                let img = document.getElementById("preview");
                img.src = e.target.result;
                img.style.display = "block";
            }
            reader.readAsDataURL(file);
        } else {
            // Hide image preview if it's a PDF
            document.getElementById("preview").style.display = "none";
        }
    }

    function showProgress(){
        document.getElementById("progressBar").style.display="flex";
    }
</script>

<?php if($msg != ""): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '<?php echo addslashes($msg); ?>',
        confirmButtonColor: '#2b5ea8'
    });
</script>
<?php endif; ?>

<?php if($error != ""): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Upload Failed',
        text: '<?php echo addslashes($error); ?>',
        confirmButtonColor: '#2b5ea8'
    });
</script>
<?php endif; ?>

</body>
</html>
