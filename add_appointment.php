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

// Get Patients
$patients = $conn->query("
SELECT id, fullname
FROM patients
ORDER BY fullname ASC
");

// Get Doctors
$doctors = $conn->query("
SELECT id, fullname
FROM doctors
ORDER BY fullname ASC
");

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    if (
        empty($patient_id) ||
        empty($doctor_id) ||
        empty($appointment_date) ||
        empty($appointment_time) ||
        empty($status)
    ) {

        $message = "Please complete all fields.";
        $messageType = "danger";

    } else {

        $stmt = $conn->prepare("
            INSERT INTO appointments
            (patient_id, doctor_id, appointment_date, appointment_time, status)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "iisss",
            $patient_id,
            $doctor_id,
            $appointment_date,
            $appointment_time,
            $status
        );

        if ($stmt->execute()) {

            $_SESSION['success'] = "Appointment created successfully.";

            header("Location: appointments.php");
            exit();

        } else {

            $message = "Failed to create appointment.";
            $messageType = "danger";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Add Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="admin_dashboard.php">

🏥 Clinic Admin

</a>

<div>

<a href="admin_dashboard.php" class="btn btn-light btn-sm">Dashboard</a>

<a href="appointments.php" class="btn btn-success btn-sm">Appointments</a>

<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Add Appointment</h4>

</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert alert-<?= $messageType ?>">

<?= $message ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Patient</label>

<select name="patient_id" class="form-select" required>

<option value="">Select Patient</option>

<?php while($row = $patients->fetch_assoc()){ ?>

<option value="<?= $row['id']; ?>">

<?= htmlspecialchars($row['fullname']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Doctor</label>

<select name="doctor_id" class="form-select" required>

<option value="">Select Doctor</option>

<?php while($row = $doctors->fetch_assoc()){ ?>

<option value="<?= $row['id']; ?>">

<?= htmlspecialchars($row['fullname']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Appointment Date</label>

<input
type="date"
name="appointment_date"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Appointment Time</label>

<input
type="time"
name="appointment_time"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-select">

<option value="Pending">Pending</option>

<option value="Approved">Approved</option>

<option value="Completed">Completed</option>

<option value="Cancelled">Cancelled</option>

</select>

</div>

<button class="btn btn-primary">

Save Appointment

</button>

<a href="appointments.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>