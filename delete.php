<?php
include 'db.php';

$id = $_POST['id'];

$conn->query("DELETE FROM students WHERE id=$id");
?>