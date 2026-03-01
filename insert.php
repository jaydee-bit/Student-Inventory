<?php

include 'config.php';

$name   = $_POST['name'];
$course = $_POST['course'];
$email  = $_POST['email'];

$conn->query("INSERT INTO students (name, course, email)
              VALUES ('$name', '$course', '$email')");

header("Location: index.php?msg=Student added successfully.&type=success");
exit();
?>
