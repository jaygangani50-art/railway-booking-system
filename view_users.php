<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
require "connect.php";

// The database in `my_db.sql` defines the table name as `user` with columns
// `full_name`, `email_address`, `phone_number`, etc. Use that table here.
$sql = "SELECT * FROM `user`";
$res = $conn->query($sql);

if (!$res) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #001f3f;
            color: white;
        }

        .header {
            background: #005f8f;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            margin: auto;
            margin-top: 20px;
        }

        a.button {
            display: inline-block;
            padding: 12px 20px;
            background: cyan;
            color: black;
            text-decoration: none;
            border-radius: 8px;
            margin: 10px 5px;
            font-weight: bold;
        }

        a.button:hover {
            background: #00bcd4;
        }

        a.button-danger {
            background: #ff4d4f;
            color: white;
        }

        a.button-danger:hover {
            background: #ff7875;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            color: black;
        }

        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table th {
            background: #005f8f;
            color: white;
        }

        h2 { text-align:center; color: white }
    </style>
</head>
<body>

<div class="header">Admin Dashboard</div>

<div class="container">
    <h2>User Details</h2>

    <a class="button" href="admin_dashboard.php">Back to Dashboard</a>
    <a class="button" href="logout.php">Logout</a>

    <table>
    <tr>
        <th>#</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Actions</th>
    </tr>

    <?php $i = 1; while($row = $res->fetch_assoc()) { ?>
    <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($row['full_name']) ?></td>
        <td><?= htmlspecialchars($row['email_address']) ?></td>
        <td><?= htmlspecialchars($row['phone_number']) ?></td>
        <td><?= htmlspecialchars($row['age']) ?></td>
        <td><?= htmlspecialchars($row['gender']) ?></td>
        <td>
            <a class="button" href="edit_user.php?email=<?= urlencode($row['email_address']) ?>">Edit</a>
            <a class="button button-danger" href="delete_user.php?email=<?= urlencode($row['email_address']) ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
        </td>
    </tr>
    <?php } ?>

    </table>

</div>

</body>
</html>
