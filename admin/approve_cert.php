<?php
include("../db/connection.php");

$id=$_GET['id'];

/* Get user id + type */
$q=mysqli_query($conn,"SELECT * FROM certificates WHERE cert_id='$id'");
$row=mysqli_fetch_assoc($q);

$uid=$row['user_id'];
$type=$row['certificate_type'];

/* Update Status */
mysqli_query($conn,"UPDATE certificates
SET status='Approved'
WHERE cert_id='$id'");

$data = "http://localhost/Shreya/municipal/verify.php?id=".$id;
$qr = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=".$data;
file_put_contents("qrcodes/".$id.".png", file_get_contents($qr));

/* Insert Notification */
$msg="Your $type Certificate has been Approved";

mysqli_query($conn,"INSERT INTO notifications(user_id,message)
VALUES('$uid','$msg')");

header("Location:admin_dashboard.php");
?>
