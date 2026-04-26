<?php
session_start();
include("db/connection.php");

if(!isset($_SESSION['user_id']) && !isset($_SESSION['uid'])){
    die("Unauthorized Access");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'] ?? $_SESSION['uid'];

$sql = "SELECT * FROM birth_death_registrations WHERE reg_id='$id' AND user_id='$user_id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if(!$row){
    die("Record not found or access denied.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Receipt #<?php echo $row['reg_id']; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            color: #333;
            padding: 20px;
        }
        .receipt-container {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .header h2 { margin: 0; color: #1f4b8f; }
        .header p { margin: 5px 0 0 0; color: #666; font-size: 14px; }
        .receipt-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        table td.label {
            font-weight: bold;
            width: 40%;
            color: #555;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .print-btn {
            display: block;
            width: 150px;
            margin: 30px auto;
            padding: 10px;
            text-align: center;
            background: #1f4b8f;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }
        @media print {
            .print-btn { display: none; }
            .receipt-container { box-shadow: none; border: none; padding: 0; }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="header">
        <h2>DIGITAL MUNICIPAL CORPORATION</h2>
        <p>Official Registration Portal</p>
    </div>
    
    <div class="receipt-title">
        <?php echo strtoupper($row['reg_type']); ?> APPLICATION RECEIPT
    </div>

    <table>
        <tr>
            <td class="label">Reference ID:</td>
            <td><strong>#<?php echo str_pad($row['reg_id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
        </tr>
        <tr>
            <td class="label">Registration Type:</td>
            <td><?php echo htmlspecialchars($row['reg_type']); ?> Application</td>
        </tr>
        <tr>
            <td class="label">Name of Person:</td>
            <td><?php echo htmlspecialchars($row['person_name']); ?></td>
        </tr>
        <tr>
            <td class="label">Gender:</td>
            <td><?php echo htmlspecialchars($row['gender']); ?></td>
        </tr>
        <tr>
            <td class="label">Event Date:</td>
            <td><?php echo date('d M Y', strtotime($row['event_date'])); ?></td>
        </tr>
        <tr>
            <td class="label">Place of Event:</td>
            <td><?php echo htmlspecialchars($row['place_of_event']); ?></td>
        </tr>
        <tr>
            <td class="label">Applicant Contact:</td>
            <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
        </tr>
        <tr>
            <td class="label">Application Status:</td>
            <td><span style="background:#ffc107; padding:3px 8px; border-radius:12px; font-size:12px; font-weight:bold; color:#000;">Pending Review</span></td>
        </tr>
        <tr>
            <td class="label">Date Applied:</td>
            <td><?php echo date('d M Y - h:i A', strtotime($row['applied_date'])); ?></td>
        </tr>
    </table>

    <div class="footer">
        <p>Please keep this receipt for future reference. You can check the status of your application in the "My Registrations" portal.</p>
        <p>For any queries, contact the Municipal Corporation Helpdesk.</p>
    </div>
</div>

<button class="print-btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print Receipt</button>

<script>
    window.onload = function() {
        // Automatically open print dialog when the page loads
        window.print();
    }
</script>
</body>
</html>
