<?php

$server = "localhost";
$username = "root";
$password = "";
$db_name = "db_abcvirtual";

$mysqli = new mysqli($server, $username, $password, $db_name);

if ($mysqli->connect_error) {
    error_log("Database connection failed: " . $mysqli->connect_error);
    die("Sorry, we are experiencing technical difficulties. Please try again later.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doc_Id = $_POST['doc_Id'];

    // Delete query
    $sql = "DELETE FROM doctor WHERE doc_Id = $doc_Id";

    if ($mysqli->query($sql) === TRUE) {
        echo "<script>alert('Record deleted successfully!');</script>";
        echo "<script>window.location.href='doctor_list.php';</script>";
    } else {
        echo "Error deleting record: " . $mysqli->error;
    }
}

$mysqli->close();
?>
