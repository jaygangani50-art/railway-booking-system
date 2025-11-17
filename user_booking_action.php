<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user_email'])) {
    header('HTTP/1.1 403 Forbidden');
    echo 'Forbidden: Please login as user.';
    exit;
}

$user_email = $_SESSION['user_email'];
$pnr = $_GET['pnr'] ?? '';
$action = $_GET['action'] ?? '';

if (!$pnr || $action !== 'cancel') {
    header('Location: my_bookings.php');
    exit;
}

// Verify booking exists and belongs to this user
$stmt = $conn->prepare('SELECT pnr_number FROM bookings WHERE pnr_number = ? AND user_email = ? LIMIT 1');
if (!$stmt) {
    header('Location: my_bookings.php?msg=' . urlencode('Database error'));
    exit;
}
$stmt->bind_param('ss', $pnr, $user_email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $stmt->close();
    header('Location: my_bookings.php?msg=' . urlencode('Booking not found or not authorized'));
    exit;
}
$stmt->close();

// If bookings table supports status, update to Cancelled; otherwise delete
$colRes = $conn->query("SHOW COLUMNS FROM bookings LIKE 'status'");
if ($colRes && $colRes->num_rows > 0) {
    $u = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE pnr_number = ? AND user_email = ?");
    $u->bind_param('ss', $pnr, $user_email);
    $u->execute();
    $u->close();
    header('Location: my_bookings.php?msg=' . urlencode('Booking cancelled'));
    exit;
} else {
    $d = $conn->prepare("DELETE FROM bookings WHERE pnr_number = ? AND user_email = ?");
    $d->bind_param('ss', $pnr, $user_email);
    $d->execute();
    $d->close();
    header('Location: my_bookings.php?msg=' . urlencode('Booking deleted'));
    exit;
}
