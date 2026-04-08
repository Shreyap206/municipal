```php
<?php
session_start();
include("db/connection.php");

require 'vendor/autoload.php';

use Dompdf\Dompdf;

$id=$_GET['id'];

$q=mysqli_query($conn,"
SELECT c.*,u.name 
FROM certificates c
JOIN users u ON c.user_id=u.id
WHERE cert_id='$id'
");

$row=mysqli_fetch_assoc($q);

/* Security Check */
if($row['status']!="Approved"){
echo "Certificate Not Approved Yet";
exit();
}

$html='
<style>
body{font-family:Arial;text-align:center;}
.box{
border:5px solid black;
padding:40px;
margin-top:50px;
}
h1{margin-bottom:30px;}
p{font-size:18px;}
</style>

<div class="box">

<h1>Municipal Corporation Certificate</h1>

<p>This is to certify that</p>

<h2>'.$row['name'].'</h2>

<p>has successfully applied for</p>

<h2>'.$row['certificate_type'].' Certificate</h2>

<p>Status: Approved</p>

<p>Date: '.$row['applied_date'].'</p>

<br><br>

<p>_____________________</p>
<p>Authorized Signature</p>

</div>
';

$dompdf=new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4","portrait");
$dompdf->render();
$dompdf->stream("certificate.pdf");

?>
```
