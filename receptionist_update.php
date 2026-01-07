<?php
include 'db_connection.php'; 

// Get form data
$receptId = $_POST['receptId'];
$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];
$phoneNo = $_POST['phoneNo'];
$nicNo = $_POST['nicNo'];
$dob = $_POST['dob'];

// Update query for receptionist
$sql = "UPDATE receptionist SET 
    name = '$name', 
    email = '$email', 
    address = '$address', 
    phoneNo = '$phoneNo', 
    nicNo = '$nicNo', 
    dob = '$dob'
    WHERE receptId = $receptId";

// Execute the update query
if ($mysqli->query($sql) === TRUE) {
    echo "<script>alert('Receptionist updated successfully!');</script>";
    echo "<script>window.location.href='receptionist_list.php';</script>"; // Redirect to the receptionist list page
} else {
    echo "Error updating record: " . $mysqli->error;
}

$mysqli->close();
?>