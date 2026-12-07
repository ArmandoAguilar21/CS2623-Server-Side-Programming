<?php
declare(strict_types=1);
session_start();
//Reset the old game session
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["reset_game"])) {
    session_unset();
    session_destroy();
    session_start();
}
require_once "functions/functions_SSP09.php";
// ── Initialization (only if session not yet started) ──────────────
if (!isset($_SESSION["secretWord"])) {
    $_SESSION["secretWord"] = "BLIZZARD"; // ≥7 chars, your choice
    $_SESSION["secretWord_hint"] = "Winter weather category";
    $_SESSION["secretWord_array"] = str_split(strtoupper($_SESSION["secretWord"]));
    $_SESSION["secretWord_len"] = strlen($_SESSION["secretWord"]);
    $_SESSION["guess_secretWord"] = str_repeat("_", $_SESSION["secretWord_len"]);
    $_SESSION["guess_count"] = 0;
    $_SESSION["guess_count_wrong"] = 0;
    $_SESSION["guess_tracked"] = "";
    $_SESSION["guess_image"] = 0;
    $_SESSION["guess_letter"] = "";
    // Apollo UTC fix — always use DateTimeZone
    $now = new DateTime("now", new DateTimeZone("America/Chicago"));
    $_SESSION["game_lastGuess"] = $now->format("Y-m-d H:i:s");
    $_SESSION["game_started"] = $now->format("Y-m-d H:i:s");
}
// ── Load session values into variables ──────────────────────────
$secretWord = $_SESSION["secretWord"] ?? "BLIZZARD";
$secretWord_hint = $_SESSION["secretWord_hint"] ?? "";
$secretWord_array = $_SESSION["secretWord_array"] ?? [];
$secretWord_len = $_SESSION["secretWord_len"] ?? 0;
$guess_secretWord = $_SESSION["guess_secretWord"] ?? str_repeat(
    "_",
    $secretWord_len
);
$guess_count = $_SESSION["guess_count"] ?? 0;
$guess_count_wrong = $_SESSION["guess_count_wrong"] ?? 0;
$guess_tracked = $_SESSION["guess_tracked"] ?? "";
$guess_image = $_SESSION["guess_image"] ?? 0;
$guess_letter = $_SESSION["guess_letter"] ?? "";
$game_lastGuess = $_SESSION["game_lastGuess"] ?? "";
$game_started = $_SESSION["game_started"] ?? "";


// Handle form submission
if (filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST") {
    // Read and sanitize the guessed letter
    $raw = filter_input(
        INPUT_POST,
        "frosty_letter_guess",
        FILTER_SANITIZE_SPECIAL_CHARS
    ) ?? "";
    $guess_letter = strtoupper(trim($raw));
    // Validate: must be a single alphabetic character
    if (ctype_alpha($guess_letter) && strlen($guess_letter) === 1) {
        require_once "functions/functions_SSP09.php";
        frosty_guessing(
            $secretWord,
            $secretWord_hint,
            $guess_secretWord,
            $guess_letter,
            $guess_tracked,
            $guess_count,
            $guess_count_wrong,
            $game_started,
            $game_lastGuess,
            $secretWord_len,
            $secretWord_array,
            $guess_image
        );
    }
}

//--HTML FORM------------------------------------------------------

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSP09 - Frosty Guessing Game</title>
    <link rel="stylesheet" href="SSP09.css">
</head>

<body>

    <main class="game-container">

        <h1>Frosty Word Guessing Game</h1>
        <p class="subtitle">
            Guess the secret winter word before Frosty melts!
        </p>
        <section class="game-card">
            <?php
            if (filter_input(INPUT_SERVER, "REQUEST_METHOD") !== "POST") {
                frosty_round(
                    $game_started,
                    $game_lastGuess,
                    $secretWord_len,
                    $secretWord_hint,
                    $guess_count,
                    $guess_count_wrong,
                    $guess_tracked,
                    $guess_image,
                    $guess_secretWord
                );
            }
            ?>

            <div class="game-controls">

                <!-- Letter Guess Form -->
                <form method="POST" action="SSP09.php" class="guess-form">
                    <h1>Hint: <?php echo htmlspecialchars($secretWord_hint); ?></h1>
                    <label for="frosty_letter_guess">
                        Guess a letter:
                    </label>

                    <input
                        type="text"
                        id="frosty_letter_guess"
                        name="frosty_letter_guess"
                        maxlength="1"
                        pattern="[A-Za-z]"
                        required
                        autocomplete="off">

                    <button type="submit" class="guess-button">Guess</button>

                </form>

                <!-- Reset Game Form -->
                <form method="POST" action="SSP09.php">

                    <input type="hidden" name="reset_game" value="1">

                    <button type="submit" class="reset-button">
                        Reset Game
                    </button>

                </form>

            </div>

        </section>

    </main>

</body>

</html>