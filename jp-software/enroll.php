<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body class="form-page">

<div class="form-box">
<h2 style="text-align:center;">Enroll Now</h2>

<form action="submit.php" method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone" required>

<select name="internship" required>
<option>Select Internship</option>
<option>Web Development</option>
<option>Software Development</option>
<option>Mobile App Development</option>
</select>

<input type="file" name="resume" required>

<button type="submit">Submit</button>

</form>
</div>

</body>
</html>