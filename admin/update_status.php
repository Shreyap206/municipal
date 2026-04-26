<?php
include("../db/connection.php");

$id = $_GET['id'];

mysqli_query($conn,"UPDATE complaints SET status='Done' WHERE complaint_id='$id'");

header("Location: complaints.php");
?>