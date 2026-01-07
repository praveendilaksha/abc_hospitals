<?php
session_start(); 
require_once("db_connection.php");


//copy the values from form to php variables
$email = $_REQUEST['email'];
$access_code = $_REQUEST['access_code']; //user entered password

//lets put these values to a sql command and search for the user
$sql = "SELECT * FROM doctor_logs WHERE email = '$email'";

//execute the sql command
$rs = $mysqli->query($sql);

if ($rs->num_rows > 0) {
    // Username found, let's check for the input password
    $row = $rs->fetch_assoc();

    if ($access_code === $row['access_code']) {
        $_SESSION['email'] = $row['email'];
        header("Location: doctor_dashboard.php");
        exit(); // Ensure script stops executing after redirect
    } else {
        echo "<script>alert('Email or Password do not match!');</script>";
        echo "<script>window.location.href = 'doctor_sign_in.php';</script>";
    }
} else {
    echo "<script>alert('Email or Password do not match!');</script>";
    echo "<script>window.location.href = 'doctor_sign_in.php';</script>";
}
