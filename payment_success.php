<?php
require "connect.php";

// Show payment success / ticket details. Expect GET pnr
if (!isset($_GET['pnr'])) {
    die("❌ PNR not provided");
}

$pnr = $_GET['pnr'];

$sql = "SELECT * FROM bookings WHERE pnr_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $pnr);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) {
    die("❌ PNR not found");
}

$paid = isset($_GET['paid']) && $_GET['paid'] == '1';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Success</title>
    <style>
        body{font-family:Arial;background:#eef2f3}
        .container{width:500px;margin:40px auto;background:white;padding:24px;border-radius:8px;box-shadow:0 8px 20px rgba(0,0,0,0.08)}
        .success{color:green;font-weight:700}
        .ticket{background:#fafafa;padding:12px;border-radius:6px;margin-top:12px}
        .btn{display:inline-block;margin-top:14px;padding:10px 14px;border-radius:6px;background:#005eff;color:#fff;text-decoration:none}
    </style>
</head>
<body>
<div class="container">
    <?php if ($paid): ?>
        <h2 class="success">Payment Successful ✅</h2>
        <p>Your payment for PNR <strong><?= htmlspecialchars($pnr) ?></strong> completed.</p>
    <?php else: ?>
        <h2>Booking Details</h2>
    <?php endif; ?>

    <div class="ticket">
        <p><strong>PNR:</strong> <?= htmlspecialchars($ticket['pnr_number']) ?></p>
        <p><strong>Train:</strong> <?= htmlspecialchars($ticket['train_number']) ?> - <?= htmlspecialchars($ticket['train_name']) ?></p>
        <p><strong>Seat:</strong> <?= htmlspecialchars($ticket['seat_number'] ?? 'N/A') ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($ticket['travel_date'] ?? $ticket['date'] ?? 'N/A') ?></p>
        <p><strong>Fare:</strong> ₹<?= htmlspecialchars($ticket['fare']) ?></p>
    </div>

    <a class="btn" href="dashbord.php">Back to Dashboard</a>
    <a class="btn" style="background:#4CAF50;margin-left:8px" href="view_bookings.php">View Bookings</a>
</div>
</body>
</html>
