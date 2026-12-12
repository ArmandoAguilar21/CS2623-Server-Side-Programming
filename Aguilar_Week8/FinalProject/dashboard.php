<?php
declare(strict_types=1);

require_once "auth_check.php";
require_once "config.php";
// Get the username from the session, defaulting to "User" if not set
$username = $_SESSION["username"] ?? "User";
// Get filter parameters from the query string
$status = filter_input(INPUT_GET, "status", FILTER_UNSAFE_RAW) ?? "";
$priority = filter_input(INPUT_GET, "priority", FILTER_UNSAFE_RAW) ?? "";
$search = trim(filter_input(INPUT_GET, "search", FILTER_UNSAFE_RAW) ?? "");
// Validate the status and priority values
if (!in_array($status, ["", "pending", "in_progress", "done"], true)) {
    $status = "";
}

if (!in_array($priority, ["", "low", "medium", "high"], true)) {
    $priority = "";
}

if (strlen($search) > 100) {
    $search = substr($search, 0, 100);
}
// Initialize an empty array for tasks 
try {
    $sql = "
        SELECT tasks.*, categories.name AS category_name
        FROM tasks
        LEFT JOIN categories ON tasks.category_id = categories.id
        WHERE tasks.user_id = :user_id
    ";

    $params = [
        ":user_id" => $_SESSION["user_id"]
    ];

    if ($status !== "") {
        $sql .= " AND tasks.status = :status";
        $params[":status"] = $status;
    }

    if ($priority !== "") {
        $sql .= " AND tasks.priority = :priority";
        $params[":priority"] = $priority;
    }

    if (strlen($search) > 0) {
        // Escape special characters for SQL LIKE query
        if (str_contains($search, "%") || str_contains($search, "_") || str_contains($search, "!")) {
            $search = strtr($search, ["!" => "!!", "%" => "!%", "_" => "!_"]);
        }

        $sql .= " AND tasks.title LIKE :search ESCAPE '!'";
        $params[":search"] = "%" . $search . "%";
    }

    $sql .= " ORDER BY tasks.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $tasks = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $tasks = [];
    $error = "Unable to load your tasks.";
}
// Set the timezone for displaying due dates
$timezone = new DateTimeZone(timezone: "America/Chicago");
$current_date = new DateTime("now", $timezone);
// Include the header template
require_once "includes/header.php";
?>

<div class="container">

    <h2>Welcome, <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>!</h2>
    
     <?=  htmlspecialchars($current_date->format('Y-m-d H:i:s'), ENT_QUOTES, 'UTF-8') ?>

    <h3>Your Tasks (<?php echo count($tasks); ?>)</h3>

    <?php if (isset($error)) { ?>
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <p>
        <a class="btn" href="task_add.php">Add New Task</a>
    </p>

    <h3>Search and Filter Tasks</h3>

    <form method="get" action="dashboard.php" class="filters">

        <div>
            <label>Search Title</label>
            <input type="text" name="search"
                   value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div>
            <label>Status</label>
            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" <?php echo $status === "pending" ? "selected" : ""; ?>>Pending</option>
                <option value="in_progress" <?php echo $status === "in_progress" ? "selected" : ""; ?>>In Progress</option>
                <option value="done" <?php echo $status === "done" ? "selected" : ""; ?>>Done</option>
            </select>
        </div>

        <div>
            <label>Priority</label>
            <select name="priority">
                <option value="">All Priorities</option>
                <option value="low" <?php echo $priority === "low" ? "selected" : ""; ?>>Low</option>
                <option value="medium" <?php echo $priority === "medium" ? "selected" : ""; ?>>Medium</option>
                <option value="high" <?php echo $priority === "high" ? "selected" : ""; ?>>High</option>
            </select>
        </div>

        <div>
            <button type="submit">Apply Filters</button>
            <a href="dashboard.php">Clear</a>
        </div>

    </form>

    <?php if (empty($tasks)) { ?>

        <p>You do not have any tasks to display.</p>

    <?php } else { ?>

        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($tasks as $task) { ?>

                <?php
                $isOverdue = false;

                if (!empty($task["due_date"]) && $task["status"] !== "done") {
                    $dueDate = new DateTime($task["due_date"], $timezone);
                    $today = new DateTime("today", $timezone);
                    $isOverdue = $dueDate < $today;
                }
                ?>

                <tr class="<?php echo $isOverdue ? 'overdue' : ''; ?>">

                    <td>
                        <?php echo htmlspecialchars($task["title"], ENT_QUOTES, 'UTF-8'); ?>
                        <?php if ($isOverdue) { ?>
                            <strong>(Overdue)</strong>
                        <?php } ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($task["category_name"] ?? "None", ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars(ucfirst($task["priority"]), ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <?php
                    $statusLabel = match ($task["status"]) {
                        "pending" => "Pending",
                        "in_progress" => "In Progress",
                        "done" => "Done",
                        default => "Unknown"
                    };
                    ?>
                    <td class="<?php echo htmlspecialchars($task["status"], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8'); ?>
                    </td>

                    <td>
                        <?php
                        if (!empty($task["due_date"])) {
                            $displayDate = new DateTime($task["due_date"], $timezone);
                            echo htmlspecialchars($displayDate->format("m/d/Y"), ENT_QUOTES, 'UTF-8');
                        } else {
                            echo "No due date";
                        }
                        ?>
                    </td>

                    <td>
                        <a href="task_edit.php?id=<?php echo (int)$task["id"]; ?>">Edit</a>
                        |
                        <a href="task_delete.php?id=<?php echo (int)$task["id"]; ?>">Delete</a>
                    </td>

                </tr>

            <?php } ?>

            </tbody>
        </table>

    <?php } ?>

</div>

<?php require_once "includes/footer.php"; ?>
