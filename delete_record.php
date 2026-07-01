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
    header("Location: medical_records.php");
    exit();
}

$id = (int)$_GET['id'];

// Check if record exists
$check = $conn->prepare("SELECT id FROM medical_records WHERE id=?");
$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows == 0) {
    $_SESSION['success'] = "Medical record not found.";
    header("Location: medical_records.php");
    exit();
}

// Delete record
$stmt = $conn->prepare("DELETE FROM medical_records WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Medical record deleted successfully.";
} else {
    $_SESSION['success'] = "Unable to delete medical record.";
}

header("Location: medical_records.php");
exit();
?>