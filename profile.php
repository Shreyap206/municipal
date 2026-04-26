<?php
session_start();
include("db/connection.php");

// ✅ CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$success = "";
$error = "";

// ✅ HANDLE PROFILE UPDATE
if (isset($_POST['update_profile'])) {
    $new_name   = mysqli_real_escape_string($conn, $_POST['user_name']);
    $new_mobile = mysqli_real_escape_string($conn, $_POST['mobile']);

    $photo_query_part = "";

    // Image Upload Logic
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed_ext = ['png', 'jpg', 'jpeg', 'gif', 'webp'];
        $file_name = $_FILES['profile_pic']['name'];
        $file_tmp = $_FILES['profile_pic']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
            if(!is_dir('uploads')) { mkdir('uploads'); }
            $dest_path = "uploads/" . $new_file_name;
            if (move_uploaded_file($file_tmp, $dest_path)) {
                $photo_query_part = ", photo='$dest_path'";
            } else {
                $error = "Failed to upload image securely.";
            }
        } else {
            $error = "Invalid image format. Allowed formats: PNG, JPG, JPEG, GIF, WEBP.";
        }
    }

    if (empty($error)) {
        $update_query = "UPDATE users SET user_name='$new_name', mobile='$new_mobile' $photo_query_part WHERE user_id='$user_id'";
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['user_name'] = $new_name; // Update session
            $success = "Profile details updated successfully!";
        } else {
            $error = "Could not update profile details. Please try again.";
        }
    }
}

// ✅ HANDLE PASSWORD UPDATE
if (isset($_POST['update_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass     = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    $check_q = mysqli_query($conn, "SELECT password FROM users WHERE user_id='$user_id'");
    $row = mysqli_fetch_assoc($check_q);
    $db_password = $row['password'];

    // Verify old password (supporting both plain-text & hashed for backward compatibility)
    if (password_verify($current_pass, $db_password) || $current_pass == $db_password) {
        if ($new_pass === $confirm_pass) {
            $new_hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $upd = mysqli_query($conn, "UPDATE users SET password='$new_hashed' WHERE user_id='$user_id'");
            if ($upd) {
                $success = "Password changed successfully! You can use it on your next login.";
            } else {
                $error = "Failed to update the password in the database.";
            }
        } else {
            $error = "New passwords do not match!";
        }
    } else {
        $error = "Your current password is incorrect.";
    }
}

// FETCH FRESH USER DETAILS POST-UPDATES
$user_q = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$user_id'");
$user_data = mysqli_fetch_assoc($user_q);

$user_name = $user_data['user_name'];
$email = $user_data['email'];
$mobile = $user_data['mobile'] ?? '';
$application_id = $user_data['application_id'] ?? 'Not provided';
$photo = $user_data['photo'] ?? '';

// Profile queries complete

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile | Citizen Portal</title>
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

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0; left: 0; height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white; padding-top: 15px; z-index: 1000;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }
        .sidebar-brand {
            font-size: 1.25rem; font-weight: 800; padding: 15px 20px;
            display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px; color: white; text-decoration: none;
        }
        .sidebar-nav { list-style: none; padding: 0; margin: 0; }
        .sidebar-nav li { padding: 5px 15px; }
        .sidebar-nav a {
            display: flex; align-items: center; padding: 12px 15px;
            color: rgba(255,255,255,0.85); text-decoration: none;
            border-radius: 8px; transition: 0.3s; font-weight: 500;
        }
        .sidebar-nav a i { width: 25px; font-size: 1.1rem; }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.15); color: white; transform: translateX(5px);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width); padding: 0; min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: white; padding: 15px 30px; display: flex;
            justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .topbar-user { display: flex; align-items: center; font-weight: 600; color: #495057; }
        .user-avatar-small {
            width: 40px; height: 40px; border-radius: 50%; background: var(--secondary);
            color: white; display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-right: 12px; object-fit: cover;
        }
        
        .user-avatar-large {
            width: 100px; height: 100px; border-radius: 50%; background: var(--secondary);
            color: white; display: flex; align-items: center; justify-content: center;
            font-size: 3rem; object-fit: cover; border: 4px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .content-container { padding: 30px; flex: 1; }

        /* CARDS */
        .glass-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            border: none;
            overflow: hidden;
        }
        
        .stat-card {
            border-radius: 12px;
            padding: 20px;
            color: white;
            position: relative;
            overflow: hidden;
            height: 100%;
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon {
            position: absolute; right: -10px; bottom: -15px; 
            font-size: 5rem; opacity: 0.2;
        }

        .bg-orange { background: linear-gradient(135deg, #fca311, #e85d04); }
        .bg-green { background: linear-gradient(135deg, #52b788, #2d6a4f); }
        .bg-blue { background: linear-gradient(135deg, #4ea8de, #0077b6); }
        .bg-purple { background: linear-gradient(135deg, #9d4edd, #5a189a); }

        .stat-title { font-size: 1rem; font-weight: 600; opacity: 0.9; margin-bottom: 5px; }
        .stat-value { font-size: 2.2rem; font-weight: 800; margin: 0; }

        /* FORMS */
        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(46, 107, 220, 0.1);
        }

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
            <a href="apply_certificate.php" <?php if(in_array(basename($_SERVER['PHP_SELF']), ['apply_certificate.php', 'apply_income_certificate.php', 'apply_domicile_certificate.php', 'apply_bpl_certificate.php', 'register_birth_death.php', 'apply_marriage_certificate.php'])) echo 'class="active"'; ?>><i class="fa-solid fa-folder-tree"></i> Certificate Hub</a>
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
            <button class="btn btn-light d-lg-none"><i class="fa-solid fa-bars"></i></button>
        </div>
        <div class="d-flex align-items-center">
            <div class="topbar-user me-3">
                <?php if($photo): ?>
                    <img src="<?php echo htmlspecialchars($photo); ?>" class="user-avatar-small" alt="User">
                <?php else: ?>
                    <div class="user-avatar-small">
                        <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                    </div>
                <?php endif; ?>
                <span><?php echo htmlspecialchars($user_name); ?></span>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
            </a>
        </div>
    </header>

    <div class="content-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1 text-dark fw-bold">My Profile</h3>
                <p class="text-muted mb-0">View & Update your personal details.</p>
            </div>
            <button class="btn btn-danger rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#passwordModal">
                <i class="fa-solid fa-lock me-2"></i>Change Password
            </button>
        </div>

        <div class="row g-4">
            <!-- Centered Profile Form -->
            <div class="col-lg-7 mx-auto">
                <div class="glass-card card mb-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-center mb-3">
                            <?php if($photo): ?>
                                <img src="<?php echo htmlspecialchars($photo); ?>" class="user-avatar-large" alt="User">
                            <?php else: ?>
                                <div class="user-avatar-large">
                                    <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="text-center mb-4">
                            <span class="badge bg-secondary p-2 shadow-sm rounded-pill px-3">
                                <i class="fa-solid fa-id-card me-1"></i> App ID: <?php echo htmlspecialchars($application_id); ?>
                            </span>
                        </div>

                        <form method="POST" class="mt-4 pt-3 border-top" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="text-muted fw-bold mb-1" style="font-size: 0.85rem;">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-regular fa-user"></i></span>
                                    <input type="text" name="user_name" class="form-control border-start-0 ps-0" value="<?php echo htmlspecialchars($user_name); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted fw-bold mb-1" style="font-size: 0.85rem;">Email Address <em>(Read Only)</em></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-envelope"></i></span>
                                    <input type="email" class="form-control bg-light border-start-0 ps-0" value="<?php echo htmlspecialchars($email); ?>" readonly>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="text-muted fw-bold mb-1" style="font-size: 0.85rem;">Mobile Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-phone"></i></span>
                                    <input type="tel" name="mobile" class="form-control border-start-0 ps-0" value="<?php echo htmlspecialchars($mobile); ?>" required pattern="[0-9]{10}" title="Must be a 10 digit number">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="text-muted fw-bold mb-1" style="font-size: 0.85rem;">Profile Picture <small>(Optional)</small></label>
                                <input type="file" name="profile_pic" class="form-control bg-light shadow-sm" accept="image/*">
                            </div>

                            <button type="submit" name="update_profile" class="btn btn-primary w-100 rounded-pill fw-bold py-2">
                                Update Information <i class="fa-solid fa-arrow-right ms-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CHANGE PASSWORD MODAL -->
<div class="modal fade" id="passwordModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
      <div class="modal-header bg-danger text-white" style="border-radius: 16px 16px 0 0;">
        <h5 class="modal-title fw-bold"><i class="fa-solid fa-shield-halved me-2"></i>Change Password</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label text-muted fw-bold">Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted fw-bold">New Password</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
            </div>
            <div class="mb-4">
                <label class="form-label text-muted fw-bold">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
            </div>
            <div class="d-grid">
                <button type="submit" name="update_password" class="btn btn-danger rounded-pill fw-bold py-2">Update Password</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert Triggers -->
<?php if($success != ""): ?>
<script>
    Swal.fire({ icon: 'success', title: 'Success', text: '<?php echo addslashes($success); ?>', confirmButtonColor: '#2b5ea8' });
</script>
<?php endif; ?>

<?php if($error != ""): ?>
<script>
    Swal.fire({ icon: 'error', title: 'Error', text: '<?php echo addslashes($error); ?>', confirmButtonColor: '#d33' });
</script>
<?php endif; ?>

</body>
</html>
