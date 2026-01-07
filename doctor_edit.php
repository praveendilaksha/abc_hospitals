<?php
include 'db_connection.php';
include 'bootstrap.html';

$row = [];
if (isset($_GET['doc_Id'])) {
    $doc_Id = intval($_GET['doc_Id']); // Convert to integer for security

    // Fetch doctor details
    $sql = "SELECT * FROM doctor WHERE doc_Id = $doc_Id";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc(); // Store doctor data
    } else {
        echo "Doctor not found.";
        exit(); // Stop further execution
    }
} else {
    echo "Invalid request. No doctor selected.";
    exit(); // Stop further execution
}
?>

<style>
    body{
       
        background: linear-gradient(to bottom, #0d6efd,rgb(255, 255, 255));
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
    
<?php include 'admin_navbar.php'; ?>

<!-- Edit Form -->
<form action="doctor_update.php" method="post">
    <input type="hidden" name="doc_Id" value="<?= htmlspecialchars($row['doc_Id']) ?>">

    First Name: <input type="text" name="f_name" value="<?= htmlspecialchars($row['f_name']) ?>"><br>
    Last Name: <input type="text" name="l_name" value="<?= htmlspecialchars($row['l_name']) ?>"><br>
    Date of Birth: <input type="date" name="dob" value="<?= htmlspecialchars($row['dob']) ?>"><br>
    Gender: 
    <select name="gender">
        <option value="Male" <?= $row['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $row['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
    </select><br>
    Address: <input type="text" name="address" value="<?= htmlspecialchars($row['address']) ?>"><br>
    Mobile No: <input type="text" name="mobileNo" value="<?= htmlspecialchars($row['mobileNo']) ?>"><br>
    Email: <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>"><br>
    Category: <input type="text" name="category" value="<?= htmlspecialchars($row['category']) ?>"><br>
    Speciality: <input type="text" name="speciality" value="<?= htmlspecialchars($row['speciality']) ?>"><br>
    SLMC Reg No: <input type="text" name="slmcRegNo" value="<?= htmlspecialchars($row['slmcRegNo']) ?>"><br>
    NIC No: <input type="text" name="nicNo" value="<?= htmlspecialchars($row['nicNo']) ?>"><br>

    <button type="submit">Update</button>
</form>

<!-- Delete Button -->
<form action="doctor_delete.php" method="post" onsubmit="return confirm('Are you sure you want to delete this doctor?');">
    <input type="hidden" name="doc_Id" value="<?= htmlspecialchars($row['doc_Id']) ?>">
    <button type="submit" class="delete-button">Delete</button>
</form>


</body>