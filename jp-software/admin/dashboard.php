<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
  header("Location: login.php");
}

$total = $conn->query("SELECT * FROM enrollments")->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../style.css">
<title>Dashboard</title>
</head>

<body class="dashboard-page">

<h1 style="text-align:center;">Admin Dashboard</h1>

<!-- STATS -->
<div class="stats">
  <div class="stat-box">
    <h3>Total Students</h3>
    <h2><?php echo $total; ?></h2>
  </div>
</div>

<!-- SEARCH -->
<div class="search-box">
  <form method="GET">
    <input type="text" name="search" placeholder="Search student">
    <button>Search</button>
  </form>
</div>

<!-- TABLE -->
<div class="dashboard-card table-box">

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Internship</th>
<th>Resume</th>
<th>Action</th>
</tr>

<?php
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM enrollments WHERE name LIKE '%$search%'";
$res = $conn->query($query);

while($row = $res->fetch_assoc()){
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['internship']; ?></td>

<td>
<a class="btn-download" href="../uploads/<?php echo $row['resume']; ?>" download>
Download
</a>
</td>

<td>
<a class="btn-delete" href="delete.php?id=<?php echo $row['id']; ?>">
Delete
</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>