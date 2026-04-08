```php
<?php
session_start();
include("db/connection.php");

$uid=$_SESSION['uid'];

/* Mark as Read */
mysqli_query($conn,"UPDATE notifications SET status='Read'
WHERE user_id='$uid'");

$q=mysqli_query($conn,"SELECT * FROM notifications
WHERE user_id='$uid' ORDER BY id DESC");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h3>🔔 Notifications</h3>

<table class="table table-bordered">
<tr>
<th>Message</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>

<?php } ?>

</table>

</div>
```
