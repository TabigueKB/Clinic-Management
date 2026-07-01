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

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "
SELECT *
FROM doctors
WHERE
fullname LIKE ?
OR specialization LIKE ?
OR phone LIKE ?
OR email LIKE ?
OR room_number LIKE ?
ORDER BY fullname ASC
";

$stmt = $conn->prepare($sql);

$keyword = "%" . $search . "%";

$stmt->bind_param(
    "sssss",
    $keyword,
    $keyword,
    $keyword,
    $keyword,
    $keyword
);

$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Doctors</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="admin_dashboard.php">

🏥 Clinic Admin

</a>

<div>

<a href="admin_dashboard.php" class="btn btn-light btn-sm">
Dashboard
</a>

<a href="doctors.php" class="btn btn-success btn-sm">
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

<a href="users.php" class="btn btn-light btn-sm">
Users
</a>

<a href="logout.php" class="btn btn-danger btn-sm">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2>Doctors</h2>

<div class="row mb-3">

<div class="col-md-8">

<form method="GET">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search doctor..."
value="<?= htmlspecialchars($search); ?>">

<button class="btn btn-primary" type="submit">

Search

</button>

<a href="doctors.php" class="btn btn-secondary">

Reset

</a>

</div>

</form>

</div>

<div class="col-md-4 text-end">

<a href="add_doctor.php" class="btn btn-success">

+ Add Doctor

</a>

</div>

</div>

<?php
if(isset($_SESSION['success'])){
?>

<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>

<?php
unset($_SESSION['success']);
}
?>

<table class="table table-bordered table-hover bg-white">

<thead class="table-primary">

<tr>

<th>ID</th>

<th>Full Name</th>

<th>Specialization</th>

<th>Phone</th>

<th>Email</th>

<th>Room</th>

<th width="180">Action</th>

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

<td><?= htmlspecialchars($row['specialization']); ?></td>

<td><?= htmlspecialchars($row['phone']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= htmlspecialchars($row['room_number']); ?></td>

<td>

<a
href="edit_doctor.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="delete_doctor.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this doctor?');">

Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="7" class="text-center">

No doctors found.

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