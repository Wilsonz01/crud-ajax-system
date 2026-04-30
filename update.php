<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$course = $_POST['course'];

$conn->query("UPDATE students SET name='$name', course='$course' WHERE id=$id");
?>