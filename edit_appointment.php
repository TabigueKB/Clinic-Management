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

if (!isset($_GET['id'])) {
    header("Location: appointments.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM appointments WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Appointment not found.";
    header("Location: appointments.php");
    exit();
}

$appointment = $result->fetch_assoc();

$patients = $conn->query("SELECT id, fullname FROM patients ORDER BY fullname ASC");
$doctors = $conn->query("SELECT id, fullname FROM doctors ORDER BY fullname ASC");

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    $update = $conn->prepare("
        UPDATE appointments
        SET
            patient_id=?,
            doctor_id=?,
            appointment_date=?,
            appointment_time=?,
            status=?
        WHERE id=?
    ");

    $update->bind_param(
        "iisssi",
        $patient_id,
        $doctor_id,
        $appointment_date,
        $appointment_time,
        $status,
        $id
    );

    if ($update->execute()) {

        $_SESSION['success'] = "Appointment updated successfully.";

        header("Location: appointments.php");
        exit();

    } else {

        $message = "Unable to update appointment.";
        $messageType = "danger";

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Edit Appointment</title>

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

<a href="appointments.php" class="btn btn-success btn-sm">

Appointments

</a>

<a href="logout.php" class="btn btn-danger btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-warning">

<h4>Edit Appointment</h4>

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

<?php while($row=$patients->fetch_assoc()){ ?>

<option
value="<?= $row['id']; ?>"
<?= ($appointment['patient_id']==$row['id']) ? "selected" : ""; ?>>

<?= htmlspecialchars($row['fullname']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Doctor</label>

<select name="doctor_id" class="form-select" required>

<?php while($row=$doctors->fetch_assoc()){ ?>

<option
value="<?= $row['id']; ?>"
<?= ($appointment['doctor_id']==$row['id']) ? "selected" : ""; ?>>

<?= htmlspecialchars($row['fullname']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Date</label>

<input
type="date"
name="appointment_date"
class="form-control"
value="<?= $appointment['appointment_date']; ?>"
required>

</div>

<div class="mb-3">

<label>Time</label>

<input
type="time"
name="appointment_time"
class="form-control"
value="<?= $appointment['appointment_time']; ?>"
required>

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-select">

<option value="Pending" <?= ($appointment['status']=="Pending") ? "selected" : ""; ?>>Pending</option>

<option value="Approved" <?= ($appointment['status']=="Approved") ? "selected" : ""; ?>>Approved</option>

<option value="Completed" <?= ($appointment['status']=="Completed") ? "selected" : ""; ?>>Completed</option>

<option value="Cancelled" <?= ($appointment['status']=="Cancelled") ? "selected" : ""; ?>>Cancelled</option>

</select>

</div>

<button class="btn btn-warning">

Update Appointment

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