<?php
session_start();
require_once('db/connection.php');

// CHECK LOGIN
if (!isset($_SESSION['uid'])) {
    header("Location: auth.php");
    exit();
}

$success = "";
$error = "";

// SUBMIT COMPLAINT
if (isset($_POST['submit'])) {

    $user_id = $_SESSION['uid'];
    $complaint_text = trim($_POST['complaint_text']);

    // IMAGE UPLOAD
    $image_name = $_FILES['complaint_image']['name'];
    $tmp_name = $_FILES['complaint_image']['tmp_name'];

    $folder = "";

    if (!empty($image_name)) {
        $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png'];

        if (!in_array($ext, $allowed)) {
            $error = "Only JPG, JPEG, PNG allowed!";
        } else {
            $folder = "uploads/" . time() . "_" . $image_name;
            move_uploaded_file($tmp_name, $folder);
        }
    }

    if (empty($complaint_text)) {
        $error = "Please enter complaint!";
    }

    if ($error == "") {

        $stmt = $conn->prepare("INSERT INTO complaints (user_id, complaint_text, complaint_image, status) VALUES (?, ?, ?, 'Pending')");
        $stmt->bind_param("iss", $user_id, $complaint_text, $folder);

        if ($stmt->execute()) {
            $success = "Complaint submitted successfully!";
        } else {
            $error = "Error submitting complaint!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complaint Portal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#dbeafe,#ffffff);
    font-family: Segoe UI;
}

.container-box{
    margin-top:40px;
}

.card{
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.title{
    text-align:center;
    font-weight:bold;
    color:#0d6efd;
}

.img-thumb{
    width:50px;
    height:50px;
    object-fit:cover;
    border-radius:5px;
}
</style>
</head>

<body>

<div class="container container-box">

    <h3 class="title mb-4">Complaint Management</h3>

    <div class="row">

        <!-- LEFT: FORM -->
        <div class="col-md-4">
            <div class="card p-4">

                <h5 class="mb-3">Register Complaint</h5>

                <?php if($success){ ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php } ?>

                <?php if($error){ ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php } ?>

                <form method="POST" enctype="multipart/form-data">

                    <textarea name="complaint_text" class="form-control mb-3" rows="4" placeholder="Enter complaint..." required></textarea>

                    <input type="file" name="complaint_image" class="form-control mb-3" accept="image/*">

                    <button type="submit" name="submit" class="btn btn-primary w-100">
                        Submit
                    </button>

                </form>

            </div>
        </div>

        <!-- RIGHT: TABLE -->
        <div class="col-md-8">
            <div class="card p-4">

                <h5 class="mb-3">My Complaints</h5>

                <table class="table table-bordered table-hover">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Complaint</th>
                            <th>Image</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $user_id = $_SESSION['uid'];

                        $result = mysqli_query($conn,
                        "SELECT * FROM complaints WHERE user_id='$user_id' ORDER BY complaint_id DESC");

                        while ($row = mysqli_fetch_assoc($result)) {

                            $badge = "bg-warning text-dark";
                            if ($row['status'] == "Resolved") $badge = "bg-success";
                            if ($row['status'] == "Rejected") $badge = "bg-danger";

                            echo "<tr>
                                <td>{$row['complaint_id']}</td>
                                <td>{$row['complaint_text']}</td>
                                <td>";

                            if ($row['complaint_image'] != "") {
                                echo "<img src='{$row['complaint_image']}' class='img-thumb'>";
                            } else {
                                echo "No Image";
                            }

                            echo "</td>
                                <td><span class='badge $badge'>{$row['status']}</span></td>
                            </tr>";
                        }
                        ?>
                    </tbody>

                </table>

            </div>
        </div>

    </div>

</div>

</body>
</html>