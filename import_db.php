<?php
require_once 'includes/auth.php';
if (!isAdmin()) {
    die('Access denied.');
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$sqlFile = __DIR__ . '/database/database.sql';
if (!file_exists($sqlFile)) {
    die("database.sql file not found!");
}

$sql = file_get_contents($sqlFile);

// Remove CREATE DATABASE and USE statements - not needed on InfinityFree
$sql = preg_replace('/CREATE DATABASE[^\n]*/i', '', $sql);
$sql = preg_replace('/USE [^\n;]+;/i', '', $sql);

$statements = array_filter(array_map('trim', explode(';', $sql)));
$success = 0;
$errors = [];

foreach ($statements as $statement) {
    if (!empty($statement)) {
        $result = $conn->query($statement);
        if ($result) {
            $success++;
        } else {
            $errors[] = $conn->error . " | Query: " . substr($statement, 0, 80);
        }
    }
}

echo "<h2>Database Import Results</h2>";
echo "<p>Successful queries: $success</p>";
if (!empty($errors)) {
    echo "<p>Errors (" . count($errors) . "):</p><ul>";
    foreach ($errors as $e) {
        echo "<li style='color:red;'>" . htmlspecialchars($e) . "</li>";
    }
    echo "</ul>";
}
echo "<p style='color:green; font-size:20px;'><b>Import complete!</b></p>";
echo "<a href='" . htmlspecialchars(BASE_URL) . "' style='font-size:18px;'>Go to Website</a>";
?>