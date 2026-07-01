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
    header("Location: patients.php");
    exit();
}

$id = (int)$_GET['id'];

// Check if patient exists
$check = $conn->prepare("SELECT id FROM patients WHERE id=?");
$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Patient not found.";
    header("Location: patients.php");
    exit();
}

// Delete patient
$stmt = $conn->prepare("DELETE FROM patients WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['success'] = "Patient deleted successfully.";

} else {

    $_SESSION['success'] = "Unable to delete patient.";

}

header("Location: patients.php");
exit();
?>