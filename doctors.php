<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Doctor Profiles</title>
    <?php include 'bootstrap.html'; ?>
    <style>
        body {
            font-family: 'Arial', sans-serif;
        }

        .card {
            border: none !important;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: white;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card-img-top {
            width: 100px;
            height: 300px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center top;
            transition: border-color 0.3s ease;
           
        }

        .card:hover .card-img-top {
            border-color: #002856;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #004aad;
            margin-top: 10px;
        }

        .card-text {
            font-size: 1rem;
            color: #555;
        }

        .card-body {
            padding: 20px;
        }

        h2 {
            color: #004aad;
            font-weight: bold;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <h2 class="text-center mb-4">Meet Our Doctors</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="card text-center h-100">
                    <img src="images/doctors/1.avif" class="card-img-top mx-auto mt-3" alt="Doctor Image">
                    <div class="card-body">
                        <h5 class="card-title">Dr. John Doe</h5>
                        <p class="card-text">Cardiologist</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center h-100">
                    <img src="images/doctors/2.avif" class="card-img-top mx-auto mt-3" alt="Doctor Image">
                    <div class="card-body">
                        <h5 class="card-title">Dr. Jane Smith</h5>
                        <p class="card-text">Neurologist</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center h-100">
                    <img src="images/doctors/3.webp" class="card-img-top mx-auto mt-3" alt="Doctor Image">
                    <div class="card-body">
                        <h5 class="card-title">Dr. Sarah Lee</h5>
                        <p class="card-text">Pediatrician</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center h-100">
                    <img src="images/doctors/4.jpg" class="card-img-top mx-auto mt-3" alt="Doctor Image">
                    <div class="card-body">
                        <h5 class="card-title">Dr. Robert Brown</h5>
                        <p class="card-text">Orthopedic Surgeon</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center h-100">
                    <img src="images/doctors/5.jpg" class="card-img-top mx-auto mt-3" alt="Doctor Image">
                    <div class="card-body">
                        <h5 class="card-title">Dr. Emily White</h5>
                        <p class="card-text">Dermatologist</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center h-100">
                    <img src="images/doctors/6.jpg" class="card-img-top mx-auto mt-3" alt="Doctor Image">
                    <div class="card-body">
                        <h5 class="card-title">Dr. David Clark</h5>
                        <p class="card-text">Psychiatrist</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>