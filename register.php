<?php
session_start();
require_once "config/database.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (
        empty($fullname) ||
        empty($email) ||
        empty($password) ||
        empty($confirm)
    ) {

        $message = "Please fill in all fields.";
        $messageType = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email address.";
        $messageType = "danger";

    } elseif ($password != $confirm) {

        $message = "Passwords do not match.";
        $messageType = "danger";

    } else {

        // Check duplicate email
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();

        if($check->get_result()->num_rows>0){

            $message="Email already exists.";
            $messageType="danger";

        }else{

            // First user becomes Admin
            $count=$conn->query("SELECT COUNT(*) AS total FROM users");
            $row=$count->fetch_assoc();

            if($row['total']==0){
                $role="Admin";
            }else{
                $role="Patient";
            }

            $hash=password_hash($password,PASSWORD_DEFAULT);

            $stmt=$conn->prepare("
            INSERT INTO users
            (fullname,email,password,role)
            VALUES(?,?,?,?)
            ");

            $stmt->bind_param(
                "ssss",
                $fullname,
                $email,
                $hash,
                $role
            );

            if($stmt->execute()){

                $_SESSION['success']="Registration successful.";

                header("Location: login.php");

                exit();

            }else{

                $message="Registration failed.";

                $messageType="danger";

            }

        }

    }

}
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f5f5;">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card mt-5 shadow">

<div class="card-header">

<h3 class="text-center">

🏥 Clinic Management System

</h3>

</div>

<div class="card-body">

<h4 class="mb-4">

Patient Registration

</h4>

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
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<button
class="btn btn-primary w-100">

Register

</button>

<div class="text-center mt-3">

Already have an account?

<a href="login.php">

Login

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>