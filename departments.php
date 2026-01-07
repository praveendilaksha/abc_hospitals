<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments</title>
    <?php include 'bootstrap.html'; ?>

    <style>
        body {
            padding-left: 20px;
            padding-right: 20px;
        }

        .list-group-item a:focus {
            outline: none;
            text-decoration: none;
        }

        .list-group {
            margin-left: 60px;
            margin-top: 20px;
        }

        .list-group-item {
            background-color: rgb(255, 255, 255);
            border: 1px solid #dee2e6;
            padding: 10px 15px;
            margin-bottom: -1px;
            cursor: pointer;
            font-weight: 500;

        }

        .list-group-item:hover {
            color: #004aad;
        }

        .list-group-item a {
            text-decoration: none;
            color: #000000;
            transition: all 0.2s ease-in-out;
        }

        .list-group-item a:hover {
            color: #004aad;
        }

        .departments {
            padding-bottom: 15px;
            margin-left: 30px;
            color: rgb(60, 60, 60);
            text-align: left;
            font-weight: 400 !important;

        }

        .department-info {
            background: linear-gradient(to bottom, #004aad, rgb(255, 255, 255));
            border-radius: 20px;
            color: white;
            padding: 25px;
            margin-top: 20px;
            padding-left: 50px !important;
            margin-bottom: 20px;
        }

        .hidden-department-info {
            display: none;
        }

        .list-group-item.active {
            background-color: #004aad !important;
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
        }

        .list-group-item.active a {
            color: rgb(255, 255, 255);
        }

        @media (max-width: 768px) {
            body {
                font-size: 14px;
            }

            .departments {
                font-size: 18px;
            }

            .list-group-item {
                font-size: 14px;
            }

            .department-info h4 {
                font-size: 20px;
            }

            .department-info p {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <section id="departments">
        <div class="container-fluid bg-white py-5 px-3 px-md-5">

            <div class="departments display-5 pl-5 " style="padding-left:30px; padding-top:40px;">Our Departments</div>
            <div class="row pt-3">
                <div class="col-5">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><a href="#" data-department="CARDIOLOGY">CARDIOLOGY</a></li>
                        <li class="list-group-item"><a href="#" data-department="DENTAL_SCIENCES">DENTAL SCIENCES</a></li>
                        <li class="list-group-item"><a href="#" data-department="RENAL_MEDICINE">RENAL MEDICINE</a></li>
                        <li class="list-group-item"><a href="#" data-department="ORTHOPEDICS_AND_JOINT_REPLACEMENT">ORTHOPEDICS AND JOINT REPLACEMENT</a></li>
                        <li class="list-group-item"><a href="#" data-department="PAEDIATRICS_AND_NEONATOLOGY">PAEDIATRICS AND NEONATOLOGY</a></li>
                        <li class="list-group-item"><a href="#" data-department="RESPIRATORY_MEDICINE">RESPIRATORY MEDICINE</a></li>
                        <li class="list-group-item"><a href="#" data-department="UROLOGY">UROLOGY</a></li>
                        <li class="list-group-item"><a href="#" data-department="INTERNAL_MEDICINE">INTERNAL MEDICINE</a></li>
                        <li class="list-group-item"><a href="#" data-department="GYNECOLOGY_AND_OBSTETRICS">GYNECOLOGY & OBSTETRICS</a></li>
                        <li class="list-group-item"><a href="#" data-department="NEUROLOGY">NEUROLOGY</a></li>
                        <li class="list-group-item"><a href="#" data-department="RADIOLOGY">RADIOLOGY</a></li>
                        <li class="list-group-item"><a href="#" data-department="SURGERY">SURGERY</a></li>
                    </ul>
                </div>
                <div class="department-info col-7" id="department-info">
                </div>
            </div>
        </div>

        <div class="hidden-department-info">
            <div id="CARDIOLOGY">
                <h4>Cardiology</h4>
                <p>
                    Cardiology is a branch of medicine that deals with disorders of the heart and the blood vessels.
                    Our department offers comprehensive care for conditions such as coronary artery disease, heart failure, arrhythmias, and hypertension.
                    We utilize advanced diagnostic tools like echocardiograms, stress tests, and cardiac catheterization to provide accurate diagnoses and effective treatments.
                </p>
            </div>
            <div id="DENTAL_SCIENCES">
                <h4>Dental Sciences</h4>
                <p>
                    Dental Sciences is the study of the diagnosis, prevention, and treatment of diseases and conditions of the oral cavity.
                    Our department provides a wide range of services including routine check-ups, fillings, root canals, orthodontics, and oral surgery.
                    We are equipped with state-of
                    We are equipped with state-of-the-art dental technology to ensure the highest standard of care.
                </p>
            </div>
            <div id="RENAL_MEDICINE">
                <h4>Renal Medicine</h4>
                <p>
                    Renal Medicine focuses on the diagnosis and treatment of kidney diseases.
                    Our department offers specialized care for chronic kidney disease, acute kidney injury, and end-stage renal disease.
                    We provide dialysis services, kidney biopsies, and comprehensive management plans tailored to each patient’s needs.
                </p>
            </div>
            <div id="ORTHOPEDICS_AND_JOINT_REPLACEMENT">
                <h4>Orthopedics and Joint Replacement</h4>
                <p>
                    This department deals with the treatment of musculoskeletal system issues and joint replacement surgeries.
                    We specialize in treating fractures, sports injuries, arthritis, and degenerative joint diseases.
                    Our team is skilled in performing minimally invasive surgeries and using advanced prosthetics for joint replacements.
                </p>
            </div>
            <div id="PAEDIATRICS_AND_NEONATOLOGY">
                <h4>Paediatrics and Neonatology</h4>
                <p>
                    This department focuses on the medical care of infants, children, and newborns.
                    We provide comprehensive pediatric services including immunizations, developmental screenings, and treatment for common childhood illnesses.
                    Our neonatal unit is equipped with the latest technology to care for premature and critically ill newborns.
                </p>
            </div>
            <div id="RESPIRATORY_MEDICINE">
                <h4>Respiratory Medicine</h4>
                <p>
                    Respiratory Medicine deals with the diagnosis and treatment of diseases affecting the respiratory system.
                    Our department treats conditions such as asthma, chronic obstructive pulmonary disease (COPD), lung cancer, and sleep apnea.
                    We offer pulmonary function tests, bronchoscopy, and advanced respiratory therapies.
                </p>
            </div>
            <div id="UROLOGY">
                <h4>Urology</h4>
                <p>
                    Urology focuses on the medical and surgical treatment of urinary tract diseases and male reproductive organs.
                    Our department provides care for conditions such as kidney stones, prostate cancer, urinary incontinence, and erectile dysfunction.
                    We utilize minimally invasive techniques and robotic surgery for precise and effective treatments.
                </p>
            </div>
            <div id="INTERNAL_MEDICINE">
                <h4>Internal Medicine</h4>
                <p>
                    Internal Medicine deals with the prevention, diagnosis, and treatment of adult diseases.
                    Our department offers comprehensive care for chronic conditions such as diabetes, hypertension, and heart disease.
                    We emphasize preventive care and personalized treatment plans to promote long-term health.
                </p>
            </div>
            <div id="GYNECOLOGY_AND_OBSTETRICS">
                <h4>Gynecology & Obstetrics</h4>
                <p>
                    This department focuses on women's reproductive health, pregnancy, and childbirth.
                    We provide a full range of services including prenatal care, labor and delivery, gynecological surgeries, and menopause management.
                    Our team is dedicated to supporting women's health at every stage of life.
                </p>
            </div>
            <div id="WELLNESS_CENTER">
                <h4>Wellness Center</h4>
                <p>
                    The Wellness Center provides services aimed at promoting overall health and well-being.
                    We offer fitness programs, nutritional counseling, stress management workshops, and preventive health screenings.
                    Our goal is to help patients achieve a balanced and healthy lifestyle.
                </p>
            </div>
            <div id="NEUROLOGY">
                <h4>Neurology</h4>
                <p>
                    Neurology is a branch of medicine dealing with disorders of the nervous system.
                    Our department specializes in treating conditions such as epilepsy, stroke, multiple sclerosis, and Parkinson’s disease.
                    We use advanced diagnostic tools like MRI and EEG to provide accurate diagnoses and effective treatments.
                </p>
            </div>
            <div id="RADIOLOGY">
                <h4>Radiology</h4>
                <p>
                    Radiology is the medical discipline that uses medical imaging to diagnose and treat diseases within the bodies of animals and humans.
                    Our department offers a wide range of imaging services including X-rays, CT scans, MRIs, and ultrasounds.
                    Our team of radiologists works closely with other specialists to provide comprehensive care.
                </p>
            </div>
            <div id="SURGERY">
                <h4>Surgery</h4>
                <p>
                    Surgery is a branch of medical practice that treats injuries, diseases, and deformities through operative procedures.
                    Our department offers a wide range of surgical services including general surgery, laparoscopic surgery, and specialized procedures.
                    We are equipped with state-of-the-art operating rooms and a highly skilled surgical team.
                </p>
            </div>
        </div>

        <script>
            // Add event listeners to department links
            document.querySelectorAll('.list-group-item a').forEach(function(link) {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    const department = event.target.getAttribute('data-department');
                    const departmentContent = document.getElementById(department).innerHTML;
                    document.getElementById('department-info').innerHTML = departmentContent;

                    // Remove active class from all list items
                    document.querySelectorAll('.list-group-item').forEach(function(item) {
                        item.classList.remove('active');
                    });

                    // Add active class to the clicked list item
                    event.target.parentElement.classList.add('active');
                });
            });

            // Set default department to Dental Sciences
            document.querySelector('.list-group-item a[data-department="DENTAL_SCIENCES"]').click();
        </script>
    </section>

</body>

</html>