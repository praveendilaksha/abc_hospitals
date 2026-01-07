<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <?php include 'bootstrap.html'; ?>

</head>

<body>
    <div class="services-container p-3 rounded align-center" style="background-image: url('images/services.jpg'); width: 90%; 
            background-size: cover; border-radius: 15px; margin: 0 auto; ">
        <div class="services p-1">
            <h1 style="text-align: left; padding-top: 30px; font-size: 50px; padding-left:80px;">Our Services</h1>
            <ul style="color: white; padding-left: 100px; font-size: 20px; padding-top: 20px; list-style-type: none;">
                <li class="service-item">X-Ray</li>
                <li class="service-item">CT Scan</li>
                <li class="service-item">MRI Scan</li>
                <li class="service-item">Emergency Services</li>
                <li class="service-item">Physical Therapy</li>
                <li class="service-item">Oncology</li>
                <li class="service-item">Gastroenterology</li>
                <li class="service-item">Urology</li>
                <li class="service-item">Endocrinology</li>
                <li class="service-item">Nephrology</li>
            </ul>

            <style>
                .service-item::before {
                    content: "\25E4";
                    display: inline-block;
                    width: 1em;
                    margin-right: 0.5em;
                    vertical-align: middle;
                }

                .service-item {
                    transition: all 0.3s ease-in-out;
                }

                .service-item:hover {
                    color: green;
                    transform: translateX(5px);
                    transition: 0.3s;
                }
               
            </style>
        </div>
    </div>
</body>

</html>