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

$q = mysqli_query($conn, "SELECT * FROM bpl_certificates WHERE id='$id'");
$row = mysqli_fetch_assoc($q);

if(!$row){
    die("Record not found.");
}

if(strtolower($row['status']) != 'approved'){
    die("Certificate is not approved yet.");
}

$date_issued = date('d F Y', strtotime($row['applied_date']));
$cert_id = "BPL-" . date('Y') . "-" . str_pad($row['id'], 6, '0', STR_PAD_LEFT);

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>BPL Certificate</title>
    <style>
        @page { margin: 40px; }
        body { font-family: "Helvetica", "Arial", sans-serif; color: #222; }
        .border-outer {
            border: 4px solid #0056b3;
            padding: 8px;
        }
        .border-inner {
            border: 1px solid #0056b3;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            color: #0056b3;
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
        table.data-table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
            font-size: 14px;
            text-align: left;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        table.data-table th {
            background-color: #f8f9fa;
            width: 40%;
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
        }
    </style>
</head>
<body>

<div class="border-outer">
    <div class="border-inner">
        <div class="header">
            <h1>DIGITAL MUNICIPAL CORPORATION</h1>
            <h3>Department of Social Welfare</h3>
        </div>

        <div class="cert-title">BELOW POVERTY LINE (BPL) CERTIFICATE</div>

        <div class="content">
            This is to certify that the family of 
            <span class="dynamic-field"> Shri / Smt. '.htmlspecialchars($row['full_name']).' </span>, 
            residing at <span class="dynamic-field"> '.htmlspecialchars($row['house_no']).', '.htmlspecialchars($row['village']).', Taluka '.htmlspecialchars($row['taluka']).', District '.htmlspecialchars($row['district']).' </span> 
            has been identified as living Below the Poverty Line (BPL) as per the municipal survey records and verification parameters.
            <br><br>
            The details of the applicant and their socioeconomic conditions are verified and recorded as follows:
        </div>

        <table class="data-table">
            <tr>
                <th>Total Family Members</th>
                <td>'.htmlspecialchars($row['total_members']).'</td>
            </tr>
            <tr>
                <th>Category</th>
                <td>'.htmlspecialchars($row['category']).'</td>
            </tr>
            <tr>
                <th>Annual Family Income</th>
                <td>₹ '.number_format($row['annual_income'], 2).'</td>
            </tr>
            <tr>
                <th>Main Source of Income</th>
                <td>'.htmlspecialchars($row['source_of_income']).'</td>
            </tr>
            <tr>
                <th>Ration Card Details</th>
                <td>No: '.htmlspecialchars($row['ration_card_no']).' ('.htmlspecialchars($row['ration_card_type']).')</td>
            </tr>
        </table>
        
        <div class="content" style="margin-top: 20px;">
            This certificate is issued to enable the beneficiary to avail benefits under various poverty alleviation schemas and government subsidies. It is valid until the next officially conducted demographic poverty survey.
        </div>

        <table class="footer-table">
            <tr>
                <td class="date-box">
                    <strong>Certificate No:</strong> '.$cert_id.'<br><br>
                    <strong>Date of Issue:</strong> '.$date_issued.'<br>
                    <strong>Place:</strong> Municipal Headquarters
                </td>
                <td class="sign-box">
                    <div style="color: #0056b3; font-family: cursive; font-size: 20px; font-weight: bold; transform: rotate(-5deg); margin-bottom: 10px;">
                        Municipal Admin
                    </div>
                    <div class="authority">Social Welfare Officer<br>Digital Municipal Corporation</div>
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
