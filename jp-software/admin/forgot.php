<?php
include '../db.php';

$message = "";

if(isset($_POST['reset'])){
  $email = $_POST['email'];
  $newpass = $_POST['newpass'];

  $conn->query("UPDATE admin SET password='$newpass' WHERE email='$email'");

  $message = "Password Updated Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<link rel="stylesheet" href="../style.css">
</head>

<body class="form-page">

<div class="form-box">

<h2 style="text-align:center;">Reset Password</h2>

<?php if(!empty($message)){ ?>
  <p style="color:#00ff9d; text-align:center;">
    <?php echo $message; ?>
  </p>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="newpass" placeholder="New Password" required>

<button type="submit" name="reset">Update Password</button>

</form>

</div>

</body>
</html>