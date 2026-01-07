<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <?php include 'bootstrap.html'; ?>
    <style>
         body {
            font-family: Arial, sans-serif;
            /* background: linear-gradient(to right, rgb(122, 122, 122),rgb(0, 153, 255)); */
            background-image: url('images/background-photo.jpg');
            background-size: cover;
            background-position: center;
        }
        .divider {
            border-left: 1px solid #000;
            height: 100%;
        }

        .form-container {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>

<body> 
    <div class="container vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100">
            <!-- Left Section -->
            <div class="col-md-4 d-flex flex-column justify-content-center align-items-center">
                <img src="images/download.png" alt="" class="img-fluid">
                
            </div>

            <!-- Divider -->
            <div class="col-md-1 d-flex justify-content-center align-items-center">
                <div class="divider" style="border-left-color:rgba(0, 0, 0, 0.2);"></div>
            </div>

            <!-- Right Section -->
            <div class="col-md-7 d-flex flex-column justify-content-center align-items-center">
                <div class="d-grid gap-3 w-50">
                    <a href="doctor_sign_in.php" class="btn btn-primary btn-lg" style="background-color: #007bff; color: white;" onmouseover="this.style.backgroundColor=''; this.style.boxShadow='0 4px 8px rgba(0, 0, 0, 0.2)';" onmouseout="this.style.backgroundColor='#007bff'; this.style.boxShadow='';">Doctor</a>
                    <a href="patient_sign_in.php" class="btn btn-secondary btn-lg" style="background-color: #6c757d; color: white;" onmouseover="this.style.backgroundColor=''; this.style.boxShadow='0 4px 8px rgba(0, 0, 0, 0.2)';" onmouseout="this.style.backgroundColor='#6c757d'; this.style.boxShadow='';">Patient</a>
                    <a href="receptionist_sign_in.php" class="btn btn-success btn-lg" style="background-color: #28a745; color: white;" onmouseover="this.style.backgroundColor=''; this.style.boxShadow='0 4px 8px rgba(0, 0, 0, 0.2)';" onmouseout="this.style.backgroundColor='#28a745'; this.style.boxShadow='';">Receptionist</a>
                    <a href="admin_sign_in.php" class="btn btn-danger btn-lg" style="background-color: #dc3545; color: white;" onmouseover="this.style.backgroundColor=''; this.style.boxShadow='0 4px 8px rgba(0, 0, 0, 0.2)';" onmouseout="this.style.backgroundColor='#dc3545'; this.style.boxShadow='';">Admin</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
