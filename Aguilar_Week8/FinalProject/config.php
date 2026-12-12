<?php
declare(strict_types=1);

if ($_SERVER['HTTP_HOST'] === 'localhost') {
    // Local XAMPP database
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'cs2623_final';

} else {
    // Apollo database
    $host = 'localhost';
    $username = 'user1241';
    $password = 'bPCEfprpjy';
    $dbname = 'user1241_db';
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Database connection failed. Please try again later.');
}