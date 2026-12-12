<?php
declare(strict_types=1);
session_start();
require_once "config.php";

$username = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim(filter_input(INPUT_POST, "username", FILTER_UNSAFE_RAW) ?? "");
    $password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW) ?? "";

    try {
        $stmt = $pdo->prepare("
            SELECT id, username, password_hash
            FROM users
            WHERE username = :username
        ");

        $stmt->execute([
            ":username" => $username
        ]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = (int)$user["id"];
            $_SESSION["username"] = $user["username"];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid credentials.";
        }

    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        $error = "Unable to log in. Please try again later.";
    }
}
// Set the timezone for displaying dates
$timezone = new DateTimeZone(timezone: "America/Chicago");
require_once "includes/header.php";
?>

<div class="container">
    <h2>Login</h2>

    <?php if ($error !== "") { ?>
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <form method="post" action="login.php">

        <label>Username</label>
        <input type="text" name="username"
               value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
               required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

<?php require_once "includes/footer.php"; ?>
