<?php
session_start();
include '../db.php';

$error = "";

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $pass = $_POST['password'];

  $res = $conn->query("SELECT * FROM admin WHERE email='$email' AND password='$pass'");

  if($res->num_rows > 0){
    $_SESSION['admin'] = $email;
    header("Location: dashboard.php");
  } else {
    $error = "Invalid Login!";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../style.css">
</head>

<body class="form-page">

<div class="form-box">

<h2 style="text-align:center;">Admin Login</h2>

<?php if(!empty($error)){ ?>
<p style="color:red; text-align:center;"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<label style="font-size:14px;">
<input type="checkbox"> Remember me
</label>

<br><br>

<a href="forgot.php" style="font-size:14px; color:white;">
Forgot Password?
</a>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>