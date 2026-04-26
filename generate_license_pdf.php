<?php
session_start();
include("db/connection.php");
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if(!isset($_SESSION['user_id']) && !isset($_GET['admin'])){
    die("Unauthorized Access");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch permission data
$q = mysqli_query($conn, "SELECT lp.*, u.user_name FROM licenses_permissions lp LEFT JOIN users u ON lp.user_id = u.user_id WHERE id='$id'");
$row = mysqli_fetch_assoc($q);

if(!$row){
    die("Record not found.");
}

// Check if status is Approved
if(strtolower($row['status']) != 'approved' && !isset($_GET['preview'])){
    die("Permission is not approved yet.");
}

$type = $row['type'];
$applicant = $row['user_name'];
$business = $row['business_name'];
$address = $row['address'];
$applied_date = date('d M Y', strtotime($row['applied_on']));

$color = "#2c3e50"; // default
if(strpos($type, 'Shop') !== false) $color = "#e74c3c";
if(strpos($type, 'Building') !== false) $color = "#16a085";
if(strpos($type, 'Event') !== false) $color = "#2980b9";
if(strpos($type, 'Trade') !== false) $color = "#d35400";

$html = '
<style>
@page { margin: 30px; }
body { 
    font-family: "Helvetica", "Arial", sans-serif; 
    color: #333; 
    margin: 0;
    padding: 0;
}
.certificate-container {
    border: 4px solid ' . $color . ';
    padding: 12px;
}
.inner-container {
    border: 1px solid ' . $color . ';
    padding: 30px 40px;
    text-align: center;
    position: relative;
    height: 900px; 
    box-sizing: border-box;
}
.main-table {
    width: 100%;
    height: 100%;
    border-collapse: collapse;
}
.header { 
    font-size: 30px; 
    font-weight: bold; 
    color: #2c3e50; 
    margin-bottom: 8px; 
    text-transform: uppercase; 
    letter-spacing: 2px;
}
.sub-header { 
    font-size: 16px; 
    color: #7f8c8d; 
    margin-bottom: 40px; 
    font-style: italic; 
    letter-spacing: 1px;
}
.cert-title { 
    font-size: 36px; 
    font-weight: bold; 
    margin-bottom: 40px; 
    text-transform: uppercase; 
    color: ' . $color . '; 
    letter-spacing: 3px;
}
.content { 
    font-size: 18px; 
    line-height: 2.4; 
    text-align: justify; 
    margin: 0 auto; 
    width: 90%; 
}
.field-label { 
    font-weight: bold; 
    display: inline-block; 
    width: 220px; 
    color: #2c3e50;
}
.bold-text {
    font-weight: bold;
    font-size: 20px;
    border-bottom: 1px dotted #7f8c8d;
    padding-bottom: 2px;
    color: #000;
}
.watermark { 
    position: absolute; 
    left: 0; top: 35%; 
    width: 100%;
    font-size: 100px; 
    color: rgba(0,0,0,0.03); 
    transform: rotate(-35deg); 
    font-weight: 900; 
    z-index: -1; 
    text-transform: uppercase;
    text-align: center;
    line-height: 1.2;
}
.legal-text {
    font-size: 14px; 
    color: #7f8c8d; 
    font-style: italic; 
    text-align: justify; 
    margin: 50px auto 0 auto;
    width: 90%;
}
.footer-table {
    width: 100%;
    border-collapse: collapse;
}
.footer-table td {
    vertical-align: bottom;
}
.date-section {
    text-align: left;
    font-size: 16px;
    color: #2c3e50;
    width: 50%;
}
.signature-section {
    text-align: right;
    width: 50%;
}
.signature-box {
    display: inline-block;
    text-align: center;
}
.signature-line { 
    border-top: 1px solid #2c3e50; 
    width: 220px; 
    padding-top: 8px; 
    font-weight: bold; 
    font-size: 15px;
    margin-top: 5px;
    color: #2c3e50;
    text-transform: uppercase;
}
</style>
<div class="certificate-container">
<div class="inner-container">

<div class="watermark">AUTHORIZED<br>'.strtoupper(str_replace(' License', '', str_replace(' Permission', '', $type))).'</div>

<table class="main-table">
<tr>
<td valign="top" style="text-align: center;">

    <div class="header">DIGITAL MUNICIPAL CORPORATION</div>
    <div class="sub-header">Department of Permits & Licensing</div>

    <div class="cert-title">' . strtoupper($type) . '</div>
    <div class="content">
        <p>This is to officially certify and grant permission to <span class="bold-text">' . htmlspecialchars($applicant) . '</span> for commercial and legal operations within the municipal boundaries under the requested category.</p>
        <br>
        <p><span class="field-label">License Type:</span> <span class="bold-text">' . htmlspecialchars($type) . '</span></p>
        <p><span class="field-label">Registered Name:</span> <span class="bold-text">' . htmlspecialchars($business) . '</span></p>
        <p><span class="field-label">Official Address:</span> <span class="bold-text">' . htmlspecialchars($address) . '</span></p>
        <p><span class="field-label">Date of Application:</span> <span class="bold-text">' . $applied_date . '</span></p>
    </div>
    <p class="legal-text">This document grants the named applicant the legal permission to operate as stated above within the municipality. It must be displayed prominently at the physical location and produced to authorities upon request.</p>

</td>
</tr>
<tr>
<td valign="bottom" style="height: 120px;">
';

// Fetch Admin Signature
$sig_q = mysqli_query($conn, "SELECT signature_image FROM admin LIMIT 1");
$sig_file = '';
if($sig_row = mysqli_fetch_assoc($sig_q)){
    $sig_file = $sig_row['signature_image'];
}

$html .= '
    <table class="footer-table">
        <tr>
            <td class="date-section">
                <p style="margin:0 0 10px 0;">License No: <span class="bold-text">LIC-' . date('Y') . '-' . str_pad($row['id'], 5, "0", STR_PAD_LEFT) . '</span></p>
                <p style="margin:0;">Date of Issue: <span class="bold-text">' . date('d F Y') . '</span></p>
            </td>
            <td class="signature-section">
                <div class="signature-box">
';

if (!empty($sig_file) && file_exists(__DIR__ . '/uploads/' . $sig_file)) {
    $type_img = pathinfo(__DIR__ . '/uploads/' . $sig_file, PATHINFO_EXTENSION);
    $data = file_get_contents(__DIR__ . '/uploads/' . $sig_file);
    $base64 = 'data:image/' . $type_img . ';base64,' . base64_encode($data);
    $html .= '<img src="' . $base64 . '" style="height: 60px; margin-bottom: 5px;" /><br>';
} else {
    $html .= '<br><br><br>';
}

$html .= '
                    <div class="signature-line">Licensing Authority<br>Signature</div>
                </div>
            </td>
        </tr>
    </table>
</td>
</tr>
</table>
</div>
</div>
';

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$clean_type = strtolower(str_replace(' ', '_', $type));
$dompdf->stream($clean_type . "_" . $row['id'] . ".pdf", array("Attachment" => false));
?>
