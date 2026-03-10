<?php
require '../config/db.php';

$id=$_GET['id'];

$sql="SELECT * FROM queues WHERE id=?";
$stmt=$conn->prepare($sql);
$stmt->execute([$id]);
$row=$stmt->fetch(PDO::FETCH_ASSOC);

if($_SERVER["REQUEST_METHOD"]=="POST"){

$status=$_POST['status'];

$sql="UPDATE queues SET status=? WHERE id=?";
$stmt=$conn->prepare($sql);
$stmt->execute([$status,$id]);

header("Location: ../dashboard.php");

}
?>

<h2>Update Queue Status</h2>

<link rel="stylesheet" href="../style.css">

<form method="POST">

Status<br>

<select name="status">

<option>Waiting</option>
<option>In Consultation</option>
<option>Completed</option>

</select>

<br><br>

<button type="submit">Update</button>

</form>