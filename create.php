<?php
require '../config/db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name = $_POST['patient_name'];
$service = $_POST['service_type'];
$number = $_POST['queue_number'];

if(empty($name)||empty($service)||empty($number)){
echo "All fields required!";
}else{

$sql="INSERT INTO queues(patient_name,service_type,queue_number)
VALUES(?,?,?)";

$stmt=$conn->prepare($sql);
$stmt->execute([$name,$service,$number]);

header("Location: ../dashboard.php");
}

}
?>

<h2>Add Patient Queue</h2>

<link rel="stylesheet" href="../style.css">

<form method="POST">

Patient Name<br>
<input type="text" name="patient_name"><br><br>

Service Type<br>
<input type="text" name="service_type"><br><br>

Queue Number<br>
<input type="number" name="queue_number"><br><br>

<button type="submit">Save</button>

</form>
