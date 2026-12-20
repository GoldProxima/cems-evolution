<?php
// Migration script: add participant_limit, visibility, organizer to events table if missing
require_once __DIR__ . '/config.php';

$checks = [
    'participant_limit' => "ADD COLUMN participant_limit INT(11) DEFAULT NULL",
    'visibility' => "ADD COLUMN visibility ENUM('Public','Private') DEFAULT 'Public'",
    'organizer' => "ADD COLUMN organizer VARCHAR(255) DEFAULT NULL",
];

foreach ($checks as $col => $alterSql) {
    $res = $conn->query("SHOW COLUMNS FROM `events` LIKE '" . $conn->real_escape_string($col) . "'");
    if ($res === false) {
        echo "ERROR: cannot inspect `events` table: " . $conn->error . PHP_EOL;
        exit(1);
    }
    if ($res->num_rows === 0) {
        echo "Adding column {$col}...\n";
        $sql = "ALTER TABLE `events` {$alterSql}";
        if ($conn->query($sql) === true) {
            echo "Added {$col}\n";
        } else {
            echo "Failed to add {$col}: " . $conn->error . PHP_EOL;
        }
    } else {
        echo "Column {$col} already exists, skipping.\n";
    }
}

echo "Migration complete.\n";

$conn->close();

?>
