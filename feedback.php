<?php
session_start();
include("db/connection.php");

// ✅ CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? "User";

if (isset($_POST['submit_feedback'])) {
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $query = "INSERT INTO feedbacks (user_id, subject, message) VALUES ('$user_id', '$subject', '$message')";
    if (mysqli_query($conn, $query)) {
        $success = "Thank you for your feedback! It has been submitted to the municipal authority.";
    } else {
        $error = "Something went wrong. Please try again later.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback | Citizen Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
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
        .user-avatar {
            width: 40px; height: 40px; border-radius: 50%; background: var(--secondary);
            color: white; display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-right: 12px;
        }

        .content-container { padding: 30px; flex: 1; }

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

    <div class="content-container">
        <h3>System Feedback</h3>
        <p class="text-muted">Help us improve the municipal digital services.</p>

        <?php if(isset($success)): ?>
            <div class="alert alert-success mt-3"><i class="fa-solid fa-circle-check me-2"></i> <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger mt-3"><i class="fa-solid fa-circle-xmark me-2"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card mt-4 shadow-sm border-0" style="max-width: 600px;">
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Feedback Subject</label>
                        <select name="subject" class="form-select bg-light" required>
                            <option value="">Select Category</option>
                            <option value="UI">Website Interface</option>
                            <option value="Feature">New Feature Request</option>
                            <option value="Issue">Technical Issue</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Message</label>
                        <textarea class="form-control bg-light" name="message" rows="5" placeholder="Share your experience or suggestions..." required></textarea>
                    </div>
                    <div class="mt-4">
                        <button type="submit" name="submit_feedback" class="btn btn-primary rounded-pill px-4">Submit Feedback</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
