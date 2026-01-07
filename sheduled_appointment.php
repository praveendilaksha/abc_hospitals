<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduled Appointments</title>
    <?php include 'bootstrap.html'; ?>
</head>

<body>
    <div class="container my-5">
        <h2 class="text-muted mb-3">Scheduled <span class="text-secondary">Appointments</span></h2>
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center bg-light">
                <thead class="table-secondary">
                    <tr>
                        <th>Patient ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Mobile No</th>
                        <th>NIC</th>
                        <th>DOB</th>
                        <th>Reason</th>
                        <th>Scheduled Date</th>
                        <th>Scheduled Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>001</td>
                        <td>John Doe</td>
                        <td>Colombo</td>
                        <td>0712345678</td>
                        <td>123456789V</td>
                        <td>1985-05-12</td>
                        <td>Check-up</td>
                        <td>2025-01-25</td>
                        <td>10:00 AM</td>
                        <td>Pending</td>
                    </tr>
                    <tr>
                        <td>002</td>
                        <td>Jane Smith</td>
                        <td>Kandy</td>
                        <td>0779876543</td>
                        <td>987654321V</td>
                        <td>1990-07-18</td>
                        <td>Consultation</td>
                        <td>2025-01-26</td>
                        <td>2:00 PM</td>
                        <td>Confirmed</td>
                    </tr>
                    <tr>
                        <td>003</td>
                        <td>Adam White</td>
                        <td>Galle</td>
                        <td>0765432187</td>
                        <td>543216789V</td>
                        <td>1988-03-21</td>
                        <td>Follow-up</td>
                        <td>2025-01-27</td>
                        <td>11:30 AM</td>
                        <td>Pending</td>
                    </tr>
                    <!-- Add more rows as needed -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
