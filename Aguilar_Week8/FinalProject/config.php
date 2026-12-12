<?php
declare(strict_types=1);

// Custom exception class
class TaskException extends RuntimeException
{
    public function __construct(
        string $msg,
        int $code = 0,
        ?Throwable $prev = null
    ) {
        parent::__construct($msg, $code, $prev);
    }
}
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=cs2623_final;charset=utf8mb4",
        "root",
        ""
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Unable to connect to the database. Please try again later.");
}