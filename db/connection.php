<?php
// Disable default exception throwing on connection
mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect("127.0.0.1", "root", "", "municipal", 3307);

if (!$conn) {
    die("<h3>Database Connection Error</h3><p>We could not connect to the database. Please ensure the MySQL module is currently running in your XAMPP Control Panel.</p><p>Technical Error: " . mysqli_connect_error() . "</p>");
}

mysqli_set_charset($conn, "utf8");
?>