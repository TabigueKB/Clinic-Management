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
    $_SESSION['success'] = "Invalid request.";
    header("Location: doctors.php");
    exit();
}

$id = (int)$_GET['id'];

// Check if doctor exists
$check = $conn->prepare("SELECT id FROM doctors WHERE id=?");
$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Doctor not found.";
    header("Location: doctors.php");
    exit();
}

// Delete doctor
$stmt = $conn->prepare("DELETE FROM doctors WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['success'] = "Doctor deleted successfully.";

} else {

    $_SESSION['success'] = "Unable to delete doctor.";

}

header("Location: doctors.php");
exit();
?>