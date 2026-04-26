<?php
session_start();
include("db/connection.php");
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Authentication check
if(!isset($_SESSION['user_id']) && !isset($_SESSION['uid']) && !isset($_GET['admin'])){
    die("Unauthorized Access");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch registration data
$q = mysqli_query($conn, "SELECT * FROM birth_death_registrations WHERE reg_id='$id'");
$row = mysqli_fetch_assoc($q);

if(!$row){
    die("Record not found.");
}

// Check if status is Approved
if(strtolower($row['status']) != 'approved'){
    die("Certificate is not approved yet.");
}

$type = $row['reg_type'];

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
    border: 4px solid ' . ($type == "Birth" ? "#27ae60" : "#c0392b") . ';
    padding: 12px;
}
.inner-container {
    border: 1px solid ' . ($type == "Birth" ? "#27ae60" : "#c0392b") . ';
    padding: 50px 40px;
    text-align: center;
    position: relative;
    height: 880px; 
    box-sizing: border-box;
}
.header { 
    font-size: 34px; 
    font-weight: bold; 
    color: #2c3e50; 
    margin-bottom: 8px; 
    text-transform: uppercase; 
    letter-spacing: 2px;
}
.sub-header { 
    font-size: 18px; 
    color: #7f8c8d; 
    margin-bottom: 50px; 
    font-style: italic; 
    letter-spacing: 1px;
}
.cert-title { 
    font-size: 38px; 
    font-weight: bold; 
    margin-bottom: 50px; 
    text-transform: uppercase; 
    color: ' . ($type == "Birth" ? "#27ae60" : "#c0392b") . '; 
    letter-spacing: 3px;
}
.content { 
    font-size: 18px; 
    line-height: 2.2; 
    text-align: justify; 
    margin: 0 auto; 
    width: 90%; 
}
.field-label { 
    font-weight: bold; 
    display: inline-block; 
    width: 200px; 
    color: #2c3e50;
}
.bold-text {
    font-weight: bold;
    font-size: 19px;
    border-bottom: 1px dotted #7f8c8d;
    padding-bottom: 2px;
    color: #000;
}
.watermark { 
    position: absolute; 
    left: 0; top: 35%; 
    width: 100%;
    font-size: 110px; 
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
    margin: 60px auto 0 auto;
    width: 90%;
}
.footer-table {
    width: 90%;
    margin: 80px auto 0 auto;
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

<div class="watermark">' . strtoupper($type) . '<br>CERTIFICATE</div>

<div class="header">DIGITAL MUNICIPAL CORPORATION</div>
<div class="sub-header">Department of Public Health & Registry</div>
';

if($type == 'Birth'){
    $html .= '
    <div class="cert-title">CERTIFICATE OF BIRTH</div>
    <div class="content">
        <p>This is to certify that the birth of <span class="bold-text">' . htmlspecialchars($row['person_name']) . '</span> (Gender: ' . htmlspecialchars($row['gender']) . ') 
        took place on <span class="bold-text">' . date('d F Y', strtotime($row['event_date'])) . '</span>.</p>
        <p><span class="field-label">Place of Birth:</span> <span class="bold-text">' . htmlspecialchars($row['place_of_event']) . '</span></p>
        <p><span class="field-label">Father\'s Name:</span> <span class="bold-text">' . htmlspecialchars($row['father_name']) . '</span></p>
        <p><span class="field-label">Mother\'s Name:</span> <span class="bold-text">' . htmlspecialchars($row['mother_name']) . '</span></p>
    </div>
    <p class="legal-text">This certificate is issued under the official public records of the Births and Deaths Registration Act. It serves as legal proof of birth within the municipal jurisdiction.</p>
    ';
} else {
    $html .= '
    <div class="cert-title">CERTIFICATE OF DEATH</div>
    <div class="content">
        <p>This is to certify that the death of <span class="bold-text">' . htmlspecialchars($row['person_name']) . '</span> (Gender: ' . htmlspecialchars($row['gender']) . ') 
        occurred on <span class="bold-text">' . date('d F Y', strtotime($row['event_date'])) . '</span>.</p>
        <p><span class="field-label">Place of Death:</span> <span class="bold-text">' . htmlspecialchars($row['place_of_event']) . '</span></p>
        <p><span class="field-label">Cause/Reason:</span> <span class="bold-text">' . htmlspecialchars($row['reason']) . '</span></p>
        <p><span class="field-label">Father\'s Name:</span> <span class="bold-text">' . htmlspecialchars($row['father_name']) . '</span></p>
        <p><span class="field-label">Mother\'s Name:</span> <span class="bold-text">' . htmlspecialchars($row['mother_name']) . '</span></p>
    </div>
    <p class="legal-text">This certificate is issued under the official public records of the Births and Deaths Registration Act. It serves as authoritative documentation of death.</p>
    ';
}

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
            <p style="margin:0 0 10px 0;">Reg No: <span class="bold-text">' . str_pad($row['reg_id'], 6, "0", STR_PAD_LEFT) . '</span></p>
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
                <div class="signature-line">Municipal Registrar<br>Signature</div>
            </div>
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

// Output the generated PDF to Browser
$dompdf->stream(strtolower($type) . "_certificate_" . $row['reg_id'] . ".pdf", array("Attachment" => false));
?>
