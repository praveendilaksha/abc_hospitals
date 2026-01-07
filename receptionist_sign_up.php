<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration</title>
    <?php include 'bootstrap.html'; ?>
    <style>
        body {
            margin-top: 50px;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, rgb(255, 255, 255), #004aad);
        }
        .divider {
            border-left: 1px solid #000;
            height: 100%;
        }
        .form-container {
            transition: all 0.3s ease-in-out;
           /* background:rgba(0, 0, 0, 0.2);*/
            padding: 20px;
            border-radius: 8px;
            /*box-shadow: 0 4px 6px rgba(0, 0, 0, 0.26);*/
        }
        .form-label {
            transition: all 0.2s ease-in-out;
            pointer-events: none;
            font-size: 0.8rem;
            color: rgb(129, 129, 129);
            padding-left: 15px;
            padding-bottom: 5px;
        }
        .form-control {
            border: none;
            border-bottom: 1px solid #ccc;
            border-radius: 0;
            padding-left: 10px; 
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #000;
        }
        .form-control:focus + .form-label,
        .form-control:not(:placeholder-shown) + .form-label {
            transform: translateY(-1.5rem) scale(0.8);
            color: white;
        }
        #firstName, #lastName, #dob, #address, #mobile, #email, #specialty, #slmcNumber, #nicNumber {
            padding-bottom: 15px;
        }
        .header-title {
            margin-left: -29px;
            margin-right: -20px;
            margin-top: -20px;
            background-color: #004aad;
            color: white;
        }
    </style>
</head>

<header>
    <?php include 'admin_navbar.php'; ?>
</header>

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
                <div id="form-container" class="form-container">
                    <h3 class="header-title mb-5 p-2 rounded-top">Receptionist Registration</h3>
                    <form action="receptionist_sign_up_dbconnect.php" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <input type="text" class="form-control bg-light border-0 rounded" id="name" name="name" placeholder=" ">
                                <label for="name" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Name</label>
                            </div>
                            <div class="col-md-6 position-relative">
                                <input type="date" class="form-control bg-light border-0 rounded" id="dob" name="dob" placeholder=" ">
                                <label for="dob" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Date of Birth</label>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12 position-relative">
                                <input type="text" class="form-control bg-light border-0 rounded" id="address" name="address" placeholder=" ">
                                <label for="address" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Address</label>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <input type="tel" class="form-control bg-light border-0 rounded" id="phoneNo" name="phoneNo" placeholder=" ">
                                <label for="phoneNo" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Phone No</label>
                            </div>
                            <div class="col-md-6 position-relative">
                                <input type="email" class="form-control bg-light border-0 rounded" id="email" name="email" placeholder=" ">
                                <label for="email" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Email</label>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <input type="text" class="form-control bg-light border-0 rounded" id="nicNo" name="nicNo" placeholder=" ">
                                <label for="nicNo" class="form-label position-absolute top-0 start-0 ms-2 mt-2">NIC Number</label>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <input type="password" class="form-control bg-light border-0 rounded" id="access_code" name="access_code" placeholder=" ">
                                <label for="password" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Password</label>
                            </div>
                        </div>
                        <div class="btn-container">
                            <button type="submit" class="btn btn-primary w-100">Register</button>
                            <button type="reset" class="btn btn-secondary w-100 mt-2">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
