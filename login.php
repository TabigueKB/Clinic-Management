<?php
session_start();
require_once "config/database.php";

$message = "";
$messageType = "";

if(isset($_SESSION['success'])){
    $message = $_SESSION['success'];
    $messageType = "success";
    unset($_SESSION['success']);
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password)){

        $message = "Please fill in all fields.";
        $messageType = "danger";

    }else{

        $stmt = $conn->prepare("
            SELECT *
            FROM users
            WHERE email=?
        ");

        $stmt->bind_param("s",$email);

        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows==1){

            $user = $result->fetch_assoc();

            if(password_verify($password,$user['password'])){

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['role'] = $user['role'];

                if($user['role']=="Admin"){

                    header("Location: admin_dashboard.php");

                }elseif($user['role']=="Doctor"){

                    header("Location: doctor_dashboard.php");

                }else{

                    header("Location: patient_dashboard.php");

                }

                exit();

            }else{

                $message="Incorrect password.";
                $messageType="danger";

            }

        }else{

            $message="Account not found.";
            $messageType="danger";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Clinic Login</title>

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

Login

</h4>

<?php if($message!=""){ ?>

<div class="alert alert-<?= $messageType ?>">

<?= $message ?>

</div>

<?php } ?>

<form method="POST">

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

<button class="btn btn-primary w-100">

Login

</button>

<div class="text-center mt-3">

Don't have an account?

<a href="register.php">

Register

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