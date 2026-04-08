<?php
session_start();
include("db/connection.php");

if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

require 'vendor/autoload.php';

use Dompdf\Dompdf;

$uid = $_SESSION['uid'];

/* Fetch Latest Payment */
$q = mysqli_query($conn,"SELECT * FROM payments 
                        WHERE user_id='$uid' 
                        ORDER BY payment_id DESC 
                        LIMIT 1");

if(mysqli_num_rows($q)==0){
    echo "No Payment Found";
    exit();
}

$row = mysqli_fetch_assoc($q);

/* Professional Receipt HTML */
$html = '
<div style="border:2px solid black;padding:20px;font-family:Arial">
    <h1 style="text-align:center;">Municipal Corporation</h1>
    <h3 style="text-align:center;">Tax Payment Receipt</h3>
    <hr>

    <p><b>Receipt No:</b> '.$row['payment_id'].'</p>
    <p><b>User ID:</b> '.$uid.'</p>
    <p><b>Amount Paid:</b> ₹'.$row['tax_amount'].'</p>
    <p><b>Status:</b> '.$row['payment_status'].'</p>
    <p><b>Date:</b> '.$row['payment_date'].'</p>

    <br><br>
    <p>Thank you for your payment.</p>
</div>
';

/* Generate PDF */
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4","portrait");
$dompdf->render();

/* Download */
$dompdf->stream("Municipal_Receipt.pdf", ["Attachment"=>1]);
exit();
?>