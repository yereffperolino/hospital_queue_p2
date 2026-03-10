<?php
require '../config/db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];

if(empty($fullname) || empty($email) || empty($password)){
echo "All fields are required!";
}else{

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users(fullname,email,password) VALUES(?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$fullname,$email,$hash]);

echo "Registration Successful!";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<h2>Create Account</h2>

<form method="POST">

Full Name<br>
<input type="text" name="fullname"><br><br>

Email<br>
<input type="email" name="email"><br><br>

Password<br>
<input type="password" name="password"><br><br>

<button type="submit">Register</button>

<p>Already have an account? 
<a href="login.php">Login here</a>
</p>

</form>

</body>
</html>