<?php
declare(strict_types=1);
// Read input safely
$username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS) ??
"";
$email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL) ?? "";
$phone = filter_input(INPUT_POST, "phone", FILTER_SANITIZE_SPECIAL_CHARS) ??
"";
$zip = filter_input(INPUT_POST, "zip", FILTER_SANITIZE_SPECIAL_CHARS) ??
"";
$url = filter_input(INPUT_POST, "url", FILTER_SANITIZE_URL) ?? "";
// Validation errors array
$errors = [];
// Username: letters/digits, 3-20 chars (ReDoS guard first)
if (strlen($username) > 20 || !preg_match('/^[a-zA-Z0-9]{3,20}$/', $username)) {
 $errors["username"] = "Username: 3–20 letters and digits only.";
}
// Email: built-in filter (fastest, RFC-compliant)
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 $errors["email"] = "A valid email address is required.";
}
// Phone: US format (accepts 555-867-5309, (555)867-5309, 5558675309)
if (strlen($phone) > 20 ||
  !preg_match('/^(\d{3}-\d{3}-\d{4}|\(\d{3}\)\s?\d{3}-\d{4}|\d{10})$/', $phone)) {
 $errors["phone"] = "Enter a valid US phone number.";
}
// ZIP: 12345 or 12345-6789
if (strlen($zip) > 10 || !preg_match('/^(\d{5}(-\d{4})?)$/', $zip)) {
 $errors["zip"] = "Enter a 5-digit or ZIP+4 code.";
}
// URL: built-in filter
if (
    strlen($url) > 2048 ||
    !filter_var($url, FILTER_VALIDATE_URL) ||
    !str_starts_with(strtolower($url), "https://")
) {
    $errors["url"] = "Enter a valid URL starting with https://.";
}
// Display (XSS-safe)
foreach ($errors as $field => $msg) {
 echo "<p class='error'>" . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') .
"</p>";
}
// CORRECT — always wrap dynamic output
echo "<td>" . htmlspecialchars($username, ENT_QUOTES, "UTF-8") . "</td>";
// WRONG — never echo raw $_POST
// echo "<td>" . $_POST["username"] . "</td>"; // XSS vulnerability

?>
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
<h2>Validation Results</h2>

<?php if (empty($errors)): ?>

    <p style="color: green;">
        All fields passed validation!
    </p>

<?php else: ?>

    <h3>Please correct these errors:</h3>

    <?php foreach ($errors as $field => $msg): ?>

        <p style="color: red;">
            <?php
            echo htmlspecialchars(
                $msg,
                ENT_QUOTES,
                'UTF-8'
            );
            ?>
        </p>

    <?php endforeach; ?>

<?php endif; ?>

<h2>Submitted Information</h2>

<?php
echo "<p>Username: " .
    htmlspecialchars($username, ENT_QUOTES, "UTF-8") . "</p>";

echo "<p>Email: " .
    htmlspecialchars($email, ENT_QUOTES, "UTF-8") . "</p>";

echo "<p>Phone: " .
    htmlspecialchars($phone, ENT_QUOTES, "UTF-8") . "</p>";

echo "<p>ZIP: " .
    htmlspecialchars($zip, ENT_QUOTES, "UTF-8") . "</p>";

echo "<p>URL: " .
    htmlspecialchars($url, ENT_QUOTES, "UTF-8") . "</p>";
?>
