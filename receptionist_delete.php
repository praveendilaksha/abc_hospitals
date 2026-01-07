<?php
$server = "localhost";
$username = "root";
$password = "";
$db_name = "db_abcvirtual";

// Create a connection to the database
$mysqli = new mysqli($server, $username, $password, $db_name);

// Check for connection errors
if ($mysqli->connect_error) {
    error_log("Database connection failed: " . $mysqli->connect_error);
    die("Sorry, we are experiencing technical difficulties. Please try again later.");
}

// Handle the deletion of a receptionist
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $receptId = $_POST['receptId']; // Get the receptionist ID from the form

    // Delete query for the receptionist table
    $sql = "DELETE FROM receptionist WHERE receptId = $receptId";

    // Execute the delete query
    if ($mysqli->query($sql) === TRUE) {
        echo "<script>alert('Receptionist deleted successfully!');</script>";
        echo "<script>window.location.href='receptionist_list.php';</script>"; // Redirect to the receptionist list page
    } else {
        echo "Error deleting record: " . $mysqli->error;
    }
}

// Close the database connection
$mysqli->close();
?>