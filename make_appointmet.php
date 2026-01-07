<?php

require_once("db_connection.php");

$access_code = $_REQUEST['access_code'];
$name = $_REQUEST['name'];
$nicNo = $_REQUEST['nicNo'];
$dob = $_REQUEST['dob'];
$address = $_REQUEST['address'];
$phoneNo = $_REQUEST['phoneNo'];
$email = $_REQUEST['email'];

$sql = "INSERT INTO patient (name, nicNo, dob, address, phoneNo, email) VALUES (";
$sql .= "'$name',";
$sql .= "'$nicNo',";
$sql .= "'$dob',";
$sql .= "'$address',";
$sql .= "'$phoneNo',";
$sql .= "'$email')";

$sql_1 = "INSERT INTO patient_logs (email, access_code) VALUES (";
$sql_1 .= "'$email',";
$sql_1 .= "'$access_code')";

$x = $mysqli->query($sql);

if ($x > 0) {
    echo "
    <script>
        alert('Account created successfully');
        window.location.href='sign_in.php';
    </script>";
} 
else {
    echo "
    <script>
        alert('Creating new record failed');
        window.location.href='sign_up_php';
    </script>";
}

?>
