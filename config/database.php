<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "clinic_management";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if($conn->connect_error){
    die("Connection Failed : ".$conn->connect_error);
}

$conn->set_charset("utf8");

date_default_timezone_set("Asia/Manila");

?>