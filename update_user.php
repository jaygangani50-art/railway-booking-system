<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view_users.php');
    exit;
}

$original_email = $_POST['original_email'] ?? '';
$full_name = trim($_POST['full_name'] ?? '');
$phone_number = trim($_POST['phone_number'] ?? '');
$age = is_numeric($_POST['age'] ?? null) ? (int)$_POST['age'] : null;
$gender = $_POST['gender'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (!$original_email) {
    die('Invalid request');
}

// Basic validation
if ($password !== '' && $password !== $confirm_password) {
    echo "<script>alert('Passwords do not match');window.history.back();</script>";
    exit;
}

// Start building update
$fields = [];
$params = [];
$types = '';

$fields[] = 'full_name = ?'; $params[] = $full_name; $types .= 's';
$fields[] = 'phone_number = ?'; $params[] = $phone_number; $types .= 's';
if ($age !== null) { $fields[] = 'age = ?'; $params[] = $age; $types .= 'i'; }
$fields[] = 'gender = ?'; $params[] = $gender; $types .= 's';

if ($password !== '') {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $fields[] = 'password = ?'; $params[] = $hashed; $types .= 's';
    $fields[] = 'confirm_password = ?'; $params[] = $hashed; $types .= 's';
}

$set_sql = implode(', ', $fields);
$sql = "UPDATE `user` SET $set_sql WHERE email_address = ?";
$params[] = $original_email; $types .= 's';

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}

// bind params dynamically
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    header('Location: view_users.php?msg=updated');
    exit;
} else {
    die('Update failed: ' . $stmt->error);
}

?>