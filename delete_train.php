<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

require "connect.php";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Do not hard-delete trains; mark as inactive using train_id
    $sql = "UPDATE trains SET status = 0 WHERE train_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $msg = "Prepare failed: " . $conn->error;
    } else {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $msg = "Train deleted (deactivated) successfully!";
        } else {
            $msg = "Error deleting train: " . $stmt->error;
        }
        $stmt->close();
    }

    // Optionally redirect back to dashboard with message
    header('Location: admin_dashboard.php?msg=' . urlencode($msg));
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Train</title>
</head>
<body>

<h2>Delete Train</h2>

<?php if(isset($msg)) echo "<p>".$msg."</p>"; ?>

<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
