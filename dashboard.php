<?php
session_start();
require 'config/db.php';

if(!isset($_SESSION['user'])){
header("Location: auth/login.php");
exit();
}

$sql = "SELECT * FROM queues ORDER BY queue_number ASC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$queues = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Hospital Queue Dashboard</h2>

<p>Welcome, <?php echo $_SESSION['user']; ?></p>

<?php
if(isset($_COOKIE['last_login'])){
echo "Last Login: ".$_COOKIE['last_login'];
}
?>

<br><br>

<a href="queue/create.php" class="add-btn">Add Patient</a>

<a href="auth/logout.php" class="logout-btn">Logout</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>Queue #</th>
<th>Patient</th>
<th>Service</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php foreach($queues as $row){ ?>

<tr>

<td><?php echo $row['queue_number']; ?></td>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['service_type']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['created_at']; ?></td>

<td>

<a href="queue/edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>

<a href="queue/delete.php?id=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this queue?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<link rel="stylesheet" href="style.css">