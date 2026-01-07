
<?php
include_once 'db_connection.php';
include 'admin_navbar.php';


$sql = "SELECT * FROM doctor";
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
                <th>Doctor ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Address</th>
                <th>Mobile No</th>
                <th>Email</th>
                <th>Category</th>
                <th>Speciality</th>
                <th>SLMC Reg No</th>
                <th>NIC No</th>
                <th>Action</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row["doc_Id"]) . "</td>
                <td>" . htmlspecialchars($row["f_name"]) . "</td>
                <td>" . htmlspecialchars($row["l_name"]) . "</td>
                <td>" . htmlspecialchars($row["dob"]) . "</td>
                <td>" . htmlspecialchars($row["gender"]) . "</td>
                <td>" . htmlspecialchars($row["address"]) . "</td>
                <td>" . htmlspecialchars($row["mobileNo"]) . "</td>
                <td>" . htmlspecialchars($row["email"]) . "</td>
                <td>" . htmlspecialchars($row["category"]) . "</td>
                <td>" . htmlspecialchars($row["speciality"]) . "</td>
                <td>" . htmlspecialchars($row["slmcRegNo"]) . "</td>
                <td>" . htmlspecialchars($row["nicNo"]) . "</td>
                <td><a href='doctor_edit.php?doc_Id=" . htmlspecialchars($row["doc_Id"]) . "'>Edit</a></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No results found</p>";
}

$mysqli->close();
?>
