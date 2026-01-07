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

?>