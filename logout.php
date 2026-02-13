<?php
session_start();

// Destroy the session to log out the user
session_unset();
session_destroy();

// Redirect to the home page or login page
header("Location: login/login.php");  // Adjust to your home page path if different
exit();
?>