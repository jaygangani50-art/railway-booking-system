<?php
// Simple payment processor (simulated). Receives POST from payment.php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: payment.php');
    exit;
}

$pnr = $_POST['pnr'] ?? '';
$method = $_POST['method'] ?? 'UNKNOWN';

if (!$pnr) {
    die('PNR missing');
}

// Validate PNR exists
$sql = "SELECT * FROM bookings WHERE pnr_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $pnr);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) {
    die('PNR not found');
}

// Here you would integrate with real gateway. We'll simulate success.

// Optionally update DB to mark as paid if schema supports it (we check columns)
// Try to add/update payment columns safely: we'll attempt an update if column exists
try {
    $check = $conn->query("SHOW COLUMNS FROM bookings LIKE 'payment_method'");
    if ($check && $check->num_rows > 0) {
        $upd = $conn->prepare("UPDATE bookings SET payment_method = ?, payment_time = NOW() WHERE pnr_number = ?");
        if ($upd) {
            $upd->bind_param('ss', $method, $pnr);
            $upd->execute();
            $upd->close();
        }
    }
} catch (Exception $e) {
    // ignore DB update errors, proceed to success page
}

// Redirect to success page
header('Location: payment_success.php?pnr=' . urlencode($pnr) . '&paid=1');
exit;

?>
