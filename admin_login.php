<?php
session_start();
require 'connect.php';

// Show optional message (e.g., after setup)
$notice = '';
if (isset($_GET['msg'])) {
    $notice = htmlspecialchars($_GET['msg']);
}

if (isset($_POST['username'])) {
    $u = isset($_POST['username']) ? trim($_POST['username']) : '';
    $p = isset($_POST['password']) ? $_POST['password'] : '';

    // If form submitted, authenticate against `admins` table
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($u === '' || $p === '') {
            $error = 'Please provide username and password.';
        } else {
            // Check if admins table exists
            $tbl = $conn->query("SHOW TABLES LIKE 'admins'");
            if (!$tbl || $tbl->num_rows === 0) {
                $error = 'Admin table not set up. Please run <a href="admin_setup.php">Admin Setup</a>.';
            } else {
                $stmt = $conn->prepare('SELECT password FROM admins WHERE username = ? LIMIT 1');
                if ($stmt) {
                    $stmt->bind_param('s', $u);
                    $stmt->execute();
                    $stmt->bind_result($hash);
                    if ($stmt->fetch()) {
                        if (password_verify($p, $hash)) {
                            $_SESSION['admin'] = true;
                            $_SESSION['admin_user'] = $u;
                            header('Location: admin_dashboard.php');
                            exit;
                        } else {
                            $error = 'Invalid username or password.';
                        }
                    } else {
                        $error = 'Invalid username or password.';
                    }
                    $stmt->close();
                } else {
                    $error = 'Login failed: ' . $conn->error;
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Login</title>
    <style>
        :root { --bg1:#0f1724; --bg2:#0b3a59; --accent:#00bcd4; }
        *{box-sizing:border-box}
        body{margin:0; font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial; background:linear-gradient(135deg,var(--bg1),var(--bg2)); color:#fff; min-height:100vh; display:flex; align-items:center; justify-content:center}
        .card{width:100%; max-width:420px; background:#ffffff; color:#0b1220; padding:28px; border-radius:12px; box-shadow:0 10px 30px rgba(2,6,23,0.6)}
        h1{margin:0 0 6px 0; font-size:20px}
        p.lead{margin:0 0 18px 0; color:#465666}
        label{display:block; font-size:13px; margin-bottom:6px}
        input[type=text], input[type=password]{width:100%; padding:12px 14px; border-radius:8px; border:1px solid #e6eef2; margin-bottom:12px; font-size:14px}
        button.primary{width:100%; padding:12px; border-radius:8px; background:var(--accent); color:#042028; border:none; font-weight:700; cursor:pointer}
        .small{font-size:13px; margin-top:12px; text-align:center}
        a.setup{color:var(--accent); text-decoration:none}
        .msg{background:#fff3; color:#fff; padding:10px; border-radius:8px; margin-bottom:12px}
    </style>
</head>
<body>
    <div class="card">
        <h1>Admin Sign in</h1>
        <p class="lead">Secure admin access to manage the system.</p>

        <?php if (!empty($error)): ?>
            <div class="msg" style="background:#ffdddd;color:#5a1b1b"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if (!empty($notice)): ?>
            <div class="msg" style="background:#e6fff5;color:#064e3b"><?php echo $notice; ?></div>
        <?php endif; ?>

        <form method="POST" action="admin_login.php" autocomplete="off">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" placeholder="admin username">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="password">
            <button class="primary" type="submit">Sign in</button>
        </form>

        <div class="small">No admin yet? <a class="setup" href="admin_setup.php">Create an admin</a></div>
    </div>
</body>
</html>
