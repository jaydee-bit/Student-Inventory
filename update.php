<?php

include 'config.php';

$id = (int)$_POST['id'];


$name   = $_POST['name'];
$course = $_POST['course'];
$email  = $_POST['email'];

$conn->query("UPDATE students SET
                name='$name',
                course='$course',
                email='$email'
              WHERE id=$id");

header("Location: index.php?msg=Student updated successfully.&type=success");
exit();
?>
