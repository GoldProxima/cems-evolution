<?php
require_once __DIR__ . '/../config.php';

echo "Testing DB connection...\n";

if (!isset($conn) || !($conn instanceof mysqli)) {
    echo "\$conn is not set or not a mysqli instance.\n";
    exit(1);
}

if (!@$conn->ping()) {
    echo "Connection ping failed: " . $conn->error . "\n";
    exit(1);
}

echo "Connected to MySQL server.\n";
echo "Host info: " . $conn->host_info . "\n";
echo "Server version: " . $conn->server_info . "\n";

$res = $conn->query("SELECT DATABASE() AS db");
if ($res) {
    $r = $res->fetch_assoc();
    echo "Selected database: " . ($r['db'] ?? '(none)') . "\n";
} else {
    echo "Could not run SELECT DATABASE(): " . $conn->error . "\n";
}

// Check for users table
$res2 = $conn->query("SHOW TABLES LIKE 'users'");
if ($res2) {
    echo "users table exists? " . ($res2->num_rows > 0 ? 'yes' : 'no') . "\n";
} else {
    echo "SHOW TABLES failed: " . $conn->error . "\n";
}

echo "Done.\n";
