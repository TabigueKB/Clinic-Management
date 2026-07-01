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

$appointments = $conn->query("
SELECT
appointments.id,
patients.fullname AS patient_name,
doctors.fullname AS doctor_name,
appointments.appointment_date

FROM appointments

INNER JOIN patients
ON appointments.patient_id = patients.id

INNER JOIN doctors
ON appointments.doctor_id = doctors.id

ORDER BY appointments.appointment_date DESC
");

$message = "";
$messageType = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $appointment_id = $_POST['appointment_id'];
    $diagnosis = trim($_POST['diagnosis']);
    $prescription = trim($_POST['prescription']);
    $remarks = trim($_POST['remarks']);

    if(
        empty($appointment_id) ||
        empty($diagnosis) ||
        empty($prescription)
    ){

        $message="Please complete all required fields.";
        $messageType="danger";

    }else{

        $stmt = $conn->prepare("
        INSERT INTO medical_records
        (appointment_id, diagnosis, prescription, remarks)
        VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "isss",
            $appointment_id,
            $diagnosis,
            $prescription,
            $remarks
        );

        if($stmt->execute()){

            $_SESSION['success']="Medical record added successfully.";

            header("Location: medical_records.php");
            exit();

        }else{

            $message="Unable to save record.";
            $messageType="danger";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Add Medical Record</title>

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

<a href="medical_records.php" class="btn btn-success btn-sm">

Medical Records

</a>

<a href="logout.php" class="btn btn-danger btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Add Medical Record</h4>

</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert alert-<?= $messageType ?>">

<?= $message ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Appointment</label>

<select
name="appointment_id"
class="form-select"
required>

<option value="">Select Appointment</option>

<?php while($row=$appointments->fetch_assoc()){ ?>

<option value="<?= $row['id']; ?>">

<?= htmlspecialchars($row['patient_name']); ?>

-
<?= htmlspecialchars($row['doctor_name']); ?>

(
<?= $row['appointment_date']; ?>
)

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Diagnosis</label>

<textarea
name="diagnosis"
class="form-control"
rows="3"
required></textarea>

</div>

<div class="mb-3">

<label>Prescription</label>

<textarea
name="prescription"
class="form-control"
rows="3"
required></textarea>

</div>

<div class="mb-3">

<label>Remarks</label>

<textarea
name="remarks"
class="form-control"
rows="3"></textarea>

</div>

<button class="btn btn-primary">

Save Record

</button>

<a href="medical_records.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>