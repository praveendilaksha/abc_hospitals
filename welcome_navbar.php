<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Bar</title>
    <?php include 'bootstrap.html'; ?>
    <link rel="stylesheet" href="styles_navbar_welcome.css">
</head>

<body>

    <nav class="navbar navbar-expand-sm fixed-top">
        <a class="navbar-brand" href="#">
            <img src="images/Untitled design (2).png" alt="Logo" width="25%" style="padding-left: 20px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto pe-5">
                    <li class="nav-item pe-3">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item pe-3">
                        <a class="nav-link" href="#appointments">Appointment</a>
                    </li>
                    <li class="nav-item pe-3">
                        <a class="nav-link" href="#departments">Departments</a>
                    </li>
                    <li class="nav-item pe-3">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                </ul>
                <div class="d-flex ms-lg-3">
                    <button class="btn btn-sm btn-outline-primary me-2" onclick="window.location.href='login_selection.php'">Login</button>
                    <span class="glyphicon glyphicon-user"></span>
                    <button class="btn-reg btn btn-sm btn-primary" onclick="window.location.href='patient_sign_up.php'">Register</button>
                </div>
            </div>
    </nav>

</body>

</html>