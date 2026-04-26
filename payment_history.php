<?php
session_start();
include("db/connection.php");

if(!isset($_SESSION['uid']) && !isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['uid'] ?? $_SESSION['user_id'];
$q = mysqli_query($conn,"SELECT * FROM payments WHERE user_id='$uid' ORDER BY payment_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment History | Digital Municipal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .main-card { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 30px; }
        .table th { background-color: #f8f9fa; color: #495057; font-weight: 600; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Payment History</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill"><i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard</a>
    </div>

    <div class="main-card">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Receipt No</th>
                    <th>Property ID</th>
                    <th>Tax Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($q) > 0): ?>
                    <?php while($row=mysqli_fetch_assoc($q)){ ?>
                    <tr>
                        <td class="fw-bold text-secondary">#<?php echo $row['payment_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['property_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['tax_type']); ?></td>
                        <td class="fw-bold">₹<?php echo $row['amount']; ?></td>
                        <td>
                            <?php if($row['status'] == 'Paid'): ?>
                                <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Paid</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted"><small><?php echo date('d M Y, h:i A', strtotime($row['date'])); ?></small></td>
                        <td>
                            <a href="receipt.php?pay_id=<?php echo $row['payment_id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="fa-solid fa-download me-1"></i> Receipt
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-receipt fs-3 mt-3 mb-2 d-block"></i> No payment history found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>