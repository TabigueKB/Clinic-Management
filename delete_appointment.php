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
    header("Location: appointments.php");
    exit();
}

$id = (int)$_GET['id'];

// Check if appointment exists
$check = $conn->prepare("SELECT id FROM appointments WHERE id=?");
$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Appointment not found.";
    header("Location: appointments.php");
    exit();
}

// Delete appointment
$stmt = $conn->prepare("DELETE FROM appointments WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['success'] = "Appointment deleted successfully.";

} else {

    $_SESSION['success'] = "Unable to delete appointment.";

}

header("Location: appointments.php");
exit();
?>