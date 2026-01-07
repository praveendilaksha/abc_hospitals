<?php
include_once 'db_connection.php';
include 'patient_navbar.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Start the session only if it's not already active
}

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    // Redirect to login page if not logged in
    header("Location: patient_sign_in.php");
    exit();
}

$email = $_SESSION['email']; // Get the patient email from the session

// Fetch patient ID from the correct table
$patientQuery = "SELECT patientId FROM patient WHERE email = ?";
$stmt = $mysqli->prepare($patientQuery);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $patient = $result->fetch_assoc();
    $patientId = $patient['patientId'];
} else {
    echo "<p>Error: Patient not found.</p>";
    exit();
}
$stmt->close();

// Fetch appointments for the current patient and join with the doctors table to get the speciality
$sql = "SELECT a.doctor, a.date, a.time, a.reason, d.speciality 
        FROM appointment a
        JOIN doctor d ON a.doc_Id = d.doc_Id 
        WHERE a.patientId = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $patientId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<style>
            h2 {
                margin: 60px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 50px ;
                font-size: 16px;
                text-align: left;
            }
            th, td {
                padding: 12px;
                border: 1px solid #ddd;
            }
            th {
                background-color: #4CAF50;
                color: white;
            }
            tr:nth-child(even) {
                background-color: #f2f2f2;
            }
            tr:hover {
                background-color: #ddd;
            }
          </style>";
    echo "<h2>My Appointments</h2>";
    echo "<table>
            <tr>
                <th>Doctor</th>
                <th>Speciality</th>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row["doctor"]) . "</td>
                <td>" . htmlspecialchars($row["speciality"]) . "</td>
                <td>" . htmlspecialchars($row["date"]) . "</td>
                <td>" . htmlspecialchars($row["time"]) . "</td>
                <td>" . htmlspecialchars($row["reason"]) . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No appointments found.</p>";
}

$stmt->close();
$mysqli->close();
?>