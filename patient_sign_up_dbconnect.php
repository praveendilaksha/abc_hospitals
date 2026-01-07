<?php

require_once("db_connection.php");

$access_code = $_REQUEST['access_code'];
$name = $_REQUEST['name'];
$nicNo = $_REQUEST['nicNo'];
$dob = $_REQUEST['dob'];
$address = $_REQUEST['address'];
$phoneNo = $_REQUEST['phoneNo'];
$email = $_REQUEST['email'];

// Hash the access code (password) before storing it
$hashed_access_code = password_hash($access_code, PASSWORD_DEFAULT);

// Insert into the patient table using prepared statements
$sql = "INSERT INTO patient (name, nicNo, dob, address, phoneNo, email) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);

if ($stmt) { // Check if prepare was successful
    $stmt->bind_param("ssssss", $name, $nicNo, $dob, $address, $phoneNo, $email);

    if ($stmt->execute()) {
        // Get the last inserted patientId
        $patientId = $mysqli->insert_id;

        // Insert into the patient_logs table using prepared statements
        // Store the HASHED access code, not the plain text
        $sql_1 = "INSERT INTO patient_logs (patientId, email, access_code) VALUES (?, ?, ?)";
        $stmt_1 = $mysqli->prepare($sql_1);

        if ($stmt_1) { // Check if prepare was successful
            $stmt_1->bind_param("iss", $patientId, $email, $hashed_access_code);

            if ($stmt_1->execute()) {
                echo "<script>alert('Account created successfully'); window.location.href='patient_sign_in.php';</script>";
            } else {
                echo "<script>alert('Error creating patient logs'); window.location.href='patient_sign_up.php';</script>";
            }
            $stmt_1->close(); // Close the second statement
        } else {
            echo "<script>alert('Error preparing patient logs query'); window.location.href='patient_sign_up.php';</script>";
        }

    } else {
        echo "<script>alert('Creating new record failed'); window.location.href='patient_sign_up.php';</script>";
    }
    $stmt->close(); // Close the first statement
} else {
    echo "<script>alert('Error preparing patient query'); window.location.href='patient_sign_up.php';</script>";
}

?>