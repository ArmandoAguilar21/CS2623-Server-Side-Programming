<?php
declare(strict_types=1);

require_once "auth_check.php";
require_once "config.php";

$error = "";
$task = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $taskId = filter_input(INPUT_POST, "task_id", FILTER_VALIDATE_INT);
} else {
    $taskId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
}

if (!$taskId || $taskId < 1) {
    header("Location: dashboard.php");
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT id, title
        FROM tasks
        WHERE id = :id AND user_id = :user_id
    ");

    $stmt->execute([
        ":id" => $taskId,
        ":user_id" => $_SESSION["user_id"]
    ]);

    $task = $stmt->fetch();

    if (!$task) {
        header("Location: dashboard.php");
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $stmt = $pdo->prepare("
            DELETE FROM tasks
            WHERE id = :id AND user_id = :user_id
        ");

        $stmt->execute([
            ":id" => $taskId,
            ":user_id" => $_SESSION["user_id"]
        ]);

        if ($stmt->rowCount() === 1) {
            header("Location: dashboard.php");
            exit;
        }

        error_log("Task delete failed or unauthorized attempt.");
        $error = "Unable to delete this task.";

    }

} catch (PDOException $e) {
    error_log("Task delete error: " . $e->getMessage());
    $error = "Unable to delete this task. Please try again.";
}
// Set the timezone for displaying dates
$timezone = new DateTimeZone(timezone: "America/Chicago");
require_once "includes/header.php";
?>

<div class="container">

    <h2>Delete Task</h2>

    <?php if ($error !== "") { ?>
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <p>Are you sure you want to delete this task?</p>

    <?php if ($task) { ?>

        <h3>
            <?php echo htmlspecialchars($task["title"], ENT_QUOTES, 'UTF-8'); ?>
        </h3>

        <form method="post" action="task_delete.php">
            <input type="hidden" name="task_id" value="<?php echo (int)$taskId; ?>">

            <button type="submit">Yes, Delete Task</button>
            <a href="dashboard.php">Cancel</a>
        </form>

    <?php } ?>

</div>

<?php require_once "includes/footer.php"; ?>
