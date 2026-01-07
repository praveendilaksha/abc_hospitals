<?php
session_start(); // Start the session

//Check if the user is logged in
if (!isset($_SESSION['email'])) {
    //Redirect to login page if not logged in
    header("Location: receptionist_sign_in.php");
    exit();
}

$email = $_SESSION['email']; // Get the patient ID from the session


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist</title>
    <?php include 'bootstrap.html'; ?>
</head>
<header>
    <?php include 'receptionist_navbar.php'; ?>
</header>

<body>
    <div class="container-fluid-md-sm mt-5">
        <div class="row">
            <div class="col-12  mt-5 p-5 rounded" style="background: linear-gradient(to bottom, #0d6efd,rgb(255, 255, 255));">
                <div class="display-5 ">
                    <strong><b>All </b></strong>Appointments
                </div>
                <button id="viewAppointmentsBtn" class="btn btn-primary mt-5">View Appointments</button>
            </div>
        </div>
    </div>

    <div class="container" style="margin: 50px,20px,0px,20px;" id="content">
        <script>
            // Wait for the DOM to be fully loaded
            document.addEventListener('DOMContentLoaded', function() {
                // Function to load page content dynamically
                function loadPage(page) {
                    var xhr = new XMLHttpRequest();
                    xhr.open('GET', page, true);
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState == 4 && xhr.status == 200) {
                            document.getElementById('content').innerHTML = xhr.responseText;
                        }
                    };
                    xhr.send();
                }

                // Event listeners for buttons
                document.getElementById('viewAppointmentsBtn').addEventListener('click', function() {
                    loadPage('appointments_view.php');
                });
            });
        </script>
    </div>
</body>

</html>