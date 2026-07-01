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
    header("Location: doctors.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM doctors WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Doctor not found.";
    header("Location: doctors.php");
    exit();
}

$doctor = $result->fetch_assoc();

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $specialization = trim($_POST['specialization']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $room_number = trim($_POST['room_number']);

    if (
        empty($fullname) ||
        empty($specialization) ||
        empty($phone) ||
        empty($email) ||
        empty($room_number)
    ) {

        $message = "Please complete all fields.";
        $messageType = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";
        $messageType = "danger";

    } else {

        $update = $conn->prepare("
            UPDATE doctors
            SET
                fullname=?,
                specialization=?,
                phone=?,
                email=?,
                room_number=?
            WHERE id=?
        ");

        $update->bind_param(
            "sssssi",
            $fullname,
            $specialization,
            $phone,
            $email,
            $room_number,
            $id
        );

        if ($update->execute()) {

            $_SESSION['success'] = "Doctor updated successfully.";

            header("Location: doctors.php");
            exit();

        } else {

            $message = "Failed to update doctor.";
            $messageType = "danger";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Doctor</title>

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

<a href="logout.php" class="btn btn-danger btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-warning">

<h4>Edit Doctor</h4>

</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert alert-<?= $messageType ?>">

<?= $message ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
name="fullname"
class="form-control"
value="<?= htmlspecialchars($doctor['fullname']); ?>"
required>

</div>

<div class="mb-3">

<label>Specialization</label>

<input
type="text"
name="specialization"
class="form-control"
value="<?= htmlspecialchars($doctor['specialization']); ?>"
required>

</div>

<div class="mb-3">

<label>Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($doctor['phone']); ?>"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($doctor['email']); ?>"
required>

</div>

<div class="mb-3">

<label>Room Number</label>

<input
type="text"
name="room_number"
class="form-control"
value="<?= htmlspecialchars($doctor['room_number']); ?>"
required>

</div>

<button class="btn btn-warning">

Update Doctor

</button>

<a href="doctors.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>