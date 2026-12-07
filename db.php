<?php
// Database connection settings (default XAMPP MySQL settings)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Lab_5b";

// Connect to MySQL database
$conn = new mysqli($servername, $username, $password, $dbname);

// Stop and show error if connection fails
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
