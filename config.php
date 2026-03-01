<?php
// ==================== DATABASE CONNECTION ====================
// Create a new MySQLi connection using server, username, password, and database name
$conn = new mysqli("localhost", "root", "", "crud_db");

// Check if the connection failed and stop execution if so
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
