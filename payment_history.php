<?php
session_start();
include("db/connection.php");

$uid=$_SESSION['uid'];
$q=mysqli_query($conn,"SELECT * FROM payments WHERE user_id='$uid'");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
<h3>Payment History</h3>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>
<td><?php echo $row['payment_id']; ?></td>
<td><?php echo $row['tax_amount']; ?></td>
<td><span class="badge bg-success"><?php echo $row['payment_status']; ?></span></td>
<td><?php echo $row['payment_date']; ?></td>
</tr>

<?php } ?>

</table>
</div>