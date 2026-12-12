<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION["user_id"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Manager</title>

    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>

<header>
    <h1>My Task Manager</h1>

    <nav>
        <?php if ($isLoggedIn) { ?>

            <a href="dashboard.php">Dashboard</a>
            <a href="task_add.php">Add Task</a>
            <a href="logout.php">Logout</a>

        <?php } else { ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php } ?>
    </nav>
</header>
