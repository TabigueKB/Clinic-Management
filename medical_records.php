<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: patient_dashboard.php");
    exit();
}

$sql = "
SELECT
medical_records.id,
patients.fullname AS patient_name,
doctors.fullname AS doctor_name,
medical_records.diagnosis,
medical_records.prescription,
medical_records.remarks,
medical_records.created_at

FROM medical_records

INNER JOIN appointments
ON medical_records.appointment_id = appointments.id

INNER JOIN patients
ON appointments.patient_id = patients.id

INNER JOIN doctors
ON appointments.doctor_id = doctors.id

ORDER BY medical_records.created_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Medical Records</title>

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

<a href="appointments.php" class="btn btn-light btn-sm">

Appointments

</a>

<a href="medical_records.php" class="btn btn-success btn-sm">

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

<h2>Medical Records</h2>

<a href="add_record.php" class="btn btn-primary mb-3">

+ Add Medical Record

</a>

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

<th>Diagnosis</th>

<th>Prescription</th>

<th>Remarks</th>

<th>Date</th>

<th width="180">

Action

</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['patient_name']); ?></td>

<td><?= htmlspecialchars($row['doctor_name']); ?></td>

<td><?= htmlspecialchars($row['diagnosis']); ?></td>

<td><?= htmlspecialchars($row['prescription']); ?></td>

<td><?= htmlspecialchars($row['remarks']); ?></td>

<td><?= $row['created_at']; ?></td>

<td>

<a
href="edit_record.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="delete_record.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this record?')">

Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="8" class="text-center">

No medical records found.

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