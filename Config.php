<?php
// Config.php: starts the session and connects to the MySQL database.
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "boyner_outdoor";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Read and write Turkish characters correctly
mysqli_set_charset($conn, "utf8mb4");
?>
