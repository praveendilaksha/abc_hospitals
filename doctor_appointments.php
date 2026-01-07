<?php
// Start the session
session_start();

// Include database connection and navbar
include_once 'db_connection.php';
include 'doctor_navbar.php';

// Check if the doctor is logged in
if (!isset($_SESSION['email'])) {
    // Redirect to the login page if the doctor is not logged in
    echo "You are not logged in";
    exit();
}

// Get the logged-in doctor's email from the session
$email = $_SESSION['email'];

// Fetch doctor ID from the doctor table using the email
$doctorQuery = "SELECT doc_Id FROM doctor WHERE email = ?";
$stmt = $mysqli->prepare($doctorQuery);
$stmt->bind_param("s", $email); // Use the email to fetch the doctor's ID
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
    $doc_Id = $doctor['doc_Id']; // Assign the fetched doctor ID to $doc_Id
} else {
    echo "<p>Error: Doctor not found.</p>";
    exit();
}
$stmt->close();

// Fetch appointments for the logged-in doctor using the doctor's ID
$sql = "SELECT * FROM appointment WHERE doc_Id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $doc_Id); // Use the fetched doctor ID
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Add CSS for the table
    echo "<style>
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 100px 0;
                font-size: 10px;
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
            a {
                text-decoration: none;
                color: #007BFF;
                font-weight: bold;
            }
            a:hover {
                color: #0056b3;
            }
          </style>";

    // Start the table
    echo "<table>
            <tr>
                <th>Appointment ID</th>
                <th>Patient ID</th>
                <th>Patient Name</th>
                <th>Email</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
                
            </tr>";

    // Loop through the results and display each appointment
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row["appointmentId"]) . "</td>
                <td>" . htmlspecialchars($row["patientId"]) . "</td>
                <td>" . htmlspecialchars($row["name"]) . "</td>
                <td>" . htmlspecialchars($row["email"]) . "</td>
                <td>" . htmlspecialchars($row["doctor"]) . "</td>
                <td>" . htmlspecialchars($row["date"]) . "</td>
                <td>" . htmlspecialchars($row["time"]) . "</td>
                <td>" . htmlspecialchars($row["reason"]) . "</td>
               
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No appointments found for this doctor.</p>";
}

// Close the database connection
$stmt->close();
$mysqli->close();
?>