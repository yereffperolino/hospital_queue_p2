<?php
require '../config/db.php';

$id=$_GET['id'];

$sql="DELETE FROM queues WHERE id=?";
$stmt=$conn->prepare($sql);
$stmt->execute([$id]);

header("Location: ../dashboard.php");
?>

<link rel="stylesheet" href="style.css">