<?php
session_start();
include("db/connection.php");

$user_id   = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Help / FAQ | Citizen Portal</title>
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

        .accordion-button:not(.collapsed) {
            background-color: #eef4fc;
            color: var(--primary);
            font-weight: bold;
            box-shadow: none;
        }
        
        .accordion-button:focus {
            box-shadow: none;
        }

        .accordion-item {
            border: none;
            margin-bottom: 15px;
            border-radius: 8px !important;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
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
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="text-center mb-5 mt-3">
                    <h2 class="fw-bold text-dark mb-3">How can we help you?</h2>
                    <p class="text-muted">Find answers to frequently asked questions about the municipal portal services.</p>
                </div>

                <div class="card shadow-sm border-0 mb-5">
                    <div class="card-body p-4 p-md-5">
                        
                        <!-- General Categories -->
                        <ul class="nav nav-pills mb-4 justify-content-center" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active rounded-pill px-4" id="pills-general-tab" data-bs-toggle="pill" data-bs-target="#pills-general" type="button" role="tab" aria-selected="true">General</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill px-4 mx-2" id="pills-complaints-tab" data-bs-toggle="pill" data-bs-target="#pills-complaints" type="button" role="tab" aria-selected="false">Complaints</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill px-4" id="pills-payments-tab" data-bs-toggle="pill" data-bs-target="#pills-payments" type="button" role="tab" aria-selected="false">Tax Payments</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill px-4 mx-2" id="pills-certs-tab" data-bs-toggle="pill" data-bs-target="#pills-certs" type="button" role="tab" aria-selected="false">Certificates</button>
                            </li>
                        </ul>

                        <div class="tab-content mt-4" id="pills-tabContent">
                            
                            <!-- GENERAL FAQ -->
                            <div class="tab-pane fade show active" id="pills-general" role="tabpanel" aria-labelledby="pills-general-tab">
                                <div class="accordion" id="accordionGeneral">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                What is the Digital Municipal Portal?
                                            </button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionGeneral">
                                            <div class="accordion-body text-muted">
                                                The Digital Municipal Portal is a unified platform allowing citizens to access government services online, such as paying property taxes, registering complaints, applying for official certificates, and getting municipal updates without visiting the office.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                How do I reset my account password?
                                            </button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionGeneral">
                                            <div class="accordion-body text-muted">
                                                If you forgot your password, you can click on the "Forgot Password" link on the login page. An OTP will be sent to your registered email address, which you can use to set a new password.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingThree">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                How can I contact the municipality directly?
                                            </button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionGeneral">
                                            <div class="accordion-body text-muted">
                                                You can reach out to us using the <a href="contact.php">Contact Us</a> page, or you can call our helpline at 1800-123-4567 during standard working hours (9 AM - 5 PM).
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- COMPLAINTS FAQ -->
                            <div class="tab-pane fade" id="pills-complaints" role="tabpanel" aria-labelledby="pills-complaints-tab">
                                <div class="accordion" id="accordionComplaints">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="cHeadingOne">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cCollapseOne" aria-expanded="false" aria-controls="cCollapseOne">
                                                How do I register a new complaint?
                                            </button>
                                        </h2>
                                        <div id="cCollapseOne" class="accordion-collapse collapse" aria-labelledby="cHeadingOne" data-bs-parent="#accordionComplaints">
                                            <div class="accordion-body text-muted">
                                                To file a complaint, log into the dashboard and navigate to "Register Complaint" from the sidebar menu. Provide the necessary details like the category, photo evidence (optional), and the nature of the issue.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="cHeadingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cCollapseTwo" aria-expanded="false" aria-controls="cCollapseTwo">
                                                How long does it take to resolve a complaint?
                                            </button>
                                        </h2>
                                        <div id="cCollapseTwo" class="accordion-collapse collapse" aria-labelledby="cHeadingTwo" data-bs-parent="#accordionComplaints">
                                            <div class="accordion-body text-muted">
                                                Standard complaints (garbage collection, streetlights) take anywhere from 48 to 72 hours to resolve. Critical infrastructure issues might require extended processing times depending on the municipal department's workload.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- PAYMENTS FAQ -->
                            <div class="tab-pane fade" id="pills-payments" role="tabpanel" aria-labelledby="pills-payments-tab">
                                <div class="accordion" id="accordionPayments">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="pHeadingOne">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pCollapseOne" aria-expanded="false" aria-controls="pCollapseOne">
                                                Which payment methods are accepted for tax payments?
                                            </button>
                                        </h2>
                                        <div id="pCollapseOne" class="accordion-collapse collapse" aria-labelledby="pHeadingOne" data-bs-parent="#accordionPayments">
                                            <div class="accordion-body text-muted">
                                                Currently, we support Credit Card, Debit Card, Net Banking, and UPI payments through our secure external payment gateway.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="pHeadingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pCollapseTwo" aria-expanded="false" aria-controls="pCollapseTwo">
                                                How can I get my payment receipt?
                                            </button>
                                        </h2>
                                        <div id="pCollapseTwo" class="accordion-collapse collapse" aria-labelledby="pHeadingTwo" data-bs-parent="#accordionPayments">
                                            <div class="accordion-body text-muted">
                                                After a successful transaction, you can view your payment history and download or print the PDF receipt directly from the "Pay Tax" section on your dashboard.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- CERTIFICATES FAQ -->
                            <div class="tab-pane fade" id="pills-certs" role="tabpanel" aria-labelledby="pills-certs-tab">
                                <div class="accordion" id="accordionCerts">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="certHeadingOne">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#certCollapseOne" aria-expanded="false" aria-controls="certCollapseOne">
                                                What certificates can I apply for?
                                            </button>
                                        </h2>
                                        <div id="certCollapseOne" class="accordion-collapse collapse" aria-labelledby="certHeadingOne" data-bs-parent="#accordionCerts">
                                            <div class="accordion-body text-muted">
                                                You can apply for Income Certificates, Domicile Certificates, BPL Certificates, and register Birth & Death instances through the Certificates section in the menu.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="certHeadingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#certCollapseTwo" aria-expanded="false" aria-controls="certCollapseTwo">
                                                What is the typical processing time for certificate issuance?
                                            </button>
                                        </h2>
                                        <div id="certCollapseTwo" class="accordion-collapse collapse" aria-labelledby="certHeadingTwo" data-bs-parent="#accordionCerts">
                                            <div class="accordion-body text-muted">
                                                Income and Domicile certificates typically take 7-10 working days to process as they require manual verification by local government administrators. Once approved, the digitally signed PDF certificate will be generated and available for download.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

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
