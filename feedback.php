<?php
session_start();
include("db/connection.php");

$user_id = $_SESSION['user_id'] ?? 1;
$user_name = $_SESSION['user_name'] ?? 'User';

$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $message = $_POST['message'];
    $rating = $_POST['rating'];

    $sql = "INSERT INTO feedback (user_id, name, message, rating)
            VALUES ('$user_id','$name','$message','$rating')";

    if(mysqli_query($conn, $sql)) {
        $success = "✅ Feedback submitted successfully!";
    } else {
        $success = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback</title>

    <style>
        body { font-family: Arial; background:#f4f6f9; margin:0; }

        .navbar {
            background:#2e6bdc;
            color:white;
            padding:15px;
            display:flex;
            justify-content:space-between;
        }

        .navbar a {
            color:white;
            margin-left:15px;
            text-decoration:none;
        }

        .container {
            width:500px;
            margin:40px auto;
            background:white;
            padding:25px;
            border-radius:8px;
        }

        input, textarea, select {
            width:100%;
            padding:10px;
            margin-top:10px;
        }

        button {
            width:100%;
            padding:12px;
            background:#2e6bdc;
            color:white;
            border:none;
            margin-top:15px;
        }

        .success {
            text-align:center;
            color:green;
            margin-bottom:10px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div>DIGITAL MUNICIPAL SYSTEM</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
    </div>
</div>

<div class="container">

<h2>💬 Feedback</h2>

<?php if($success) echo "<div class='success'>$success</div>"; ?>

<form method="POST">

<input type="text" name="name" 
       value="<?php echo htmlspecialchars($user_name); ?>" required>

<textarea name="message" rows="5" placeholder="Write your feedback..." required></textarea>

<label>Rating</label>
<select name="rating" required>
    <option value="">Select Rating</option>
    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
    <option value="4">⭐⭐⭐⭐ Good</option>
    <option value="3">⭐⭐⭐ Average</option>
    <option value="2">⭐⭐ Poor</option>
    <option value="1">⭐ Very Poor</option>
</select>

<button type="submit">Submit Feedback</button>

</form>

</div>

</body>
</html>