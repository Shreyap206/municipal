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

$q = mysqli_query($conn, "SELECT * FROM marriage_certificates WHERE id='$id'");
$row = mysqli_fetch_assoc($q);

if(!$row){
    die("Record not found.");
}

if(strtolower($row['status']) != 'approved'){
    die("Certificate is not approved yet.");
}

$date_issued = date('d F Y', strtotime($row['applied_date']));
$cert_id = "MAR-" . date('Y') . "-" . str_pad($row['id'], 6, '0', STR_PAD_LEFT);

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Marriage Certificate</title>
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
            background-color: #ffffff;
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
            color: #000000;
        }
        .content {
            font-size: 16px;
            line-height: 1.8;
            text-align: justify;
            margin-bottom: 40px;
            color: #333;
        }
        .dynamic-field {
            font-weight: bold;
            border-bottom: 1px dashed #555;
            padding: 0 5px;
            color: #000;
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
        .authority {
            font-weight: bold;
            font-size: 14px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="border-outer">
    <div class="border-inner">
        <div class="header">
            <h1>DIGITAL MUNICIPAL CORPORATION</h1>
            <h3>Department of Civil Registrations</h3>
        </div>

        <div class="cert-title">CERTIFICATE OF MARRIAGE</div>

        <div class="content">
            This is to certify that the marriage between 
            <span class="dynamic-field"> Shri ' . htmlspecialchars($row['husband_name']) . ' </span>
            (Aadhaar: ' . htmlspecialchars($row['husband_aadhaar']) . ') and 
            <span class="dynamic-field"> Smt ' . htmlspecialchars($row['wife_name']) . ' </span>
            (Aadhaar: ' . htmlspecialchars($row['wife_aadhaar']) . ')
            was solemnized on <span class="dynamic-field"> ' . date('d F Y', strtotime($row['marriage_date'])) . ' </span> 
            at <span class="dynamic-field"> ' . htmlspecialchars($row['marriage_location']) . ' </span>.
            <br><br>
            The marriage has been duly registered under the relevant provisions of the law, with the witnesses 
            <span class="dynamic-field"> ' . htmlspecialchars($row['witness_1_name']) . ' </span> and 
            <span class="dynamic-field"> ' . htmlspecialchars($row['witness_2_name']) . ' </span>.
            <br><br>
            This official Certificate of Marriage is issued based on the declarations and documents verified by the municipal authority.
        </div>

        <table class="footer-table">
            <tr>
                <td class="date-box">
                    <strong>Registration No:</strong> '.$cert_id.'<br><br>
                    <strong>Date of Issue:</strong> '.$date_issued.'<br>
                    <strong>Place:</strong> Municipal Headquarters
                </td>
                <td class="sign-box">
                    <div style="color: #2e6bdc; font-family: cursive; font-size: 20px; font-weight: bold; transform: rotate(-5deg); margin-bottom: 10px;">
                        Municipal Registrar
                    </div>
                    <div class="authority">Registrar of Marriages<br>Digital Municipal Corporation</div>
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
