```php
<?php
include("../db/connection.php");

$id=$_GET['id'];

mysqli_query($conn,"UPDATE certificates
SET status='Rejected'
WHERE cert_id='$id'");

header("Location:admin_dashboard.php");
?>
```
