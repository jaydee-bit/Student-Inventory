<?php
// ==================== DELETE.PHP (DELETE Operation - Step 7) ====================

// Include the database connection
include 'config.php';

// Get the student ID from the URL (e.g., delete.php?id=3)
// Cast to int to prevent SQL injection from malicious URL values
$id = (int)$_GET['id'];

// DELETE query: removes the student record with the matching ID
$conn->query("DELETE FROM students WHERE id=$id");

// Redirect back to index.php with a red danger message
header("Location: index.php?msg=Student deleted successfully.&type=delete");
exit(); // Stop script execution after redirect
?>
