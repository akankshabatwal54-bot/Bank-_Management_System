<?php
include 'config/config.php';

// Check if user is logged in
requireLogin();

// Destroy session
session_destroy();

// Redirect to home page
header("Location: index.php");
exit();
?>
