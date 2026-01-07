<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    <?php include 'bootstrap.html'; ?>
</head>

<body>
    <div class="container-fluid-md-sm" style="margin-top: 140px; margin-bottom: 120px;">
        <div class="row" style="padding-bottom: 50px; padding-top: 50px; background: linear-gradient(to top, white, #004aad);">
            <div class=" col-6 d-flex justify-content-center align-items-center">
                <div class="display-6 text-center font-weight-bold" style="color:rgb(0, 29, 67);">
                    <strong>Find your Doctor. <br> Make the Appointment</strong>
                </div>
            </div>

            <?php
            session_start(); // Start the session to access session variables
            include_once 'db_connection.php';

            if (!isset($_SESSION['email'])) {
                die("Session email not set. Please log in again.");
            }
            

            $mysqli->query("SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED;");

            // Fetch patient details from the session
            $email = $_SESSION['email']; 
            $patientQuery = "SELECT patientId, name FROM patient WHERE email = ?";
            $stmt = $mysqli->prepare($patientQuery);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $patientResult = $stmt->get_result();

            if ($patientResult->num_rows > 0) {
                $patientRow = $patientResult->fetch_assoc();
                $patientId = $patientRow['patientId'];
                $patientName = $patientRow['name'];
            } else {
                //Redirect to login if patient not found
                header("Location: patient_sign_in.php");
                exit();
            }

            // Fetch doctor details
            $sql = "SELECT CONCAT(f_name, ' ', l_name) AS doctor, speciality FROM doctor";
            $result = $mysqli->query($sql);

            $doctors = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $doctors[] = $row;
                }
            }
            ?>

            <script>
                const doctorData = <?php echo json_encode($doctors); ?>;

                function updateSpeciality() {
                    const doctorName = document.getElementById('doctor').value;
                    const specialityField = document.getElementById('speciality');

                    // Clear previous options
                    specialityField.innerHTML = '<option value="" selected disabled>Select Specialization</option>';

                    const selectedDoctor = doctorData.find(doc => doc.doctor === doctorName);
                    if (selectedDoctor) {
                        let option = document.createElement('option');
                        option.value = selectedDoctor.speciality;
                        option.textContent = selectedDoctor.speciality;
                        specialityField.appendChild(option);
                        specialityField.value = selectedDoctor.speciality; // Auto-select the option
                    }
                }

                // Attach the event listener to the doctor dropdown
                document.getElementById('doctor').addEventListener('change', updateSpeciality);

                // Trigger the updateSpeciality function on page load if a doctor is already selected
                document.addEventListener('DOMContentLoaded', function() {
                    const doctorField = document.getElementById('doctor');
                    if (doctorField.value) {
                        updateSpeciality();
                    }
                });
            </script>

            <div class="right-side container-fluid-md-sm col-4 p-5">
                <form action="appointments_dbconnect.php" method="POST">
                    <!-- Hidden fields for patient information -->
                    <input type="hidden" name="patientId" value="<?php echo htmlspecialchars($patientId); ?>">
                    <input type="hidden" name="name" value="<?php echo htmlspecialchars($patientName); ?>">
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">

                    <div class="mb-3">
                        <select class="form-select" id="doctor" name="doctor" required onchange="updateSpeciality()">
                            <option value="" selected disabled>Select Doctor</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo htmlspecialchars($doctor['doctor']); ?>">
                                    <?php echo htmlspecialchars($doctor['doctor']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <select class="form-select" id="speciality" name="speciality">
                            <option value="" selected disabled>Select Specialization</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Reason" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Book Appointment</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>