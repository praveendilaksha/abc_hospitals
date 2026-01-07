<?php
include 'db_connection.php';
include 'bootstrap.html';
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: patient_sign_in.php");
    exit();
}

// Get the logged-in user's email
$email = $_SESSION['email'];

// Fetch patient details
$sql = "SELECT * FROM patient WHERE email = '$email'";
$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc(); // Store patient data
} else {
    echo "Patient not found.";
    exit(); // Stop further execution
}
?>

<style>
    body {
            font-family: Arial, sans-serif;
            /* background: linear-gradient(to right, rgb(122, 122, 122),rgb(0, 153, 255)); */
            background-image: url('images/background-photo.jpg');
            background-size: cover;
            background-position: center;
        }
    form {
        max-width: 500px;
        margin: 80px auto;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 10px;
        background-color: #f9f9f9;
        box-shadow: 2px 2px 12px rgba(0, 0, 0, 0.1);
    }
    input, select {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        width: 100%;
        padding: 10px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background-color: #218838;
    }
    .delete-button {
        background-color: red;
    }
    .delete-button:hover {
        background-color: darkred;
    }
</style>

<body>
    
<?php include 'patient_navbar.php'; ?>

<!-- Edit Form -->
<form action="patient_update.php" method="post">
    <input type="hidden" name="email" value="<?= htmlspecialchars($row['email']) ?>">

    Name: <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>"><br>
    Address: <input type="text" name="address" value="<?= htmlspecialchars($row['address']) ?>"><br>
    Phone No: <input type="text" name="phoneNo" value="<?= htmlspecialchars($row['phoneNo']) ?>"><br>
    NIC No: <input type="text" name="nicNo" value="<?= htmlspecialchars($row['nicNo']) ?>"><br>
    Date of Birth: <input type="date" name="dob" value="<?= htmlspecialchars($row['dob']) ?>"><br>

    <button type="submit">Update</button>
</form>

<!-- Delete Button -->
<form action="patient_delete.php" method="post" onsubmit="return confirm('Are you sure you want to delete your account?');">
    <input type="hidden" name="email" value="<?= htmlspecialchars($row['email']) ?>">
    <button type="submit" class="delete-button">Delete Account</button>
</form>

</body>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $new_name = $_POST['name']; 
    $address = $_POST['address'];
    $phoneNo = $_POST['phoneNo'];
    $nicNo = $_POST['nicNo'];
    $dob = $_POST['dob'];

    // Start transaction to ensure both updates succeed together
    $mysqli->begin_transaction();

    try {
        // Get current name of the patient before updating
        $stmt = $mysqli->prepare("SELECT name FROM patient WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $current_patient = $result->fetch_assoc();
        $old_name = $current_patient['name'];
        $stmt->close();

        // Update patient details
        $sql = "UPDATE patient SET 
            name = ?, 
            address = ?, 
            phoneNo = ?, 
            nicNo = ?, 
            dob = ? 
            WHERE email = ?";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssisss", $new_name, $address, $phoneNo, $nicNo, $dob, $email);
        $stmt->execute();
        $stmt->close();

        // Update appointment table with new name if it changed
        if ($new_name !== $old_name) {
            $sql = "UPDATE appointment SET name = ? WHERE name = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("ss", $new_name, $old_name);
            $stmt->execute();
            $stmt->close();
        }

        // Commit transaction
        $mysqli->commit();
        
        echo "<script>alert('Record updated successfully!');</script>";
        echo "<script>window.location.href='patient_my_account.php';</script>";

    } catch (Exception $e) {
        // Rollback transaction if any query fails
        $mysqli->rollback();
        echo "Error updating record: " . $e->getMessage();
    }

    $mysqli->close();
}
?>