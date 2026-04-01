<?php

$host = "localhost";
$username = "root";
$password = ""; // change if needed
$database = "business_rating_system";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset
mysqli_set_charset($conn, "utf8");

?>