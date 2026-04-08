<?php
session_start();
include("db/connection.php");

$user_id = $_SESSION['user_id'] ?? 1;
$q = mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($q);
$name = $_POST['name'];

$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $property_id = $_POST['property_id'];
    $tax_type = $_POST['tax_type'];
    $house_type = $_POST['house_type'] ?? "";
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $upi_id = $_POST['upi_id'] ?? "";

    $sql = "INSERT INTO payments 
    (user_id, name, property_id, tax_type, house_type, amount, payment_method, upi_id)
    VALUES 
    ('$user_id','$name','$property_id','$tax_type','$house_type','$amount','$payment_method','$upi_id')";

    if(mysqli_query($conn, $sql)) {
        $success = "✅ Payment Successful!";
    } else {
        $success = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay Tax</title>

    <style>
        body { font-family: Arial; background:#f4f6f9; margin:0; }

        .navbar {
            background:#2e6bdc;
            color:white;
            padding:15px;
            display:flex;
            justify-content:space-between;
        }

        .navbar a {
            color:white;
            margin-left:15px;
            text-decoration:none;
        }

        .container {
            width:500px;
            margin:40px auto;
            background:white;
            padding:25px;
            border-radius:8px;
        }

        input, select {
            width:100%;
            padding:10px;
            margin-top:10px;
        }

        button {
            width:100%;
            padding:12px;
            background:#2e6bdc;
            color:white;
            border:none;
            margin-top:15px;
        }

        .success {
            text-align:center;
            color:green;
            margin-bottom:10px;
        }

        .qr {
            text-align:center;
            margin-top:10px;
        }

        .qr img {
            width:150px;
        }
    </style>

    <script>
        function updateAmount() {
            let tax = document.getElementById("tax_type").value;
            let houseType = document.getElementById("house_type").value;
            let amount = document.getElementById("amount");

            if(tax === "Water") {
                amount.value = 200;
                document.getElementById("houseDiv").style.display = "none";
            } else {
                document.getElementById("houseDiv").style.display = "block";

                if(houseType === "Small") amount.value = 500;
                else if(houseType === "Medium") amount.value = 1000;
                else if(houseType === "Large") amount.value = 2000;
            }
        }

        function showPayment() {
            let method = document.getElementById("payment_method").value;

            document.getElementById("upiDiv").style.display = "none";
            document.getElementById("qrDiv").style.display = "none";

            if(method === "UPI") {
                document.getElementById("upiDiv").style.display = "block";
            } else if(method === "QR") {
                document.getElementById("qrDiv").style.display = "block";
            }
        }
    </script>
</head>

<body>

<div class="navbar">
    <div>DIGITAL MUNICIPAL SYSTEM</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="pay_tax.php">Pay Tax</a>
    </div>
</div>

<div class="container">

<h2>🧾 Pay Tax</h2>

<?php if($success) echo "<div class='success'>$success</div>"; ?>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="text" name="property_id" placeholder="Property ID" required>

<label>Tax Type</label>
<select name="tax_type" id="tax_type" onchange="updateAmount()" required>
    <option value="">Select</option>
    <option value="Water">Water Tax</option>
    <option value="House">House Tax</option>
</select>

<div id="houseDiv" style="display:none;">
    <label>House Type</label>
    <select name="house_type" id="house_type" onchange="updateAmount()">
        <option value="">Select</option>
        <option value="Small">Small</option>
        <option value="Medium">Medium</option>
        <option value="Large">Large</option>
    </select>
</div>

<label>Amount</label>
<input type="text" name="amount" id="amount" readonly>

<label>Payment Method</label>
<select name="payment_method" id="payment_method" onchange="showPayment()" required>
    <option value="">Select</option>
    <option value="UPI">UPI</option>
    <option value="QR">QR Code</option>
</select>

<div id="upiDiv" style="display:none;">
    <input type="text" name="upi_id" placeholder="Enter UPI ID">
</div>

<div id="qrDiv" class="qr" style="display:none;">
    <p>Scan QR to Pay</p>
    <img src="qr.png" alt="QR Code">
</div>

<button type="submit">Pay Now</button>

</form>

</div>

</body>
</html>