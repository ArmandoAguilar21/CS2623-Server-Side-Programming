<?php
declare(strict_types=1);
// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if the user is already logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}