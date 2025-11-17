<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
require "connect.php";

// Join bookings with user table to get full name (bookings stores user_email)
// Check if `status` column exists in bookings table
$hasStatus = false;
$cols = $conn->query("SHOW COLUMNS FROM bookings LIKE 'status'");
if ($cols && $cols->num_rows > 0) $hasStatus = true;

if ($hasStatus) {
    $sql = "SELECT b.pnr_number, u.full_name AS user_name, b.train_name, b.travel_date, b.status
        FROM bookings b
        LEFT JOIN `user` u ON b.user_email = u.email_address
        ORDER BY b.travel_date DESC";
} else {
    $sql = "SELECT b.pnr_number, u.full_name AS user_name, b.train_name, b.travel_date
        FROM bookings b
        LEFT JOIN `user` u ON b.user_email = u.email_address
        ORDER BY b.travel_date DESC";
}

$res = $conn->query($sql);

if (!$res) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Bookings</title>
    <style>
        body { margin:0; font-family: Arial, sans-serif; background:#0b1220; color:#e6eef8 }
        .header { background:linear-gradient(90deg,#063a5b,#0085a1); padding:18px; text-align:center; font-size:24px; font-weight:700; color:#fff }
        .container { width:92%; margin:auto; margin-top:24px }
        a.button { display:inline-block; padding:10px 16px; background:#00e5ff; color:#002b3b; text-decoration:none; border-radius:8px; margin:10px 6px; font-weight:700 }
        table.nice { width:100%; margin-top:16px; border-collapse:separate; border-spacing:0; background:transparent }
        table.nice th{ background:linear-gradient(90deg,#064560,#007a9a); color:#fff; padding:12px; text-align:center }
        table.nice td{ background:#fff; color:#112; padding:12px; border-bottom:8px solid transparent; text-align:center }
        .btn{display:inline-block;padding:8px 10px;border-radius:8px;text-decoration:none;color:#fff;font-weight:700;margin-left:6px}
        .btn.small{padding:6px 8px;font-size:13px}
        .btn.pending{background:#ff9800}
        .btn.delete{background:#e53935}
        .status-pill{display:inline-block;padding:6px 10px;border-radius:999px;font-weight:700;background:#e6f7ff;color:#005466}
        .status-pending{background:#fff3e0;color:#e65100}
        h2 { text-align:center; margin-top:8px }
        @media (max-width:800px){ .container{width:98%} table.nice th, table.nice td{font-size:13px;padding:8px} }
    </style>
</head>
<body>

<div class="header">Admin Dashboard</div>
<div class="container">
    <?php if (!empty($_GET['msg'])): ?>
        <div style="background:#e6ffed;color:#084; padding:10px;border-radius:8px;margin-bottom:12px;font-weight:700"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>
    <h2>Booking Records</h2>
    <a class="button" href="admin_dashboard.php">Back to Dashboard</a>
    <a class="button" href="logout.php">Logout</a>

    <table class="nice">
    <tr>
        <th>PNR</th>
        <th>User</th>
        <th>Train</th>
        <th>Date</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $res->fetch_assoc()) { 
        $status = $hasStatus ? ($row['status'] ?? 'Confirmed') : 'Confirmed';
    ?>
    <tr>
        <td><?= htmlspecialchars($row['pnr_number']) ?></td>
        <td><?= htmlspecialchars($row['user_name'] ?? $row['user_email'] ?? 'Unknown') ?></td>
        <td><?= htmlspecialchars($row['train_name']) ?></td>
        <td><?= htmlspecialchars($row['travel_date']) ?></td>
        <td>
            <?php if (strtolower($status) === 'pending'): ?>
                <span class="status-pill status-pending"><?= htmlspecialchars($status) ?></span>
            <?php else: ?>
                <span class="status-pill"><?= htmlspecialchars($status) ?></span>
            <?php endif; ?>
        </td>
        <td>
            <a class="btn small pending" href="admin_booking_action.php?pnr=<?= urlencode($row['pnr_number']) ?>&action=pending" onclick="return confirm('Mark booking <?= htmlspecialchars($row['pnr_number']) ?> as Pending?')">Mark Pending</a>
            <a class="btn small delete" href="admin_booking_action.php?pnr=<?= urlencode($row['pnr_number']) ?>&action=delete" onclick="return confirm('Delete booking <?= htmlspecialchars($row['pnr_number']) ?>? This cannot be undone.')">Delete</a>
        </td>
    </tr>
    <?php } ?>

    </table>

</div>
</body>
</html>
