<?php
session_start(); // Start the session
require_once("db_connection.php");

// Get the form data
$access_id = $_REQUEST['access_id'];
$access_code = $_REQUEST['access_code'];

// Query the database
$sql = "SELECT * FROM admin_logs WHERE access_id = '$access_id'";
$rs = $mysqli->query($sql);

if (!$rs) {
    die("Database query failed: " . $mysqli->error);
}

if ($rs->num_rows > 0) {
    $row = $rs->fetch_assoc();

    // Check if the access code matches
    if ($access_code === $row['access_code']) {
        // Set the session variable
        $_SESSION['access_id'] = $access_id;
        echo "<script>console.log('Session access_id set: " . $access_id . "');</script>"; // Debugging

        // Redirect to the dashboard
        header("Location: admin_dashboard.php");
        exit();
    } else {
        // Access code does not match
        echo "<script>alert('Email or Password do not match!');</script>";
        echo "<script>window.location.href = 'admin_sign_in.php';</script>";
    }
} else {
    // No user found with the provided access ID
    echo "<script>alert('Email or Password do not match!');</script>";
    echo "<script>window.location.href = 'admin_sign_in.php';</script>";
}
?>