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
    header("Location: patients.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM patients WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Patient not found.";
    header("Location: patients.php");
    exit();
}

$patient = $result->fetch_assoc();

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    if (
        empty($fullname) ||
        empty($gender) ||
        empty($birthdate) ||
        empty($address) ||
        empty($phone) ||
        empty($email)
    ) {

        $message = "Please complete all fields.";
        $messageType = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";
        $messageType = "danger";

    } else {

        $update = $conn->prepare("
            UPDATE patients
            SET
                fullname=?,
                gender=?,
                birthdate=?,
                address=?,
                phone=?,
                email=?
            WHERE id=?
        ");

        $update->bind_param(
            "ssssssi",
            $fullname,
            $gender,
            $birthdate,
            $address,
            $phone,
            $email,
            $id
        );

        if ($update->execute()) {

            $_SESSION['success'] = "Patient updated successfully.";

            header("Location: patients.php");
            exit();

        } else {

            $message = "Failed to update patient.";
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

<title>Edit Patient</title>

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

<a href="patients.php" class="btn btn-success btn-sm">Patients</a>

<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-warning">

<h4>Edit Patient</h4>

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
value="<?= htmlspecialchars($patient['fullname']); ?>"
required>

</div>

<div class="mb-3">

<label>Gender</label>

<select
name="gender"
class="form-select"
required>

<option value="Male" <?= ($patient['gender']=="Male") ? "selected" : ""; ?>>

Male

</option>

<option value="Female" <?= ($patient['gender']=="Female") ? "selected" : ""; ?>>

Female

</option>

</select>

</div>

<div class="mb-3">

<label>Birthdate</label>

<input
type="date"
name="birthdate"
class="form-control"
value="<?= $patient['birthdate']; ?>"
required>

</div>

<div class="mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control"
rows="3"
required><?= htmlspecialchars($patient['address']); ?></textarea>

</div>

<div class="mb-3">

<label>Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($patient['phone']); ?>"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($patient['email']); ?>"
required>

</div>

<button class="btn btn-warning">

Update Patient

</button>

<a href="patients.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>