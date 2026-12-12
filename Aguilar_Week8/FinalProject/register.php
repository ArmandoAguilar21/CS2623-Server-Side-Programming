<?php
declare(strict_types=1);
session_start();
require_once "config.php";

$username = "";
$email = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim(filter_input(INPUT_POST, "username", FILTER_UNSAFE_RAW) ?? "");
    $email = trim(filter_input(INPUT_POST, "email", FILTER_UNSAFE_RAW) ?? "");
    $password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW) ?? "";

    if (!preg_match("/^[a-zA-Z0-9]{3,20}$/", $username)) {
        $errors[] = "Username must be 3-20 letters or numbers.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (
        strlen($password) < 8 ||
        !preg_match("/[A-Za-z]/", $password) ||
        !preg_match("/[0-9]/", $password)
    ) {
        $errors[] = "Password must be at least 8 characters and contain a letter and a number.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                SELECT id
                FROM users
                WHERE username = :username OR email = :email
            ");

            $stmt->execute([
                ":username" => $username,
                ":email" => $email
            ]);

            if ($stmt->fetch()) {
                $errors[] = "Username or email is already registered.";
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    INSERT INTO users
                    (username, email, password_hash, created_at)
                    VALUES
                    (:username, :email, :password_hash, NOW())
                ");

                $stmt->execute([
                    ":username" => $username,
                    ":email" => $email,
                    ":password_hash" => $password_hash
                ]);

                session_regenerate_id(true);
                $_SESSION["user_id"] = (int)$pdo->lastInsertId();
                $_SESSION["username"] = $username;

                header("Location: dashboard.php");
                exit;
            }

        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            $errors[] = "Unable to create your account. Please try again.";
        }
    }
}
// Set the timezone for displaying dates
$timezone = new DateTimeZone(timezone: "America/Chicago");
require_once "includes/header.php";
?>

<div class="container">
    <h2>Create an Account</h2>

    <?php foreach ($errors as $error) { ?>
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <form method="post" action="register.php">

        <label>Username</label>
        <input type="text" name="username"
               value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
               required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
               required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php require_once "includes/footer.php"; ?>
