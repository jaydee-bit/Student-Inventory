<?php
// Include the database connection
include 'config.php';

// Get the student ID from the hidden form field
// Cast to int to prevent SQL injection
$id = (int)$_POST['id'];

// Retrieve updated field values submitted from edit.php
$name   = $_POST['name'];
$course = $_POST['course'];
$email  = $_POST['email'];

// UPDATE
$conn->query("UPDATE students SET
                name='$name',
                course='$course',
                email='$email'
              WHERE id=$id");

// Redirect back to index.php with a green success message
header("Location: index.php?msg=Student updated successfully.&type=success");
exit();
?>
