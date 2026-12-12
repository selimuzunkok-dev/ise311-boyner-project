<?php
// Start the session (the logged-in user and the basket are kept in it)
session_start();

// Database settings (XAMPP defaults). Write your MySQL password into $db_pass if you have one.
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "boyner_outdoor";

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Veritabanı bağlantısı kurulamadı: " . mysqli_connect_error());
}

// Needed for Turkish characters
mysqli_set_charset($conn, "utf8mb4");

// Functions used on every page
require 'includes/functions.php';
