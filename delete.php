<?php

include 'config.php';

$id = (int)$_GET['id'];

$conn->query("DELETE FROM students WHERE id=$id");

header("Location: index.php?msg=Student deleted successfully.&type=delete");
exit(); 
?>
