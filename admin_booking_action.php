<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}
require 'connect.php';

$pnr = $_GET['pnr'] ?? '';
$action = $_GET['action'] ?? '';

if (!$pnr || !$action) {
    header('Location: view_bookings.php');
    exit;
}

// Ensure bookings table has a `status` column for pending/confirmed
$colRes = $conn->query("SHOW COLUMNS FROM bookings LIKE 'status'");
if ($colRes && $colRes->num_rows === 0) {
    // Add status column
    $conn->query("ALTER TABLE bookings ADD COLUMN status VARCHAR(20) DEFAULT 'Confirmed'");
}

if ($action === 'pending') {
    $stmt = $conn->prepare("UPDATE bookings SET status = 'Pending' WHERE pnr_number = ?");
    if ($stmt) {
        $stmt->bind_param('s', $pnr);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: view_bookings.php?msg=' . urlencode('Marked pending: ' . $pnr));
    exit;
}

if ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM bookings WHERE pnr_number = ?");
    if ($stmt) {
        $stmt->bind_param('s', $pnr);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: view_bookings.php?msg=' . urlencode('Deleted booking: ' . $pnr));
    exit;
}

header('Location: view_bookings.php');
exit;

?>
