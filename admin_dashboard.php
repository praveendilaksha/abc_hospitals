<?php
session_start(); // Start the session

//Check if the user is logged in
if (!isset($_SESSION['access_id'])) {
    //Redirect to login page if not logged in
    header("Location: admin_sign_in.php");
    exit();
}

$email = $_SESSION['email']; // Get the patient ID from the session


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <?php include 'bootstrap.html'; ?>
</head>
<header>
    <?php include 'admin_navbar.php'; ?>
</header>

<body>

    <div class="container-fluid-md-sm mt-5">
        <div class="row">
            <div class="col-5  m-5 p-5 rounded" style="background: linear-gradient(to bottom, #0d6efd,rgb(255, 255, 255));">
                <div class="display-5 ">
                    <strong><b>Doctor</b></strong><br>Management
                </div>
                <a href="doctor_list.php" class="btn btn-primary mt-5">View Doctors</a>
                <a href="doctor_sign_up.php" class="btn btn-primary mt-5">Doctor Registration</a>
            </div>
            <div class="col-5  m-5 p-5 rounded" style="background: linear-gradient(to bottom, #0d6efd,rgb(255, 255, 255));">
                <div class="display-5">
                    <strong><b>Receptionist</b></strong><br>Management
                </div>
                <a href="receptionist_list.php" class="btn btn-primary mt-5">View Receptionists</a>
                <a href="receptionist_sign_up.php" class="btn btn-primary mt-5">Receptionist Registration</a>
            </div>

        </div>
    </div>

</body>

</html>