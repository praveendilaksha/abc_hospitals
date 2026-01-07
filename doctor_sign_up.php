<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Registration</title>
    <?php include 'bootstrap.html'; ?>
    <style>
        body {
            margin-top: 150px;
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
                    <h5 class="header-title mb-5 p-2 rounded-top">Personal Information</h5>
                    <form id="sign-in-form" action="doctor_sign_up_dbconnect.php" method="POST" onsubmit="addDoctorPrefix()">
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <input type="text" class="form-control bg-light border-0 rounded" id="f_name" name="f_name" placeholder=" ">
                                <label for="f_name" class="form-label position-absolute top-0 start-0 ms-2 mt-2">First Name</label>
                            </div>
                            <div class="col-md-6 position-relative">
                                <input type="text" class="form-control bg-light border-0 rounded" id="l_name" name="l_name" placeholder=" ">
                                <label for="l_name" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Last Name</label>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <input type="date" class="form-control bg-light border-0 rounded" id="dob" name="dob" placeholder=" ">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-block">Gender</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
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
                                <input type="tel" class="form-control bg-light border-0 rounded" id="mobileNo" name="mobileNo" placeholder=" ">
                                <label for="mobileNo" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Mobile No</label>
                            </div>
                            <div class="col-md-6 position-relative">
                                <input type="email" class="form-control bg-light border-0 rounded" id="email" name="email" placeholder=" ">
                                <label for="email" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Email</label>
                            </div>
                        </div>


                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select rounded" id="category" name="category">
                                    <option selected disabled>Choose...</option>
                                    <option value="general">General</option>
                                    <option value="specialist">Specialist</option>
                                </select>
                            </div>
                            <div class="col-md-6 position-relative">
                                <input type="text" class="form-control bg-light border-0 rounded" id="speciality" name="speciality" placeholder=" ">
                                <label for="speciality" class="form-label position-absolute top-0 start-0 ms-2 mt-2">Specialty</label>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 position-relative">
                                <input type="text" class="form-control bg-light border-0 rounded" id="slmcRegNo" name="slmcRegNo" placeholder=" ">
                                <label for="slmcRegNo" class="form-label position-absolute top-0 start-0 ms-2 mt-2">SLMC Registration Number</label>
                            </div>
                            <div class="col-md-6 position-relative">
                                <input type="text" class="form-control bg-light border-0 rounded" id="nicNo" name="nicNo" placeholder=" ">
                                <label for="nicNo" class="form-label position-absolute top-0 start-0 ms-2 mt-2">NIC Number</label>
                            </div>
                        </div>
                        <div class="mb-3 position-relative">
                            <input type="password" class="form-control bg-light border-0" name="access_code" placeholder="Password " required>
                           
                        </div>
                        <div class="mb-3 position-relative">
                            <input type="password" class="form-control bg-light border-0" name="confirmPassword" placeholder="Confirm Password " required>
                            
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

    <script>
        function addDoctorPrefix() {
            // Get the first name input
            const firstNameInput = document.getElementById('f_name');

            // Add "Dr." prefix to the first name value if it doesn't already have it
            if (firstNameInput.value.trim() !== "" && !firstNameInput.value.trim().startsWith('Dr. ')) {
                firstNameInput.value = `Dr. ${firstNameInput.value.trim()}`;
            }
        }
    </script>
</body>
</html>