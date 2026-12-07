<?php
declare(strict_types=1);

// Process the player's letter guess
function frosty_guessing(
    string $secretWord,
    string $secretWord_hint,
    string $guess_secretWord,
    string $guess_letter,
    string $guess_tracked,
    int $guess_count,
    int $guess_count_wrong,
    string $game_started,
    string $game_lastGuess,
    int $secretWord_len,
    array $secretWord_array,
    int $guess_image
): void {

    // Get the current date and time
    $now = new DateTime("now", new DateTimeZone("America/Chicago"));
    $game_lastGuess = $now->format("Y-m-d H:i:s");

    // Check whether the letter was already guessed
    if (str_contains($guess_tracked, $guess_letter)) {

        echo "<p>You already guessed that letter!</p>";

        // Count repeated guesses as incorrect
        $guess_count_wrong++;

        if ($guess_image < 5) {
            $guess_image++;
        }

    } else {

        // Track the new letter
        $guess_tracked .= $guess_letter;

        // Check whether the letter is in the secret word
        if (str_contains($secretWord, $guess_letter)) {

            // Reveal every occurrence of the guessed letter
            for ($i = 0; $i < $secretWord_len; $i++) {

                if ($secretWord_array[$i] === $guess_letter) {

                    $guess_secretWord =
                        substr($guess_secretWord, 0, $i)
                        . $guess_letter
                        . substr($guess_secretWord, $i + 1);
                }
            }

        } else {

            // Incorrect guess: Frosty melts!
            $guess_count_wrong++;

            if ($guess_image < 5) {
                $guess_image++;
            }
        }
    }

    // Increment total guesses
    $guess_count++;

    // Update session variables
    $_SESSION["guess_secretWord"] = $guess_secretWord;
    $_SESSION["guess_count"] = $guess_count;
    $_SESSION["guess_count_wrong"] = $guess_count_wrong;
    $_SESSION["guess_tracked"] = $guess_tracked;
    $_SESSION["guess_image"] = $guess_image;
    $_SESSION["guess_letter"] = $guess_letter;
    $_SESSION["game_lastGuess"] = $game_lastGuess;

    // Check whether the player has won
    if (str_replace("_", "", $guess_secretWord) === $secretWord) {

        echo "<p><strong>Congratulations! You guessed the word: "
            . htmlspecialchars($secretWord, ENT_QUOTES, "UTF-8")
            . "</strong></p>";
    }

    // Check whether Frosty has completely melted
    elseif ($guess_image >= 5) {

        echo "<p><strong>Game Over! Frosty has melted!</strong></p>";
    }

    // Display the current game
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


// Display the current game information
function frosty_round(
    
    string $game_started,
    string $game_lastGuess,
    int $secretWord_len,
    string $secretWord_hint,
    int $guess_count,
    int $guess_count_wrong,
    string $guess_tracked,
    int $guess_image,
    string $guess_secretWord
): void {

    // Count the letters revealed so far
    $right_count = strlen(str_replace("_", "", $guess_secretWord));

    echo "<div class='game-status'>";

    // Display timestamps
    echo "<p>Game started: "
        . htmlspecialchars($game_started, ENT_QUOTES, "UTF-8")
        . "</p>";

    echo "<p>Last guess: "
        . htmlspecialchars($game_lastGuess, ENT_QUOTES, "UTF-8")
        . "</p>";

    echo "<hr>";

    // Display game information
    echo "<p><strong>Secret word hint:</strong> "
        . htmlspecialchars($secretWord_hint, ENT_QUOTES, "UTF-8")
        . "</p>";

    echo "<p><strong>Secret word length:</strong> "
        . $secretWord_len
        . "</p>";

    echo "<p><strong>Current word:</strong> "
        . htmlspecialchars($guess_secretWord, ENT_QUOTES, "UTF-8")
        . "</p>";

    echo "<p><strong>Total guesses:</strong> "
        . $guess_count
        . "</p>";

    echo "<p><strong>Wrong guesses:</strong> "
        . $guess_count_wrong
        . "</p>";

    echo "<p><strong>Right answers:</strong> "
        . $right_count
        . "</p>";

    echo "<p><strong>Guessed letters:</strong> "
    
        . htmlspecialchars($guess_tracked, ENT_QUOTES, "UTF-8")
        . "</p>";

    // Display the current Frosty image
$img = "images/frosty" . $guess_image . ".png";

echo "<p><strong>Frosty's melting stage:</strong></p>";

echo "<img src='"
    . htmlspecialchars($img, ENT_QUOTES, "UTF-8")
    . "' alt='Frosty stage "
    . $guess_image
    . "'>";

    echo "</div>";
}

?>
