<?php
session_start();
include("db/connection.php");
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if(!isset($_SESSION['user_id']) && !isset($_SESSION['uid']) && !isset($_GET['admin'])){
    die("Unauthorized Access");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$q = mysqli_query($conn, "SELECT * FROM income_certificates WHERE id='$id'");
$row = mysqli_fetch_assoc($q);

if(!$row){
    die("Record not found.");
}

if(strtolower($row['status']) != 'approved'){
    die("Certificate is not approved yet.");
}

$date_issued = date('d F Y', strtotime($row['applied_date']));
$cert_id = "INC-" . date('Y') . "-" . str_pad($row['id'], 6, '0', STR_PAD_LEFT);

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Income Certificate</title>
    <style>
        @page { margin: 40px; }
        body { font-family: "Helvetica", "Arial", sans-serif; color: #222; }
        .border-outer {
            border: 4px solid #1f4b8f;
            padding: 8px;
        }
        .border-inner {
            border: 1px solid #1f4b8f;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            color: #1f4b8f;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .header h3 {
            margin: 0;
            font-size: 16px;
            color: #555;
            font-weight: normal;
        }
        .cert-title {
            margin: 30px 0;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .content {
            font-size: 16px;
            line-height: 1.8;
            text-align: justify;
            margin-bottom: 40px;
        }
        .dynamic-field {
            font-weight: bold;
            border-bottom: 1px dashed #555;
            padding: 0 5px;
        }
        table.footer-table {
            width: 100%;
            margin-top: 50px;
        }
        td.date-box {
            width: 50%;
            text-align: left;
            vertical-align: bottom;
            font-size: 14px;
            color: #555;
        }
        td.sign-box {
            width: 50%;
            text-align: right;
        }
        .signature-img {
            max-width: 150px;
            max-height: 60px;
            opacity: 0.8;
            margin-bottom: 5px;
        }
        .authority {
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="border-outer">
    <div class="border-inner">
        <div class="header">
            <h1>DIGITAL MUNICIPAL CORPORATION</h1>
            <h3>Department of Revenue & Civil Supplies</h3>
        </div>

        <div class="cert-title">INCOME CERTIFICATE</div>

        <div class="content">
            This is to certify that 
            <span class="dynamic-field"> Shri / Smt. '.htmlspecialchars($row['full_name']).' </span>, 
            resident of <span class="dynamic-field"> '.htmlspecialchars($row['full_address']).', '.htmlspecialchars($row['village']).', Taluka '.htmlspecialchars($row['taluka']).', District '.htmlspecialchars($row['district']).', '.htmlspecialchars($row['state']).' </span>, 
            has applied for an Income Certificate.
            <br><br>
            Based on the declaration and documents verified, it is certified that the total Annual Income of the applicant\'s family from all sources ('.htmlspecialchars($row['source_of_income']).') 
            is <span class="dynamic-field"> ₹ '.number_format($row['annual_income'], 2).' </span> 
            for the current financial year.
            <br><br>
            This certificate is issued for official purposes and is valid for a period of one year from the date of issue.
        </div>

        <table class="footer-table">
            <tr>
                <td class="date-box">
                    <strong>Certificate No:</strong> '.$cert_id.'<br><br>
                    <strong>Date of Issue:</strong> '.$date_issued.'<br>
                    <strong>Place:</strong> Municipal Headquarters
                </td>
                <td class="sign-box">
                    <!-- Base64 Placeholder / or empty space if no image is available. In a real system, you would insert an admin signature image here -->
                    <div style="color: #2e6bdc; font-family: cursive; font-size: 20px; font-weight: bold; transform: rotate(-5deg); margin-bottom: 10px;">
                        Municipal Admin
                    </div>
                    <div class="authority">Issuing Authority<br>Digital Municipal Corporation</div>
                </td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>';

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');

$dompdf->render();
$dompdf->stream($cert_id . '.pdf', ["Attachment" => false]);
?>
