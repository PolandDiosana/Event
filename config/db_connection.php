<?php
// ============================================
// DATABASE CONNECTION FILE
// ============================================
// This file connects to the MySQL database
// Include this file in all PHP pages that need database access

// Database configuration
$host = "localhost";
$username = "root";        // Default XAMPP username
$password = "";            // Default XAMPP password (empty)
$database = "events_registration_db";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

// Function to close connection (optional, PHP closes automatically)
function closeConnection($conn) {
    mysqli_close($conn);
}
?>

