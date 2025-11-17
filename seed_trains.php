<?php
// Seed script for trains sample data
require 'connect.php';

// Read SQL file and execute (simple approach)
$sql = file_get_contents(__DIR__ . '/seed_trains.sql');
if ($sql === false) {
    echo "Failed to read seed_trains.sql";
    exit;
}

// Split by semicolon and execute statements individually
$parts = explode(";", $sql);
$errors = [];
foreach ($parts as $statement) {
    $stmt = trim($statement);
    if ($stmt === '') continue;
    if (!$conn->query($stmt)) {
        $errors[] = $conn->error . " -- statement: " . substr($stmt, 0, 100);
    }
}

if (!empty($errors)) {
    echo "<h3>Seed errors</h3>";
    echo "<pre>" . htmlspecialchars(implode("\n", $errors)) . "</pre>";
} else {
    echo "<h3>Seeding completed</h3>\n";
    echo "<p>Run <a href=\"admin_dashboard.php\">Admin Dashboard</a> to see trains.</p>";
}

?>
