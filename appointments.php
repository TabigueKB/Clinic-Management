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
SELECT
appointments.id,
patients.fullname AS patient_name,
doctors.fullname AS doctor_name,
appointments.appointment_date,
appointments.appointment_time,
appointments.status

FROM appointments

INNER JOIN patients
ON appointments.patient_id = patients.id

INNER JOIN doctors
ON appointments.doctor_id = doctors.id

WHERE
patients.fullname LIKE ?
OR doctors.fullname LIKE ?
OR appointments.status LIKE ?

ORDER BY appointments.appointment_date ASC,
appointments.appointment_time ASC
";

$stmt = $conn->prepare($sql);

$keyword = "%" . $search . "%";

$stmt->bind_param(
    "sss",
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

<title>Appointments</title>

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

<a href="doctors.php" class="btn btn-light btn-sm">
Doctors
</a>

<a href="patients.php" class="btn btn-light btn-sm">
Patients
</a>

<a href="appointments.php" class="btn btn-success btn-sm">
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

<h2>Appointments</h2>

<div class="row mb-3">

<div class="col-md-8">

<form method="GET">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search patient, doctor or status..."
value="<?= htmlspecialchars($search); ?>">

<button class="btn btn-primary" type="submit">

Search

</button>

<a href="appointments.php" class="btn btn-secondary">

Reset

</a>

</div>

</form>

</div>

<div class="col-md-4 text-end">

<a href="add_appointment.php" class="btn btn-success">

+ Add Appointment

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

<th>Patient</th>

<th>Doctor</th>

<th>Date</th>

<th>Time</th>

<th>Status</th>

<th width="180">

Action

</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['patient_name']); ?></td>

<td><?= htmlspecialchars($row['doctor_name']); ?></td>

<td><?= $row['appointment_date']; ?></td>

<td><?= date("h:i A", strtotime($row['appointment_time'])); ?></td>

<td>

<?php

$status = $row['status'];

if($status == "Pending"){

echo "<span class='badge bg-warning text-dark'>Pending</span>";

}elseif($status == "Approved"){

echo "<span class='badge bg-primary'>Approved</span>";

}elseif($status == "Completed"){

echo "<span class='badge bg-success'>Completed</span>";

}else{

echo "<span class='badge bg-danger'>Cancelled</span>";

}

?>

</td>

<td>

<a
href="edit_appointment.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="delete_appointment.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete appointment?')">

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

No appointments found.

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