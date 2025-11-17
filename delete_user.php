<?php
session_start();
// Only admin may perform deletions
if (!isset($_SESSION['admin'])) {
    header('HTTP/1.1 403 Forbidden');
    echo 'Forbidden: Admin access required.';
    exit;
}

require 'connect.php';

if (!isset($_GET['email']) || !filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)) {
    header('Location: view_users.php?msg=' . urlencode('Invalid email'));
    exit;
}

$email = $_GET['email'];

$stmt = $conn->prepare("DELETE FROM `user` WHERE email_address = ?");
if (!$stmt) {
    header('Location: view_users.php?msg=' . urlencode('Prepare failed: ' . $conn->error));
    exit;
}

$stmt->bind_param('s', $email);
if (!$stmt->execute()) {
    header('Location: view_users.php?msg=' . urlencode('Delete failed: ' . $stmt->error));
    exit;
}

if ($stmt->affected_rows > 0) {
    header('Location: view_users.php?msg=' . urlencode('User deleted'));
    exit;
} else {
    header('Location: view_users.php?msg=' . urlencode('No user deleted'));
    exit;
}

?>
