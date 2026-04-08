<?php
session_start();
include("db/connection.php");

$uid=$_SESSION['uid'];

$q=mysqli_query($conn,"
SELECT * FROM notifications 
WHERE user_id='$uid' 
AND status='Unread'
ORDER BY id DESC LIMIT 1
");

$row=mysqli_fetch_assoc($q);

if($row){
echo $row['message'];

/* Mark as Read */
mysqli_query($conn,"
UPDATE notifications 
SET status='Read'
WHERE id='".$row['id']."'
");
}
?>