<?php
require_once("db_connection.php");

// Retrieve form data
$access_code = $_REQUEST['access_code'];
$name = $_REQUEST['name'];
$dob = $_REQUEST['dob'];
$address = $_REQUEST['address'];
$phoneNo = $_REQUEST['phoneNo'];
$email = $_REQUEST['email'];
$nicNo = $_REQUEST['nicNo'];

// Use prepared statements for security and reliability
$sql = "INSERT INTO receptionist (name, dob, address, phoneNo, email, nicNo) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ssssss", $name, $dob, $address, $phoneNo, $email, $nicNo);

$sql_1 = "INSERT INTO receptionist_logs (email, access_code) VALUES (?, ?)";
$stmt_1 = $mysqli->prepare($sql_1);
$stmt_1->bind_param("ss", $email, $access_code);

// Execute queries and check for errors
if ($stmt->execute() && $stmt_1->execute()) {
    echo "
    <script>
        alert('Account and Password created successfully');
        window.location.href='receptionist_sign_in.php';
    </script>";
} else {
    echo "
    <script>
        alert('Error creating record: " . $mysqli->error . "');
        window.location.href='receptionist_sign_up.php';
    </script>";
}

// Close statements and connection
$stmt->close();
$stmt_1->close();
$mysqli->close();
?>
