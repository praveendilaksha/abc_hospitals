<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include 'bootstrap.html'; ?>
</head>

<body>
    <div class="container-fluid-md-sm d-flex justify-content-center align-items-center" style="margin-top: 10px; margin-bottom: 40px; height: 100vh;">
        <div class="row" style="padding-bottom:200px; padding-top:200px;background: linear-gradient(to right, rgb(255, 255, 255), #004aad); width: 150%;">
            <div class="left-side col-6 d-flex justify-content-center align-items-center">
                <div class="display-6 text-center font-weight-bold" style="color:#001d43;">
                    <strong>Find your Doctor. <br> Make the Appointment</strong>
                </div>
            </div>
            <div class="right-side container-fluid-md-sm col-4 p-5 d-flex justify-content-center align-items-center">
                <div class="btn btn-white shadow" onclick="window.location.href='patient_sign_in.php'"
                    style="transition: color 0.3s, border 0.3s;"
                    onmouseover="this.style.color='black'; this.style.border='1px solid black';"
                    onmouseout="this.style.color='black'; this.style.border='1px solid transparent';">
                    <strong>Please login to make appointments.</strong>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
