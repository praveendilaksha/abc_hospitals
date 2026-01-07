<?php
session_start(); // Start the session to access session variables
include_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve patient information from the session
    if (!isset($_SESSION['email'])) {
        echo "<script>alert('You are not logged in.'); window.location.href='patient_sign_in.php';</script>";
        exit();
    }

    $email = $_SESSION['email']; // Get the patient's email from the session

    // Fetch patient details from the database using the email
    $patientQuery = "SELECT patientId, name FROM patient WHERE email = ?";
    $stmt = $mysqli->prepare($patientQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $patientResult = $stmt->get_result();

    if ($patientResult->num_rows > 0) {
        $patientRow = $patientResult->fetch_assoc();
        $patientId = $patientRow['patientId'];
        $patientName = $patientRow['name'];

        // Retrieve form data
        $doctor = $_POST['doctor']; // This is the doctor's full name (f_name + l_name)
        $date = $_POST['date'];
        $reason = $_POST['reason'];

        // Fetch doc_Id for the selected doctor using the concatenated full name
        $doctorQuery = "SELECT doc_Id FROM doctor WHERE CONCAT(f_name, ' ', l_name) = ?";
        $stmt = $mysqli->prepare($doctorQuery);
        $stmt->bind_param("s", $doctor); // Bind the doctor's full name
        $stmt->execute();
        $doctorResult = $stmt->get_result();

        if ($doctorResult->num_rows > 0) {
            $doctorRow = $doctorResult->fetch_assoc();
            $doc_Id = $doctorRow['doc_Id']; // Fetch the doc_Id
        } else {
            echo "<script>alert('Doctor not found.'); window.location.href='appointments.php';</script>";
            exit();
        }

        // Check if the doctor already has 10 appointments on the selected date
        $countQuery = "SELECT COUNT(*) as count FROM appointment WHERE doctor = ? AND date = ?";
        $stmt = $mysqli->prepare($countQuery);
        $stmt->bind_param("ss", $doctor, $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $appointmentCount = $row['count'];

        if ($appointmentCount >= 10) {
            echo "<script>alert('This doctor has reached the limit of 10 appointments for the day.'); window.location.href='appointments.php';</script>";
            exit();
        } else {
            // Calculate appointment time
            $startTime = strtotime("15:00"); // 3 PM
            $time = date("H:i", strtotime("+" . ($appointmentCount * 20) . " minutes", $startTime));

            // Insert appointment into the database
            $insertQuery = "INSERT INTO appointment (patientId, name, doctor, doc_Id, date, time, reason, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($insertQuery);
            $stmt->bind_param("isssssss", $patientId, $patientName, $doctor, $doc_Id, $date, $time, $reason, $email);

            if ($stmt->execute()) {
                echo "<script>alert('Appointment booked at $time'); window.location.href='patient_dashboard.php';</script>";
                exit();
            } else {
                echo "<script>alert('Error: " . $stmt->error . "'); window.location.href='appointments.php';</script>";
                exit();
            }
        }
    } else {
        echo "<script>alert('Patient not found.'); window.location.href='patient_sign_in.php';</script>";
        exit();
    }
} else {
    // Redirect if the request method is not POST
    echo "<script>window.location.href='appointments.php';</script>";
    exit();
}
?>