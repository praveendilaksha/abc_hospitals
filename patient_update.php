<?php
include 'db_connection.php';
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: patient_sign_in.php");
    exit();
}

// Get the logged-in user's email
$email = $_SESSION['email'];

// Get form data
$new_name = $_POST['name']; 
$address = $_POST['address'];
$phoneNo = $_POST['phoneNo'];
$nicNo = $_POST['nicNo'];
$dob = $_POST['dob'];

// Start transaction to ensure both updates succeed together
$mysqli->begin_transaction();

try {
    // Get current name of the patient before updating
    $stmt = $mysqli->prepare("SELECT name FROM patient WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $current_patient = $result->fetch_assoc();
    $old_name = $current_patient['name'];
    $stmt->close();

    // Update patient details
    $sql = "UPDATE patient SET 
        name = ?, 
        address = ?, 
        phoneNo = ?, 
        nicNo = ?, 
        dob = ? 
        WHERE email = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssisss", $new_name, $address, $phoneNo, $nicNo, $dob, $email);
    $stmt->execute();
    $stmt->close();

    // Update appointment table with new name if it changed
    if ($new_name !== $old_name) {
        $sql = "UPDATE appointment SET name = ? WHERE name = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ss", $new_name, $old_name);
        $stmt->execute();
        $stmt->close();
    }

    // Commit transaction
    $mysqli->commit();
    
    echo "<script>alert('Record updated successfully!');</script>";
    echo "<script>window.location.href='patient_my_account.php';</script>";

} catch (Exception $e) {
    // Rollback transaction if any query fails
    $mysqli->rollback();
    echo "Error updating record: " . $e->getMessage();
}

$mysqli->close();
?>
