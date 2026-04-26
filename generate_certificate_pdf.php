<?php
session_start();
include("db/connection.php");
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Validation
if(!isset($_SESSION['user_id']) && !isset($_SESSION['uid']) && !isset($_SESSION['admin_email'])){
    die("Unauthorized Access");
}

$cert_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($cert_id <= 0){
    die("Invalid Certificate ID");
}

// Fetch certificate and user data
$query = mysqli_query($conn, "
    SELECT c.*, u.user_name, u.mobile, u.email 
    FROM certificates c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.cert_id = '$cert_id'
");

$row = mysqli_fetch_assoc($query);

if(!$row){
    die("Certificate record not found.");
}

if($row['status'] != 'Approved'){
    die("This certificate has not been approved yet. Current status: " . $row['status']);
}

// Date generation
$issue_date = date('d F Y'); // Issue date changes to today for generation
$applied_date = date('d F Y', strtotime($row['applied_date'] ?? 'now'));
$certificate_number = "CERT-" . date('Y') . "-" . str_pad($row['cert_id'], 5, '0', STR_PAD_LEFT);
$applicant_name = !empty($row['user_name']) ? strtoupper($row['user_name']) : 'APPLICANT';
$certificate_type = strtoupper($row['certificate_type']) . " CERTIFICATE";

// HTML Design for the PDF using a table-based layout to prevent bottom-clipping issues
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>'.$certificate_type.'</title>
    <style>
        @page { margin: 30px; }
        body { font-family: "Helvetica", "Arial", sans-serif; color: #1a1a1a; margin: 0; padding: 0; }
        
        .main-container {
            width: 100%;
            height: 98%;
            border: 5px solid #1f3b5c;
            padding: 2px;
            box-sizing: border-box;
        }

        .inner-container {
            width: 100%;
            height: 100%;
            border: 2px solid #1f3b5c;
            padding: 30px;
            box-sizing: border-box;
            background: #fff;
            position: relative;
        }

        .header-table { width: 100%; margin-bottom: 30px; border-bottom: 2px solid #e2e8f0; padding-bottom: 20px; }
        .header-table td { vertical-align: top; }
        .dept-title { font-size: 26px; font-weight: bold; color: #1f3b5c; margin: 0; letter-spacing: 1px; }
        .sub-dept { font-size: 14px; color: #475569; margin-top: 5px; }

        .cert-type-box { text-align: center; margin: 40px 0; }
        .cert-type { 
            display: inline-block;
            font-size: 26px; 
            font-weight: bold; 
            color: #ffffff; 
            background-color: #2e6bdc;
            padding: 10px 40px;
            border-radius: 5px;
            letter-spacing: 2px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .content { font-size: 17px; line-height: 2.2; text-align: justify; padding: 0 20px; }
        
        .hl { font-weight: bold; padding: 0 10px; border-bottom: 1px solid #1f3b5c; color: #1f3b5c; }

        .watermark {
            position: absolute;
            top: 30%;
            left: 10%;
            font-size: 120px;
            color: rgba(31, 59, 92, 0.05); /* very light */
            transform: rotate(-45deg);
            z-index: -1;
            white-space: nowrap;
            text-transform: uppercase;
        }

        .footer-table { width: 100%; margin-top: 80px; }
        .footer-table td { vertical-align: bottom; }
        
        .dt-lbl { font-size: 12px; color: #64748b; margin-bottom: 3px; }
        .dt-val { font-size: 14px; font-weight: bold; color: #1e293b; margin-bottom: 12px; }

        .signature-box { text-align: center; float: right; width: 250px; }
        .digital-sig {
            color: #2e6bdc;
            font-family: serif;
            font-size: 18px;
            font-weight: bold;
            font-style: italic;
            border: 2px solid #2e6bdc;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 10px;
            transform: rotate(-2deg);
        }
        .authority-name { font-weight: bold; font-size: 14px; color: #0f172a; margin-top: 10px; }
        .authority-title { font-size: 12px; color: #475569; }

    </style>
</head>
<body>

<table class="main-container">
    <tr>
        <td>
            <div class="inner-container">
                
                <div class="watermark">APPROVED</div>

                <table class="header-table">
                    <tr>
                        <td style="width: 80%;">
                            <h1 class="dept-title">DIGITAL MUNICIPAL PORTAL</h1>
                            <div class="sub-dept">Department of Civic Certificates and Records</div>
                        </td>
                        <td style="width: 20%; text-align: right;">
                            <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA1MTIgNTEyIj48cGF0aCBmaWxsPSIjMWYzYTVjIiBkPSJNMjU2IDBDMTE0LjYgMCAwIDExNC42IDAgMjU2czExNC42IDI1NiAyNTYgMjU2IDI1Ni0xMTQuNiAyNTYtMjU2UzM5Ny40IDAgMjU2IDB6bTAgNDE2Yy04OC40IDAtMTYwLTcxLjYtMTYwLTE2MFMxNjcuNiA5NiAyNTYgOTZzMTYwIDcxLjYgMTYwIDE2MC03MS42IDE2MC0xNjAgMTYweiIvPjxwYXRoIGZpbGw9IiMxZjNiNWMiIGQ9Ik0yNTYgMTI4Yy03MC43IDAtMTI4IDU3LjMtMTI4IDEyOHM1Ny4zIDEyOCAxMjggMTI4IDEyOC01Ny4zIDEyOC0xMjgtNTcuMy0xMjgtMTI4LTEyOHptMCAyMjRWMjU2SDEyOGMyNS01NC42IDgwLjYtOTMgMTQ0LTkzdjlzVjI1NmgyNGwyLDEwTDM4NCAyNTZDMzg0IDMyNi43IDMyNi43IDM4NCAyNTYgMzg0eiIvPjwvc3ZnPg==" width="70" height="70" style="opacity: 0.8;" />
                        </td>
                    </tr>
                </table>

                <div class="cert-type-box">
                    <div class="cert-type">'.$certificate_type.'</div>
                </div>

                <div class="content">
                    This is to officially certify and declare that <strong><span class="hl">'.$applicant_name.'</span></strong>, bearing registered mobile number <strong>'.$row['mobile'].'</strong>, has successfully submitted all required documentary proofs via the Municipal Web Portal on <strong>'.$applied_date.'</strong>. 
                    <br><br>
                    Following rigorous verification and compliance checks by the administrative review board, the requested certificate for <strong>'.$row['certificate_type'].'</strong> has been fully validated and approved.
                    <br><br>
                    This electronic document serves as an authentic municipal record and is legally binding. It requires no physical signature as it is computationally generated from the central secure registry.
                </div>

                <table class="footer-table">
                    <tr>
                        <td style="width: 50%;">
                            <div class="dt-lbl">Registration Reference Number</div>
                            <div class="dt-val">'.$certificate_number.'</div>
                            
                            <div class="dt-lbl">Date of Authorization</div>
                            <div class="dt-val">'.$issue_date.'</div>
                            
                            <div class="dt-lbl">Location</div>
                            <div class="dt-val">Municipal Headquarters</div>
                        </td>
                        <td style="width: 50%;">
                            <div class="signature-box">
                                <div class="digital-sig">
                                    Digital Signature<br>
                                    <span style="font-size: 12px; font-weight: normal;">Hash: '.md5($certificate_number . $applicant_name).'</span>
                                </div>
                                <div class="authority-name">Authorized Administrator</div>
                                <div class="authority-title">Digital Municipal Corporation</div>
                            </div>
                        </td>
                    </tr>
                </table>

            </div>
        </td>
    </tr>
</table>

</body>
</html>
';

// Create PDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->setPaper('A4', 'portrait');
$dompdf->loadHtml($html);
$dompdf->render();

// Output
$dompdf->stream($certificate_number . ".pdf", ["Attachment" => false]);
?>
