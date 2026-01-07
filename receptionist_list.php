<?php
include_once 'db_connection.php';
include 'admin_navbar.php';

// Fetch data from the receptionist table
$sql = "SELECT * FROM receptionist";
$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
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

    echo "<table>
            <tr>
                <th>Receptionist ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone No</th>
                <th>NIC No</th>
                <th>Date of Birth</th>
                <th>Action</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row["receptId"]) . "</td>
                <td>" . htmlspecialchars($row["name"]) . "</td>
                <td>" . htmlspecialchars($row["email"]) . "</td>
                <td>" . htmlspecialchars($row["address"]) . "</td>
                <td>" . htmlspecialchars($row["phoneNo"]) . "</td>
                <td>" . htmlspecialchars($row["nicNo"]) . "</td>
                <td>" . htmlspecialchars($row["dob"]) . "</td>
                <td><a href='receptionist_edit.php?receptId=" . htmlspecialchars($row["receptId"]) . "'>Edit</a></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No results found</p>";
}

$mysqli->close();
?>