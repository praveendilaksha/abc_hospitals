<?php

require_once("db_connection.php");

$access_code = $_REQUEST['access_code'];
$f_name = $_REQUEST['f_name'];
$l_name = $_REQUEST['l_name'];
$dob = $_REQUEST['dob'];
$gender = $_REQUEST['gender'];
$address = $_REQUEST['address'];
$mobileNo = $_REQUEST['mobileNo'];
$email = $_REQUEST['email'];
$category = $_REQUEST['category'];
$speciality = $_REQUEST['speciality'];
$slmcRegNo = $_REQUEST['slmcRegNo'];
$nicNo = $_REQUEST['nicNo'];

$sql = "INSERT INTO doctor (f_name, l_name, dob, gender, address, mobileNo, email, category, speciality, slmcRegNo, nicNo) VALUES (";
$sql .= "'$f_name',";
$sql .= "'$l_name',";
$sql .= "'$dob',";
$sql .= "'$gender',";
$sql .= "'$address',";
$sql .= "'$mobileNo',";
$sql .= "'$email',";
$sql .= "'$category',";
$sql .= "'$speciality',";
$sql .= "'$slmcRegNo',";
$sql .= "'$nicNo')";

$sql_1 = "INSERT INTO doctor_logs (email, access_code) VALUES (";
$sql_1 .= "'$email',";
$sql_1 .= "'$access_code')";

$x = $mysqli->query($sql);
$y = $mysqli->query($sql_1);

if ($x > 0) {
    echo "
    <script>
        alert('Account created successfully');
        alert('Password created successfully');
        window.location.href='doctor_sign_in.php';
    </script>";
} 
else {
    echo "
    <script>
        alert('Creating new record failed');
        window.location.href='doctor_sign_up.php';
    </script>";
}

?>
