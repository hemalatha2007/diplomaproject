<?php
$servername = "localhost";
$username = "root";  // Default for WAMP
$password = "";  // Default for WAMP (empty password)
$database = "login"; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
