<?php
include("db/connection.php");
$q=mysqli_query($conn,"SELECT * FROM notices");

while($row=mysqli_fetch_assoc($q)){
echo "<div class='card m-3 p-3'>";
echo "<h4>".$row['title']."</h4>";
echo "<p>".$row['description']."</p>";
echo "</div>";
}
?>