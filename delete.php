<?php
include 'db.php';

$id = $_GET['id'];
$conn->query("DELETE FROM crud WHERE id=$id");

header("Location: index.php");
exit;
?>