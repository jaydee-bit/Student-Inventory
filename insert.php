<?php
// ==================== INSERT.PHP (CREATE Operation - Step 4) ====================

// Include the database connection
include 'config.php';

// Retrieve the values submitted via POST from add.php
$name   = $_POST['name'];
$course = $_POST['course'];
$email  = $_POST['email'];

// INSERT query: adds a new row into the students table
$conn->query("INSERT INTO students (name, course, email)
              VALUES ('$name', '$course', '$email')");

// Redirect back to index.php with a green success message
header("Location: index.php?msg=Student added successfully.&type=success");
exit(); // Stop script execution after redirect
?>
