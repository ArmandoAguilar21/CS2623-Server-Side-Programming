<?php
declare(strict_types=1);

if ($_SERVER['HTTP_HOST'] === 'localhost') {

    $host = 'localhost';
    $username = 'root';
    $password = '';

} else {

    $host = 'localhost';
    $username = 'YourUsername';
    $password = 'YourPassword';

}

$dbname = 'cs2623_final';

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