<?php
// ===================================================
// This file connects PHP to MySQL.
// Every other page includes this file to talk to DB.
// ===================================================

$host   = "localhost";   // server address
$user   = "root";        // your mysql username
$pass   = "";             // your mysql password
$dbname = "patient_db";  // database name we created in database.sql

// mysqli_connect() opens the connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// If connection fails, stop the script and show error
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
