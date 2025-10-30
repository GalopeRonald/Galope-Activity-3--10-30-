<?php
// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$database = "activity3_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
