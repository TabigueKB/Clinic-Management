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

// Count Doctors
$result = $conn->query("SELECT COUNT(*) AS total FROM doctors");
$totalDoctors = $result->fetch_assoc()['total'];

// Count Patients
$result = $conn->query("SELECT COUNT(*) AS total FROM patients");
$totalPatients = $result->fetch_assoc()['total'];

// Count Appointments
$result = $conn->query("SELECT COUNT(*) AS total FROM appointments");
$totalAppointments = $result->fetch_assoc()['total'];

// Count Medical Records
$result = $conn->query("SELECT COUNT(*) AS total FROM medical_records");
$totalRecords = $result->fetch_assoc()['total'];

// Count Users
$result = $conn->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = $result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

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

<h2>

Welcome,

<?= htmlspecialchars($_SESSION['fullname']); ?>

</h2>

<p class="text-muted">

Clinic Administrator Dashboard

</p>

<hr>

<div class="row">

<div class="col-md-4">

<div class="card shadow-sm">

<div class="card-body text-center">

<h5>Total Doctors</h5>

<h2><?= $totalDoctors ?></h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow-sm">

<div class="card-body text-center">

<h5>Total Patients</h5>

<h2><?= $totalPatients ?></h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow-sm">

<div class="card-body text-center">

<h5>Total Appointments</h5>

<h2><?= $totalAppointments ?></h2>

</div>

</div>

</div>

<div class="col-md-6 mt-3">

<div class="card shadow-sm">

<div class="card-body text-center">

<h5>Total Medical Records</h5>

<h2><?= $totalRecords ?></h2>

</div>

</div>

</div>

<div class="col-md-6 mt-3">

<div class="card shadow-sm">

<div class="card-body text-center">

<h5>Total Users</h5>

<h2><?= $totalUsers ?></h2>

</div>

</div>

</div>

</div>

<hr>

<h4>Quick Actions</h4>

<div class="mt-3">

<a href="add_doctor.php" class="btn btn-success">

+ Add Doctor

</a>

<a href="add_patient.php" class="btn btn-primary">

+ Add Patient

</a>

<a href="add_appointment.php" class="btn btn-warning">

+ Appointment

</a>

<a href="users.php" class="btn btn-secondary">

Manage Users

</a>

</div>

</div>

</body>

</html>