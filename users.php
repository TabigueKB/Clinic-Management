<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: login.php");
    exit();
}

$result = $conn->query("
SELECT *
FROM users
ORDER BY id ASC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand">

🏥 Clinic Admin

</a>

<div>

<a href="admin_dashboard.php" class="btn btn-light btn-sm">

Dashboard

</a>

<a href="doctors.php" class="btn btn-light btn-sm">

Doctors

</a>

<a href="patients.php" class="btn btn-light btn-sm">

Patients

</a>

<a href="appointments.php" class="btn btn-light btn-sm">

Appointments

</a>

<a href="medical_records.php" class="btn btn-light btn-sm">

Medical Records

</a>

<a href="users.php" class="btn btn-success btn-sm">

Users

</a>

<a href="logout.php" class="btn btn-danger btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2>User Accounts</h2>

<table class="table table-bordered table-hover bg-white">

<thead class="table-primary">

<tr>

<th>ID</th>

<th>Full Name</th>

<th>Username</th>

<th>Role</th>

<th>Date Registered</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['fullname']); ?></td>

<td><?= htmlspecialchars($row['username']); ?></td>

<td>

<?php

if($row['role']=="Admin"){

echo "<span class='badge bg-danger'>Admin</span>";

}elseif($row['role']=="Doctor"){

echo "<span class='badge bg-success'>Doctor</span>";

}else{

echo "<span class='badge bg-info'>Patient</span>";

}

?>

</td>

<td><?= $row['created_at']; ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5" class="text-center">

No users found.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</body>

</html>