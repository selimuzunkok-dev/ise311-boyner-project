<?php
// logout.php: end the session and go back to the login page
require 'config.php';

session_unset();
session_destroy();
mysqli_close($conn);

header('Location: index.php');
exit;
