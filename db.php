<?php
// Database configuration
$servername = "localhost";   // WAMP default server
$username   = "root";        // Default MySQL username in WAMP
$password   = "Nonja@23";    // Use your actual MySQL password (leave "" if none)
$database   = "natesa_compilecrew_db"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
