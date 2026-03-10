<?php
session_start();
require '../config/db.php';

$error = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password,$user['password'])){

$_SESSION['user'] = $user['fullname'];

setcookie("last_login",date("Y-m-d H:i:s"),time()+3600);

header("Location: ../dashboard.php");
exit();

}else{

$error = "Incorrect password!";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>
<link rel="stylesheet" href="../style.css">

</head>

<body>

<h2>Hospital Queue Login</h2>

<form method="POST">

<?php if($error != ""){ ?>
<div class="error-message">
<?php echo $error; ?>
</div>
<?php } ?>

Email<br>
<input type="email" name="email"
class="<?php if($error!=''){ echo 'input-error'; } ?>"><br><br>

Password<br>
<input type="password" name="password"
class="<?php if($error!=''){ echo 'input-error'; } ?>"><br><br>

<button type="submit">Login</button>

<p>Don't have an account?
<a href="register.php">Register here</a>
</p>

</form>

</body>
</html>