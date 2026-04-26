<?php
session_start();
include("db/connection.php");

$user_id   = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? "User";

if (isset($_POST['submit_contact'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    if (mysqli_query($conn, $query)) {
        $success = "Your message has been sent to the municipality. We will get back to you soon.";
    } else {
        $error = "Something went wrong. Please try again later.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Municipality | Citizen Portal</title>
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

        /* SIDEBAR (only if logged in) */
        .sidebar {
            width: var(--sidebar-width); position: fixed; top: 0; left: 0; height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white; padding-top: 15px; z-index: 1000; box-shadow: 4px 0 15px rgba(0,0,0,0.1);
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
            <?php if($user_id) echo 'margin-left: var(--sidebar-width);'; ?> 
            padding: 0; min-height: 100vh; display: flex; flex-direction: column;
        }

        .topbar {
            background: white; padding: 15px 30px; display: flex;
            justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .content-container { padding: 30px; flex: 1; }

        .contact-info-card {
            background: linear-gradient(135deg, #1f4b8f 0%, #2e6bdc 100%);
            color: white; border-radius: 16px; padding: 30px; height: 100%;
        }
        
        .contact-info-card a {
            color: white; text-decoration: none;
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body>

<?php if($user_id): ?>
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
<?php endif; ?>

<div class="main-content">
    <?php if($user_id): ?>
    <header class="topbar">
        <div><button class="btn btn-light d-lg-none"><i class="fa-solid fa-bars"></i></button></div>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-bold"><?php echo htmlspecialchars($user_name); ?></span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
        </div>
    </header>
    <?php else: ?>
    <header class="topbar">
        <div class="fw-bold fs-4 text-primary"><i class="fa-solid fa-city me-2"></i> Municipal Portal</div>
        <a href="login.php" class="btn btn-primary rounded-pill px-4">Login</a>
    </header>
    <?php endif; ?>

    <div class="content-container">
        <div class="row w-100 justify-content-center">
            <div class="col-lg-10">
                <h3 class="mb-1 text-dark fw-bold">Contact Municipality</h3>
                <p class="text-muted mb-4">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><i class="fa-solid fa-circle-check me-2"></i> <?php echo $success; ?></div>
                <?php endif; ?>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark me-2"></i> <?php echo $error; ?></div>
                <?php endif; ?>

                <div class="row g-4">
                    <!-- Contact Form -->
                    <div class="col-md-7">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4">Send a Message</h5>
                                <form method="POST">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted fw-bold small">Your Name</label>
                                            <input type="text" name="name" class="form-control bg-light" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted fw-bold small">Email Address</label>
                                            <input type="email" name="email" class="form-control bg-light" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-muted fw-bold small">Subject</label>
                                        <input type="text" name="subject" class="form-control bg-light" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label text-muted fw-bold small">Message</label>
                                        <textarea name="message" rows="5" class="form-control bg-light" required></textarea>
                                    </div>
                                    <button type="submit" name="submit_contact" class="btn btn-primary rounded-pill px-4 py-2 fw-bold w-100">Send Message <i class="fa-regular fa-paper-plane ms-2"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="col-md-5">
                        <div class="contact-info-card shadow-sm">
                            <h4 class="fw-bold mb-4">Contact Information</h4>
                            
                            <div class="d-flex mb-4">
                                <div class="me-3 fs-3"><i class="fa-solid fa-location-dot"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">Municipal Head Office</h6>
                                    <p class="mb-0 opacity-75">123 Civil Lines,<br>Main City District, 400001</p>
                                </div>
                            </div>
                            
                            <div class="d-flex mb-4">
                                <div class="me-3 fs-3"><i class="fa-solid fa-phone"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">Helpline Number</h6>
                                    <p class="mb-0 opacity-75"><a href="tel:+9118001234567">1800-123-4567</a></p>
                                </div>
                            </div>
                            
                            <div class="d-flex mb-4">
                                <div class="me-3 fs-3"><i class="fa-solid fa-envelope"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">Email Support</h6>
                                    <p class="mb-0 opacity-75"><a href="mailto:support@municipal.gov.in">support@municipal.gov.in</a></p>
                                </div>
                            </div>

                            <hr class="border-light opacity-50 my-4">
                            
                            <h6 class="fw-bold mb-3">Operating Hours</h6>
                            <p class="mb-1 opacity-75 d-flex justify-content-between"><span>Mon - Fri:</span> <span>09:00 AM - 05:00 PM</span></p>
                            <p class="mb-1 opacity-75 d-flex justify-content-between"><span>Saturday:</span> <span>09:00 AM - 01:00 PM</span></p>
                            <p class="mb-0 opacity-75 d-flex justify-content-between text-warning fw-bold"><span>Sunday:</span> <span>Closed</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
