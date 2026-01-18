<?php
$servername = "localhost";   // Usually localhost
$username = "root";          // Your database username
$password = "";              // Your database password
$database = "alumnisystem_db"; // Replace with your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>