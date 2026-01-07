<?php
session_start(); // Start the session
//db connection here
require_once("db_connection.php");

$email = $_REQUEST['email'];
$access_code = $_REQUEST['access_code']; // user entered password

// Use prepared statement to prevent SQL injection
$sql = "SELECT patient_logs.*, patient.patientId 
        FROM patient_logs 
        JOIN patient ON patient_logs.patientId = patient.patientId 
        WHERE patient_logs.email = ?";

$stmt = $mysqli->prepare($sql);

if ($stmt) {
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verify the access code against the hashed version
        if (password_verify($access_code, $row['access_code'])) {
            // Store relevant user data in session
            $_SESSION['patientId'] = $row['patientId'];
            $_SESSION['email'] = $row['email'];
            echo "<script>
            alert('Credentials are matched!');
            window.location.href = 'patient_dashboard.php';
        </script>";
        exit(); // Ensure script stops executing after redirect
           
        } else {
            // Invalid password
            showError();
        }
    } else {
        // Email not found
        showError();
    }
    $stmt->close();
} else {
    // Database error
    showError();
}

function showError() {
    echo "<script>alert('Email or Password do not match!');</script>";
    echo "<script>window.location.href = 'patient_sign_in.php';</script>";
    exit();
}
?>