<?php
include 'db_connection.php'; 

// Get form data
$doc_Id = $_POST['doc_Id'];
$f_name = $_POST['f_name'];
$l_name = $_POST['l_name'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$mobileNo = $_POST['mobileNo'];
$email = $_POST['email'];
$category = $_POST['category'];
$speciality = $_POST['speciality'];
$slmcRegNo = $_POST['slmcRegNo'];
$nicNo = $_POST['nicNo'];

// Update query
$sql = "UPDATE doctor SET 
    f_name = '$f_name', 
    l_name = '$l_name', 
    dob = '$dob', 
    gender = '$gender', 
    address = '$address', 
    mobileNo = '$mobileNo', 
    email = '$email', 
    category = '$category', 
    speciality = '$speciality', 
    slmcRegNo = '$slmcRegNo', 
    nicNo = '$nicNo'
    WHERE doc_Id = $doc_Id";

if ($mysqli->query($sql) === TRUE) {
    echo "<script>alert('Record updated successfully!');</script>";
    echo "<script>window.location.href='doctor_list.php';</script>";
} else {
    echo "Error updating record: " . $mysqli->error;
}

$mysqli->close();
?>
