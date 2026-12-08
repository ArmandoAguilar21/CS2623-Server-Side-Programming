<?php
declare(strict_types=1);

// ── Custom Exception ─────────────────────────────────────────────

class DatabaseException extends RuntimeException
{
    public function __construct(
        string $message,
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}

// ── Initialize Variables ─────────────────────────────────────────

$pdo = null;
$stmt = null;
$rows = [];
$data = "";
$count = 0;

$dbErrorMessage = "";
$fileErrorMessage = "";

// ── PDO Connection ───────────────────────────────────────────────

try {

    $pdo = new PDO(
        "mysql:host=localhost;dbname=testdb;charset=utf8mb4",
        "root",
        ""
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("DB connection failed: " . $e->getMessage());

    $dbErrorMessage = "A database error occurred. Please try again.";

    try {
        throw new DatabaseException("Database unavailable", 503, $e);
    } catch (DatabaseException $dbError) {
        error_log("Custom exception: " . $dbError->getMessage());
    }
}

// ── Query with try/catch/finally ──────────────────────────────────

try {

    if ($pdo === null) {
        throw new RuntimeException("No database connection.");
    }

    $stmt = $pdo->prepare(
        "SELECT id, name FROM users WHERE active = :active"
    );

    $stmt->execute(["active" => 1]);

    $rows = $stmt->fetchAll();

} catch (PDOException | RuntimeException $e) {

    error_log("Query error: " . $e->getMessage());

    $dbErrorMessage = "A database error occurred. Please try again.";

    $rows = [];

} finally {

    // Cleanup
    $stmt = null;
}

// ── File Read with try/catch/finally ──────────────────────────────

$handle = false;

try {

    $handle = fopen("data.txt", "r");

    if ($handle === false) {
        throw new RuntimeException("Cannot open file.");
    }

    $data = fread($handle, 4096);

    if ($data === false) {
        throw new RuntimeException("Cannot read file.");
    }

} catch (RuntimeException $e) {

    error_log("File error: " . $e->getMessage());

    $fileErrorMessage =
        "The requested resource is temporarily unavailable.";

    $data = "";

} finally {

    // Guaranteed file cleanup
    if ($handle !== false) {
        fclose($handle);
    }
}

// ── Nullsafe Operator (PHP 8) ─────────────────────────────────────

try {

    $result = $pdo?->query("SELECT id, name FROM users");

    $firstUser = $result?->fetch() ?? null;

} catch (PDOException $e) {

    error_log("Count query error: " . $e->getMessage());

    $dbErrorMessage = "A database error occurred. Please try again.";

    $count = 0;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Error Handling - Exercise 20</title>
</head>
<h2>Current Date and Time</h2>

<p>
    <?php
    $now = new DateTime(
        "now",
        new DateTimeZone("America/Chicago")
    );

    echo htmlspecialchars(
        $now->format("Y-m-d H:i:s T"),
        ENT_QUOTES,
        "UTF-8"
    );
    ?>
</p>

<body>

    <h2>PHP Error Handling Demonstration</h2>

    <!-- Database Error Message -->

    <?php if ($dbErrorMessage !== ""): ?>
        <p>
            <?= htmlspecialchars($dbErrorMessage, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <!-- File Error Message -->

    <?php if ($fileErrorMessage !== ""): ?>
        <p>
            <?= htmlspecialchars($fileErrorMessage, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <h2>Database Results</h2>

    <p>Total Users: <?= htmlspecialchars((string)$count, ENT_QUOTES, "UTF-8") ?></p>

    <table border="1" cellpadding="8">

        <tr>
            <th>ID</th>
            <th>Name</th>
        </tr>

        <?php foreach ($rows as $row): ?>

            <tr>
                <td>
                    <?= htmlspecialchars((string)$row["id"], ENT_QUOTES, "UTF-8") ?>
                </td>

                <td>
                    <?= htmlspecialchars((string)$row["name"], ENT_QUOTES, "UTF-8") ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

    <h2>File Contents</h2>

    <p>
        <?= htmlspecialchars($data, ENT_QUOTES, "UTF-8") ?>
    </p>

</body>
</html>
