<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Portal</title>
    <?php include 'bootstrap.html'; ?>
    <style>
        .divider {
            border-left: 1px solid #000;
            height: 100%;
        }

        .form-container {
            transition: all 0.3s ease-in-out;
        }

        .form-label {
            transition: all 0.2s ease-in-out;
            pointer-events: none;
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            padding: 0 5px;
        }

        .form-control:focus+.form-label,
        .form-control:not(:placeholder-shown)+.form-label {
            top: 5px;
            font-size: 12px;
            color: rgb(129, 129, 129);
        }

        #signInEmail,
        #signInPassword {
            padding-bottom: 15px;
        }

        body {
            background: linear-gradient(to right, rgb(255, 255, 255), #004aad);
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
            <div class="col-md-5 d-flex flex-column justify-content-center">
                <div id="form-container" class="form-container shadow p-3 mb-5 rounded">
                    <!-- Sign In Form -->
                    <form id="sign-in-form" action="patient_sign_in_dbconnect.php" method="POST">
                    <h3 class="mb-5 p-1 text-center" style="color: #004aad;">Patient Portal</h3>
                        <div class="mb-3 position-relative">
                            <input type="email" class="form-control bg-light border-0" name="email" id="signInEmail" placeholder=" " required>
                            <label for="signInEmail" class="form-label">Email</label>
                        </div>
                        <div class="mb-3 position-relative">
                            <input type="password" class="form-control bg-light border-0" name="access_code" id="signInPassword" placeholder=" " required>
                            <label for="signInPassword" class="form-label">Password</label>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary w-100">Sign In</button>
                        </div>
                        <p class="text-center mb-0">
                            Don't have an account? <a href="patient_sign_up.php" style="text-decoration: none;" class="fw-bold text-dark">Sign Up</a>
                        </p>
                    </form>
                </div>
            </div>
</body>

</html>