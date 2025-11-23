<?php
// Database Configuration
$db_host = '127.0.0.1';  // use 127.0.0.1 instead of 'localhost' on Windows
$db_username = 'root';
$db_password = '';
$db_name = 'pdamldatabase';
$db_port = 3307; // change this if your MySQL runs on a different port

// Establish connection with MySQL server
$conn = new mysqli($db_host, $db_username, $db_password, $db_name, $db_port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8");

?>

