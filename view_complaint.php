<?php
session_start();
include("db/connection.php");

$user_name = $_SESSION['user_name'] ?? 'User';

// Search
$search = "";
if(isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// Fetch complaints
$sql = "SELECT * FROM complaints";

if($search != "") {
    $sql .= " WHERE title LIKE '%$search%' 
              OR description LIKE '%$search%' 
              OR category LIKE '%$search%'";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Complaints</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        /* NAVBAR */
        .navbar {
            background: #2e6bdc;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .container {
            width: 95%;
            margin: 30px auto;
            margin-top: 80px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .search-box {
            text-align: center;
            margin-bottom: 20px;
        }

        .search-box input {
            padding: 10px;
            width: 250px;
        }

        .search-box button {
            padding: 10px 15px;
            background: #2e6bdc;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th {
            background: #2e6bdc;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #f1f1f1;
        }

        /* STATUS */
        .status {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            font-size: 12px;
        }

        .pending { background: orange; }
        .resolved { background: green; }

        .map-btn {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        #printBtn {
            margin-top: 20px;
            padding: 10px 15px;
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div>DIGITAL MUNICIPAL SYSTEM</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <span>👤 <?php echo htmlspecialchars($user_name); ?></span>
    </div>
</div>

<div class="container">

    <h2>📋 All Complaints</h2>

    <!-- SEARCH -->
    <div class="search-box">
        <form method="get">
            <input type="text" name="search" placeholder="Search complaints..." 
                   value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Description</th>
            <th>Status</th>
            <th>Location</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['complaint_id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>

            <!-- STATUS -->
            <td>
                <?php if($row['status'] == "Resolved") { ?>
                    <span class="status resolved">Resolved</span>
                <?php } else { ?>
                    <span class="status pending">Pending</span>
                <?php } ?>
            </td>

            <!-- MAP -->
            <td>
                <a class="map-btn" target="_blank"
                   href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>">
                   View Map
                </a>
            </td>

            <td><?php echo $row['complaint_date']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <button id="printBtn" onclick="window.print()">🖨 Print / Save PDF</button>

</div>

</body>
</html>