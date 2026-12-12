<?php
declare(strict_types=1);

$timezone = new DateTimeZone(timezone: "America/Chicago");
$currentYear = (new DateTime("now", $timezone))->format("Y");
?>

<footer>
    <p>&copy; <?php echo htmlspecialchars($currentYear, ENT_QUOTES, 'UTF-8'); ?> My Task Manager</p>
</footer>

</body>
</html>