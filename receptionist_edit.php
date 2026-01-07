<?php
include 'db_connection.php';
include 'bootstrap.html';

$row = [];
// Check if receptId is provided in URL
if (isset($_GET['receptId'])) {
    $receptId = intval($_GET['receptId']); // Convert to integer for security

    // Fetch receptionist details
    $sql = "SELECT * FROM receptionist WHERE receptId = $receptId";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc(); // Store receptionist data
    } else {
        echo "Receptionist not found.";
        exit(); // Stop further execution
    }
} else {
    echo "Invalid request. No receptionist selected.";
    exit(); // Stop further execution
}
?>

<style>
    body {
        background: linear-gradient(to bottom, #0d6efd, rgb(255, 255, 255));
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
    <form action="receptionist_update.php" method="post">
        <input type="hidden" name="receptId" value="<?= htmlspecialchars($row['receptId']) ?>">

        Name: <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>"><br>
        Email: <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>"><br>
        Address: <input type="text" name="address" value="<?= htmlspecialchars($row['address']) ?>"><br>
        Phone No: <input type="text" name="phoneNo" value="<?= htmlspecialchars($row['phoneNo']) ?>"><br>
        NIC No: <input type="text" name="nicNo" value="<?= htmlspecialchars($row['nicNo']) ?>"><br>
        Date of Birth: <input type="date" name="dob" value="<?= htmlspecialchars($row['dob']) ?>"><br>

        <button type="submit">Update</button>
    </form>

    <!-- Delete Button -->
    <form action="receptionist_delete.php" method="post" onsubmit="return confirm('Are you sure you want to delete this receptionist?');">
        <input type="hidden" name="receptId" value="<?= htmlspecialchars($row['receptId']) ?>">
        <button type="submit" class="delete-button">Delete</button>
    </form>
</body>