<?php
session_start();
include("db/connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? "User";

// Fetch user's Application ID from the database
$user_q = mysqli_query($conn, "SELECT application_id FROM users WHERE user_id='$user_id'");
$user_data = mysqli_fetch_assoc($user_q);
$app_id = !empty($user_data['application_id']) ? $user_data['application_id'] : "APP-" . rand(100000, 999999);

$success = "";
$error_msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $property_id = mysqli_real_escape_string($conn, $_POST['property_id']);
    $tax_type = mysqli_real_escape_string($conn, $_POST['tax_type']);
    $house_type = mysqli_real_escape_string($conn, $_POST['house_type'] ?? "");
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $upi_id = mysqli_real_escape_string($conn, $_POST['upi_id'] ?? "");

    $sql = "INSERT INTO payments 
    (user_id, name, property_id, tax_type, house_type, amount, payment_method, upi_id, status)
    VALUES 
    ('$user_id','$name','$property_id','$tax_type','$house_type','$amount','$payment_method','$upi_id','Paid')";

    if(mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        $success = "✅ Payment Successful! Your payment ID is " . $last_id;
        $success .= '&nbsp; <a href="receipt.php?pay_id=' . $last_id . '" target="_blank" class="btn btn-sm btn-light border ms-2"><i class="fa-solid fa-download me-1"></i> Download Invoice</a>';
    } else {
        $error_msg = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay Tax</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap and FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { 
            background: #f4f7f6; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }

        .navbar {
            background: linear-gradient(135deg, #2e6bdc, #1f4b8f);
            padding: 15px 25px;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.2rem;
        }

        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
        }

        .main-container {
            max-width: 600px;
            margin: 50px auto;
        }

        .tax-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: none;
        }

        .tax-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .tax-header h2 {
            font-weight: 700;
            color: #2e6bdc;
            margin-bottom: 5px;
        }

        .tax-header p {
            color: #6c757d;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            transition: all 0.3s;
            background-color: #f8f9fa;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2e6bdc;
            box-shadow: 0 0 0 0.2rem rgba(46, 107, 220, 0.25);
            background-color: #fff;
        }
        
        .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
            cursor: not-allowed;
            color: #495057;
            font-weight: 600;
        }

        .btn-pay {
            background: linear-gradient(135deg, #2e6bdc, #1f4b8f);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            margin-top: 25px;
            transition: all 0.3s ease;
        }

        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(46, 107, 220, 0.3);
        }

        .qr-container {
            text-align: center;
            margin-top: 15px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 1px dashed #ced4da;
        }

        .qr-container p {
            font-weight: 600;
            color: #495057;
            margin-bottom: 10px;
        }

        .qr-container img {
            width: 180px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>

    <script>
        function updateAmount() {
            let tax = document.getElementById("tax_type").value;
            let houseType = document.getElementById("house_type").value;
            let amount = document.getElementById("amount");
            let houseDiv = document.getElementById("houseDiv");

            if (tax === "Water") {
                amount.value = 200;
                houseDiv.style.display = "none";
                document.getElementById("house_type").removeAttribute("required");
            } else if (tax === "House") {
                houseDiv.style.display = "block";
                document.getElementById("house_type").setAttribute("required", "true");
                
                if (houseType === "Small") amount.value = 500;
                else if (houseType === "Medium") amount.value = 1000;
                else if (houseType === "Large") amount.value = 2000;
                else amount.value = "";
            } else {
                amount.value = "";
                houseDiv.style.display = "none";
            }
        }

        function showPayment() {
            let method = document.getElementById("payment_method").value;
            let upiDiv = document.getElementById("upiDiv");
            let qrDiv = document.getElementById("qrDiv");
            let qrImg = document.getElementById("qrCodeImg");
            let upiInput = document.getElementById("upi_id");

            upiDiv.style.display = "none";
            qrDiv.style.display = "none";
            upiInput.removeAttribute("required");

            if (method === "UPI") {
                upiDiv.style.display = "block";
                upiInput.setAttribute("required", "true");
            } else if (method === "QR") {
                qrDiv.style.display = "block";
                // Generate a random dynamic QR code
                let randomData = "PAY-" + Math.floor(Math.random() * 1000000000);
                qrImg.src = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" + randomData;
            }
        }
    </script>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fa-solid fa-city me-2"></i> DIGITAL MUNICIPAL SYSTEM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php"><i class="fa-solid fa-house me-1"></i> Dashboard</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container main-container">
    <div class="tax-card">
        <div class="tax-header">
            <h2><i class="fa-solid fa-file-invoice-dollar me-2"></i>Pay Tax</h2>
            <p>Fill up the form to pay your municipal taxes securely.</p>
            <a href="payment_history.php" class="btn btn-outline-primary btn-sm rounded-pill mt-1"><i class="fa-solid fa-clock-rotate-left me-1"></i> View Payment History</a>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($error_msg): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error_msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="POST">
            
            <div class="mb-3">
                <label class="form-label">Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-user text-muted"></i></span>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user_name); ?>" readonly required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Application / Property ID</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-hashtag text-muted"></i></span>
                    <input type="text" name="property_id" class="form-control" value="<?php echo $app_id; ?>" readonly required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Tax Type</label>
                <select name="tax_type" id="tax_type" class="form-select" onchange="updateAmount()" required>
                    <option value="">Select Tax Type</option>
                    <option value="Water">Water Tax</option>
                    <option value="House">House Tax</option>
                </select>
            </div>

            <div class="mb-3" id="houseDiv" style="display:none;">
                <label class="form-label">House Type</label>
                <select name="house_type" id="house_type" class="form-select" onchange="updateAmount()">
                    <option value="">Select House Type</option>
                    <option value="Small">Small (₹500)</option>
                    <option value="Medium">Medium (₹1000)</option>
                    <option value="Large">Large (₹2000)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Amount (₹)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-indian-rupee-sign text-muted"></i></span>
                    <input type="text" name="amount" id="amount" class="form-control fw-bold text-success" readonly required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-select" onchange="showPayment()" required>
                    <option value="">Select Method</option>
                    <option value="UPI">UPI Payment</option>
                    <option value="QR">Scan QR Code</option>
                </select>
            </div>

            <div class="mb-3" id="upiDiv" style="display:none;">
                <label class="form-label">Enter UPI ID</label>
                <input type="text" name="upi_id" id="upi_id" class="form-control" placeholder="e.g. name@okhdfcbank">
            </div>

            <div id="qrDiv" class="qr-container" style="display:none;">
                <p><i class="fa-solid fa-qrcode me-2"></i>Scan this QR Code with any UPI App</p>
                <img id="qrCodeImg" src="" alt="Dynamic QR Code">
            </div>

            <button type="submit" class="btn btn-pay">
                <i class="fa-solid fa-shield-halved me-2"></i>Pay Now
            </button>

        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>