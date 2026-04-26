<?php
session_start();
include("../db/connection.php");

if(isset($_POST['add'])){
$title=$_POST['title'];
$desc=$_POST['desc'];

mysqli_query($conn,"INSERT INTO notices(title,description) VALUES('$title','$desc')");
}

$q=mysqli_query($conn,"SELECT * FROM notices");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
<h3>Add Notice</h3>

<form method="post">
<input name="title" class="form-control" placeholder="Title"><br>
<textarea name="desc" class="form-control" placeholder="Description"></textarea><br>
<button name="add" class="btn btn-primary">Add Notice</button>
</form>

<hr>

<h3>All Notices</h3>

<?php while($row=mysqli_fetch_assoc($q)){ ?>
<div class="card p-3 m-2">
<h4><?php echo $row['title']; ?></h4>
<p><?php echo $row['description']; ?></p>
</div>
<?php } ?>