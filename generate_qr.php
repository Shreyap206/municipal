<?php
$id = $_GET['id'];

$data = "http://localhost/Shreya/municipal/verify.php?id=".$id;

$qr = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=".$data;

file_put_contents("qrcodes/".$id.".png", file_get_contents($qr));

echo "QR Generated";
?>