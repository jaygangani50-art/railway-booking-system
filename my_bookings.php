<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user_email'])) {
    // Not logged in as user
    header('Location: login.html');
    exit;
}

$user_email = $_SESSION['user_email'];

$sql = "SELECT * FROM bookings WHERE user_email = ? ORDER BY travel_date DESC";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Database error: ' . $conn->error);
}
$stmt->bind_param('s', $user_email);
$stmt->execute();
$res = $stmt->get_result();

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Bookings</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;background:#0b1220;color:#e6eef8;margin:0;padding:0}
        .header{background:linear-gradient(90deg,#063a5b,#0085a1);padding:18px;text-align:center;font-size:22px;color:#fff}
        .container{width:92%;margin:24px auto}
        .card{background:transparent;padding:12px}
        table{width:100%;border-collapse:collapse;background:#fff;color:#042028;border-radius:8px;overflow:hidden}
        th{background:#005f8f;color:#fff;padding:12px;text-align:center}
        td{padding:12px;text-align:center;border-bottom:1px solid #eee}
        .btn{display:inline-block;padding:8px 10px;border-radius:8px;text-decoration:none;color:#fff;background:#00aaff;font-weight:700}
        .empty{background:#ffeedd;color:#5a2b00;padding:12px;border-radius:8px}
        @media (max-width:800px){th,td{font-size:13px;padding:8px}}
    </style>
</head>
<body>
    <div class="header">My Bookings</div>
    <div class="container">
        <?php if (!empty($_GET['msg'])): ?>
            <div style="background:#e6ffed;color:#084; padding:10px;border-radius:8px;margin-bottom:12px;font-weight:700"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>
        <div style="margin-bottom:12px">Welcome, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? $_SESSION['user_email']) ?></strong> — <a style="color:#00e5ff;text-decoration:none" href="logout.php">Logout</a></div>

        <?php if ($res && $res->num_rows > 0): ?>
            <table>
                <tr>
                    <th>PNR</th>
                    <th>Train</th>
                    <th>Date</th>
                    <th>Seat</th>
                    <th>Fare</th>
                    <th>Actions</th>
                </tr>
                <?php while($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['pnr_number']) ?></td>
                    <td><?= htmlspecialchars(($row['train_number'] ?? '') . ' - ' . ($row['train_name'] ?? '')) ?></td>
                    <td><?= htmlspecialchars($row['travel_date'] ?? $row['date'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['seat_number'] ?? 'N/A') ?></td>
                    <td>₹<?= htmlspecialchars($row['fare'] ?? $row['price'] ?? '0') ?></td>
                    <td>
                        <a class="btn" href="payment_success.php?pnr=<?= urlencode($row['pnr_number']) ?>">View Ticket</a>
                        <a class="btn" style="background:#e53935;margin-left:8px" href="user_booking_action.php?pnr=<?= urlencode($row['pnr_number']) ?>&action=cancel" onclick="return confirm('Are you sure you want to cancel booking <?= htmlspecialchars($row['pnr_number']) ?>?')">Cancel</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div class="empty">You have no bookings yet.</div>
        <?php endif; ?>
    </div>
</body>
</html>
