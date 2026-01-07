<?php
include_once 'db_connection.php';
include 'receptionist_navbar.php';

// Fetch all appointments from the `appointment` table and join with `doctors` table to get the speciality
$sql = "SELECT a.appointmentId, a.patientId, a.name, a.doctor, d.speciality, a.date, a.time, a.reason, a.email 
        FROM appointment a
        JOIN doctor d ON a.doc_ID = d.doc_ID";
$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "<style>
            table {
                width: 90%;
                border-collapse: collapse;
                margin: 80px;
                font-size: 14px;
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

    echo "<table>
            <tr>
                <th>Appointment ID</th>
                <th>Patient ID</th>
                <th>Patient Name</th>
                <th>Doctor</th>
                <th>Speciality</th>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
                <th>Email</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row["appointmentId"]) . "</td>
                <td>" . htmlspecialchars($row["patientId"]) . "</td>
                <td>" . htmlspecialchars($row["name"]) . "</td>
                <td>" . htmlspecialchars($row["doctor"]) . "</td>
                <td>" . htmlspecialchars($row["speciality"]) . "</td>
                <td>" . htmlspecialchars($row["date"]) . "</td>
                <td>" . htmlspecialchars($row["time"]) . "</td>
                <td>" . htmlspecialchars($row["reason"]) . "</td>
                <td>" . htmlspecialchars($row["email"]) . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No appointments found</p>";
}

$mysqli->close();
?>