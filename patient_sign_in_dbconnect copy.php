<?php
session_start(); // Start the session
//db connection here
require_once("db_connection.php");


$email = $_REQUEST['email'];
$access_code = $_REQUEST['access_code']; //user entered password


$sql = "SELECT * FROM patient_logs WHERE email = '$email'";

//execute the sql command
$rs = $mysqli->query($sql);

if ($rs->num_rows > 0) {
    // Username found, let's check for the input password
    $row = $rs->fetch_assoc();

    if ($access_code === $row['access_code']) {
        // Store patient ID in session
        $_SESSION['email'] = $row['email'];
        echo "<script>
            alert('Credentials are matched!');
            window.location.href = 'patient_dashboard.php';
        </script>";
        exit(); // Ensure script stops executing after redirect
    } else {
        echo "<script>alert('Email or Password do not match!');</script>";
        echo "<script>window.location.href = 'patient_sign_in.php';</script>";
    }
} else {
    echo "<script>alert('Email or Password do not match!');</script>";
    echo "<script>window.location.href = 'patient_sign_in.php';</script>";
}
?>