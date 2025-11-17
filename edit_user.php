<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
require 'connect.php';

if (!isset($_GET['email'])) {
    header('Location: view_users.php');
    exit;
}

$email = $_GET['email'];

// Fetch user by email_address
$stmt = $conn->prepare('SELECT full_name, email_address, phone_number, age, gender FROM `user` WHERE email_address = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if (!$user) {
    echo "<p>User not found.</p><p><a href=\"view_users.php\">Back</a></p>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { margin:0; font-family: Arial, sans-serif; background:#001f3f; color:white }
        .header { background:#005f8f; padding:15px; text-align:center; font-size:24px; font-weight:bold }
        .container { width:90%; margin:auto; margin-top:20px }
        form { background:white; color:black; padding:18px; border-radius:8px }
        label{display:block;margin:8px 0 4px}
        input, select{width:100%;padding:8px;border-radius:6px;border:1px solid #ccc}
        .actions{margin-top:12px}
        .btn{display:inline-block;padding:10px 14px;border-radius:8px;text-decoration:none}
        .save{background:green;color:white}
        .cancel{background:#ccc;color:black}
    </style>
</head>
<body>

<div class="header">Edit User</div>
<div class="container">
    <form method="post" action="update_user.php">
        <input type="hidden" name="original_email" value="<?= htmlspecialchars($user['email_address']) ?>">

        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>

        <label>Email (cannot be changed)</label>
        <input type="email" name="email_address" value="<?= htmlspecialchars($user['email_address']) ?>" readonly>

        <label>Phone</label>
        <input type="text" name="phone_number" value="<?= htmlspecialchars($user['phone_number']) ?>">

        <label>Age</label>
        <input type="number" name="age" value="<?= htmlspecialchars($user['age']) ?>">

        <label>Gender</label>
        <select name="gender">
            <option value="Male" <?= $user['gender']==='Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $user['gender']==='Female' ? 'selected' : '' ?>>Female</option>
            <option value="Other" <?= $user['gender']==='Other' ? 'selected' : '' ?>>Other</option>
        </select>

        <label>New Password (leave blank to keep current)</label>
        <input type="password" name="password">

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password">

        <div class="actions">
            <button type="submit" class="btn save">Save Changes</button>
            <a href="view_users.php" class="btn cancel">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>