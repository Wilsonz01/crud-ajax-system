<?php
include 'db.php';

$name = $_POST['name'];
$course = $_POST['course'];

$sql = "INSERT INTO students (name, course) VALUES ('$name', '$course')";
$conn->query($sql);
?>