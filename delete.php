<?php
include 'db.php';
$id = $_GET['id'];

$sql = "DELETE FROM rooms WHERE id=$id";
$conn->query($sql);

header("Location: dashboard.php");
?>
