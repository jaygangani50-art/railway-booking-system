<?php
session_start();
require 'connect.php';

// Create admins table if missing
$createSql = "CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);";
$conn->query($createSql);

// Count existing admins
$hasAdmin = false;
$cntRes = $conn->query("SELECT COUNT(*) AS c FROM admins");
if ($cntRes) {
    $row = $cntRes->fetch_assoc();
    $hasAdmin = (isset($row['c']) && intval($row['c']) > 0);
}

// Allow setup only if no admin exists or current session is admin
if ($hasAdmin && !isset($_SESSION['admin'])) {
    echo "<p>Admin account already exists. Please <a href=\"admin_login.php\">login</a> as admin.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $password2 = isset($_POST['password2']) ? $_POST['password2'] : '';

    $errors = [];
    if ($username === '' || $password === '') {
        $errors[] = 'Username and password are required.';
    }
    if ($password !== $password2) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        // Check if username exists
        $stmt = $conn->prepare('SELECT id FROM admins WHERE username = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $errors[] = 'Username already exists.';
            }
            $stmt->close();
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insert = $conn->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
        if ($insert) {
            $insert->bind_param('ss', $username, $hash);
            if ($insert->execute()) {
                header('Location: admin_login.php?msg=' . urlencode('Admin created. Please login.'));
                exit;
            } else {
                $errors[] = 'Failed to create admin: ' . $insert->error;
            }
        } else {
            $errors[] = 'Failed to prepare insert: ' . $conn->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Setup</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f6f9fc;padding:30px}
    .box{max-width:480px;margin:30px auto;background:white;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(20,30,60,0.08)}
    input{width:100%;padding:10px;margin:8px 0;border:1px solid #dfe7ef;border-radius:6px}
    button{padding:10px 14px;background:#007acc;color:white;border:none;border-radius:6px;cursor:pointer}
    .err{background:#ffe6e6;color:#7a1212;padding:10px;border-radius:6px;margin-bottom:12px}
  </style>
</head>
<body>
  <div class="box">
    <h2>Admin Setup</h2>
    <?php if (!empty($errors)): ?>
      <div class="err"><?php echo implode('<br>', $errors); ?></div>
    <?php endif; ?>

    <form method="POST">
      <label>Username</label>
      <input name="username" type="text" required>
      <label>Password</label>
      <input name="password" type="password" required>
      <label>Confirm Password</label>
      <input name="password2" type="password" required>
      <div style="margin-top:12px"><button type="submit">Create Admin</button></div>
    </form>
    <p style="margin-top:12px"><a href="admin_login.php">Back to login</a></p>
  </div>
</body>
</html>
