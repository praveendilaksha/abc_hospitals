<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Bar</title>
    <?php include 'bootstrap.html'; ?>
    <link rel="stylesheet" href="styles_navbar_admin.css">
</head>

<body>

    <?php
   
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); // Start the session only if it's not already active
    }
    
    // Check if the user is logged in and if the email is set in the session
    if (isset($_SESSION['access_id'])) {
        $access_id = $_SESSION['access_id'];
    } else {
        $access_id = 'Guest'; // Default value if the user is not logged in
        
    }
    
    ?>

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
                    <a class="nav-link" href="admin_dashboard.php">Home</a>
                </li>
                <li class="nav-item pe-3">
                    <a class="nav-link" href="doctor_list.php">Doctors</a>
                </li>
                <li class="nav-item pe-3">
                    <a class="nav-link" href="receptionist_list.php">Receptionists</a>
                </li>
            </ul>
            <div class="d-flex ms-lg-3">
                
                <!-- Display the email of the currently signed-in user -->
                <button class="btn btn-sm btn-outline-secondary me-2" disabled>
                    <?php echo htmlspecialchars($access_id); ?>
                </button>
                <button class="btn btn-sm btn-outline-primary me-2" onclick="window.location.href='admin_sign_out.php'">Logout</button>

            </div>
        </div>
    </nav>

</body>

</html>