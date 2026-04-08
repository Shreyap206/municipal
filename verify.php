<?php
include("db/connection.php");

$id = $_GET['id'];

$q = mysqli_query($conn,"SELECT * FROM certificates WHERE cert_id='$id'");
$r = mysqli_fetch_assoc($q);
?>

<h2>Certificate Verification</h2>

<?php if($r){ ?>

<p>Certificate ID: <?php echo $r['cert_id']; ?></p>
<p>Type: <?php echo $r['certificate_type']; ?></p>
<p>Status: <?php echo $r['status']; ?></p>

<?php } else { ?>

<h3>Invalid Certificate</h3>

<?php } ?>