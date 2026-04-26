<?php
require '../vendor/autoload.php';
use Dompdf\Dompdf;

include("../db/connection.php");

// Get current date & time
$date = date("d-m-Y");
$time = date("h:i A");

// Fetch users
$result = mysqli_query($conn, "SELECT * FROM users");

// HTML START
$html = "
<style>
    body { font-family: Arial; }

    h2 {
        text-align: center;
        margin-bottom: 5px;
    }

    .info {
        text-align: center;
        font-size: 12px;
        margin-bottom: 15px;
    }

    /* WATERMARK */
    .watermark {
        position: fixed;
        top: 40%;
        left: 20%;
        font-size: 60px;
        color: rgba(0,0,0,0.08);
        transform: rotate(-30deg);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #666;
        color: white;
        padding: 10px;
    }

    td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }
</style>

<div class='watermark'>Municipal System</div>

<h2>Registered Users Report</h2>

<div class='info'>
    Date: $date | Time: $time
</div>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Application ID</th>
</tr>
";

// Add data
while($row = mysqli_fetch_assoc($result)) {
    $html .= "
    <tr>
        <td>{$row['user_id']}</td>
        <td>{$row['user_name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['mobile']}</td>
        <td>{$row['application_id']}</td>
    </tr>
    ";
}

$html .= "</table>";

// PDF GENERATE
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// DOWNLOAD
$dompdf->stream("users_report.pdf", ["Attachment" => true]);
?>