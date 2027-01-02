<?php
// Config.php: starts the session and connects to the MySQL database.
session_start();

// Every value sent to the pages must be a text: an address like ?search[]=a is ignored
foreach ($_GET as $name => $value) {
    if (is_array($value)) {
        unset($_GET[$name]);
    }
}
foreach ($_POST as $name => $value) {
    if (is_array($value)) {
        unset($_POST[$name]);
    }
}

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
