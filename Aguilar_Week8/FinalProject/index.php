<?php
declare(strict_types=1);

// Start the session
session_start();
// Check if the user is already logged in
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}
// If the user is not logged in, redirect to the login page
header("Location: login.php");
exit;