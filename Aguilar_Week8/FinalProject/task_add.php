<?php
declare(strict_types=1);

require_once "auth_check.php";
require_once "config.php";

$errors = [];
// Initialize form fields with default values
$title = "";
$description = "";
$category_id = "";
$priority = "medium";
$status = "pending";
$due_date = "";
// Load categories from the database
try {
    $categoryStmt = $pdo->prepare("
        SELECT id, name
        FROM categories
        ORDER BY name
    ");
    $categoryStmt->execute();
    $categories = $categoryStmt->fetchAll();
    $categoryStmt->closeCursor();

} catch (PDOException $e) {
    error_log("Category loading error: " . $e->getMessage());
    $categories = [];
    $errors[] = "Unable to load categories.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim(filter_input(INPUT_POST, "title", FILTER_UNSAFE_RAW) ?? "");
    $description = trim(filter_input(INPUT_POST, "description", FILTER_UNSAFE_RAW) ?? "");
    $category_id = filter_input(INPUT_POST, "category_id", FILTER_UNSAFE_RAW) ?? "";
    $priority = filter_input(INPUT_POST, "priority", FILTER_UNSAFE_RAW) ?? "";
    $status = filter_input(INPUT_POST, "status", FILTER_UNSAFE_RAW) ?? "";
    $due_date = filter_input(INPUT_POST, "due_date", FILTER_UNSAFE_RAW) ?? "";

    if (strlen($title) < 1 || strlen($title) > 200) {
        $errors[] = "Title must be between 1 and 200 characters.";
    }

    if (!in_array($priority, ["low", "medium", "high"], true)) {
        $errors[] = "Please select a valid priority.";
    }

    if (!in_array($status, ["pending", "in_progress", "done"], true)) {
        $errors[] = "Please select a valid status.";
    }

    $categoryValue = null;

    if ($category_id !== "") {
        if (filter_var($category_id, FILTER_VALIDATE_INT) === false) {
            $errors[] = "Please select a valid category.";
        } else {
            $categoryValue = (int)$category_id;

            // PHP 8-compatible arrow function checks whether the category exists.
            $matchingCategories = array_filter(
                $categories,
                fn($category) => (int)$category["id"] === $categoryValue
            );

            if ($matchingCategories === []) {
                $errors[] = "Please select a valid category.";
            }
        }
    }

    $dateValue = null;

    if ($due_date !== "") {
        $dateObject = DateTime::createFromFormat(
            "!Y-m-d",
            $due_date,
            new DateTimeZone(timezone: "America/Chicago")
        );

        if (!$dateObject || $dateObject->format("Y-m-d") !== $due_date) {
            $errors[] = "Please enter a valid due date.";
        } else {
            $dateValue = $due_date;
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO tasks
                (user_id, category_id, title, description, priority, status,
                 due_date, created_at, updated_at)
                VALUES
                (:user_id, :category_id, :title, :description, :priority, :status,
                 :due_date, NOW(), NOW())
            ");

            $stmt->execute([
                ":user_id" => $_SESSION["user_id"],
                ":category_id" => $categoryValue,
                ":title" => $title,
                ":description" => $description,
                ":priority" => $priority,
                ":status" => $status,
                ":due_date" => $dateValue
            ]);

            header("Location: dashboard.php");
            exit;

        } catch (PDOException $e) {
            error_log("Task insert error: " . $e->getMessage());
            $errors[] = "Unable to save your task. Please try again.";
        }
    }
}
// Set the timezone for displaying due dates
$timezone = new DateTimeZone(timezone: "America/Chicago");
require_once "includes/header.php";
?>

<div class="container">

    <h2>Add New Task</h2>

    <?php foreach ($errors as $error) { ?>
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <form method="post" action="task_add.php">

        <label>Task Title</label>
        <input type="text" name="title"
               maxlength="200"
               value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"
               required>

        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea>

        <label>Category</label>
        <select name="category_id">
            <option value="">No Category</option>

            <?php foreach ($categories as $category) { ?>
                <option value="<?php echo (int)$category["id"]; ?>"
                    <?php echo (string)$category_id === (string)$category["id"] ? "selected" : ""; ?>>
                    <?php echo htmlspecialchars($category["name"], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php } ?>

        </select>

        <label>Priority</label>
        <select name="priority">
            <option value="low" <?php echo $priority === "low" ? "selected" : ""; ?>>Low</option>
            <option value="medium" <?php echo $priority === "medium" ? "selected" : ""; ?>>Medium</option>
            <option value="high" <?php echo $priority === "high" ? "selected" : ""; ?>>High</option>
        </select>

        <label>Status</label>
        <select name="status">
            <option value="pending" <?php echo $status === "pending" ? "selected" : ""; ?>>Pending</option>
            <option value="in_progress" <?php echo $status === "in_progress" ? "selected" : ""; ?>>In Progress</option>
            <option value="done" <?php echo $status === "done" ? "selected" : ""; ?>>Done</option>
        </select>

        <label>Due Date</label>
        <input type="date" name="due_date"
               value="<?php echo htmlspecialchars($due_date, ENT_QUOTES, 'UTF-8'); ?>">

        <button type="submit">Save Task</button>
        <a href="dashboard.php">Cancel</a>

    </form>

</div>

<?php require_once "includes/footer.php"; ?>
