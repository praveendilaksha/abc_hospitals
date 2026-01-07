<?php
include 'db_connection.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: patient_sign_in.php");
    exit();
}

$email = $_SESSION['email'];

// Start transaction
$mysqli->begin_transaction();

try {
    // Get patient ID using email
    $stmt = $mysqli->prepare("SELECT patientId FROM patient WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
    $patientId = $patient['patientId'];
    $stmt->close();

    if ($patientId) {
        // Delete appointments 
        $stmt = $mysqli->prepare("DELETE FROM appointment WHERE patientId = ?");
        $stmt->bind_param("i", $patientId);
        $stmt->execute();
        $stmt->close();

        // Delete patient logs
        $stmt = $mysqli->prepare("DELETE FROM patient_logs WHERE patientId = ?");
        $stmt->bind_param("i", $patientId);
        $stmt->execute();
        $stmt->close();

        // Delete the patient
        $stmt = $mysqli->prepare("DELETE FROM patient WHERE patientId = ?");
        $stmt->bind_param("i", $patientId);
        $stmt->execute();
        $stmt->close();
    }

    // Commit transaction
    $mysqli->commit();

    echo "<script>alert('Account deleted successfully!');</script>";
    echo "<script>window.location.href='patient_sign_in.php';</script>";

} catch (Exception $e) {
    // Rollback transaction if any query fails
    $mysqli->rollback();
    echo "Error deleting record: " . $e->getMessage();
}

$mysqli->close();
?>