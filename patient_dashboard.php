<?php
session_start(); // Start the session

//Check if the user is logged in
if (!isset($_SESSION['email'])) {
    //Redirect to login page if not logged in
    header("Location: patient_sign_in.php");
    exit();
}

$email = $_SESSION['email']; // Get the patient ID from the session


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <?php include 'bootstrap.html'; ?>
    <link rel="stylesheet" href="styles_navbar_patient.css">
    <style>
         body {
            font-family: Arial, sans-serif;
            /* background: linear-gradient(to right, rgb(122, 122, 122),rgb(0, 153, 255)); */
            background-image: url('images/background-photo.jpg');
            background-size: cover;
            background-position: center;
        }
        form {
        max-width: 500px;
        margin: 80px auto;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 10px;
        background-color: #f9f9f9;
        box-shadow: 2px 2px 12px rgba(0, 0, 0, 0.1);
    }
   
    button {
        width: 100%;
        padding: 10px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background-color: #218838;
    }
    
    </style>
</head>

<body>
   
    <?php include 'patient_navbar.php'; ?>
    <div class="container" style="margin-top: 150px;">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Make Appointments</h5>
                        <p class="card-text">Search and choose your Doctor.</p>
                        <button class="btn btn-primary" id="findDoctorsBtn">New Appointment</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">My Appointments</h5>
                        <p class="card-text">View and manage your appointments.</p>
                        <button class="btn btn-primary" id="myAppointmentsBtn">My Appointments</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">My Account</h5>
                        <p class="card-text">Manage your account settings.</p>
                        <button class="btn btn-primary" id="myAccountBtn">My Account</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container" style="margin: 50px,20px,0px,20px;" id="content">
        <script>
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
            
            document.getElementById('findDoctorsBtn').addEventListener('click', function() {
                loadPage('appointments.php');
            });
            
            document.getElementById('myAppointmentsBtn').addEventListener('click', function() {
                loadPage('patient_my_appointments.php');
            });

            document.getElementById('myAccountBtn').addEventListener('click', function() {
                loadPage('patient_my_account.php');
            });
        </script>
    </div>
</body>

</html>