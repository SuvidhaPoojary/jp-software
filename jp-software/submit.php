<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$internship = $_POST['internship'];

$file = $_FILES['resume']['name'];
$temp = $_FILES['resume']['tmp_name'];

move_uploaded_file($temp, "uploads/".$file);

$conn->query("INSERT INTO enrollments(name,email,phone,internship,resume)
VALUES('$name','$email','$phone','$internship','$file')");

echo "<h2>Enrollment Successful</h2>";
?>