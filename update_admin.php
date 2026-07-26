<?php
require_once 'includes/auth.php';
if (!isAdmin()) {
    die('Access denied.');
}

$newPassword = password_hash('changeme123', PASSWORD_DEFAULT);
$adminEmail = 'admin@admin.com';

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ? AND is_admin = 1");
$stmt->bind_param("ss", $newPassword, $adminEmail);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<h2 style='color:green;'>Admin password updated successfully!</h2>";
    } else {
        echo "<p style='color:orange;'>No admin user found with that email.</p>";
    }
} else {
    echo "<p style='color:red;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
}

echo "<br><a href='../admin/'>Go to Admin Panel</a>";
?>