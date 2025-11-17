<?php
// ✅ Start session and output buffering
session_start();
ob_start();

// ✅ Show any PHP errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ Include database connection
require_once "connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ✅ Get and sanitize inputs
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    echo "<p>📧 Checking email: $email</p>";

    // ✅ Prepare SQL
    $sql = "SELECT * FROM user WHERE email_address = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("<p style='color:red'>❌ Database prepare failed: " . $conn->error . "</p>");
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // ✅ Verify password
        if (password_verify($password, $user['password'])) {

            $_SESSION['user_name'] = $user['full_name'];
           $_SESSION['user_email'] = $user['email_address'];


            echo "<p>✅ Login successful! Redirecting to dashboard...</p>";

            // ✅ Redirect to deshbord.html safely
            $dashboardPath = "dashbord.php";
            if (file_exists($dashboardPath)) {
                header("Location: $dashboardPath");
                exit();
            } else {
                echo "<p style='color:red'>❌ Dashboard file not found! Please check file name and location.</p>";
                echo "<p>Expected path: <b>$dashboardPath</b> inside folder <b>phpf_final_fixed</b></p>";
            }

        } else {
            echo "<script>alert('❌ Incorrect password'); window.location='login.html';</script>";
        }
    } else {
        echo "<script>alert('❌ Email not found'); window.location='login.html';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<p style='color:red'>⚠️ Not a POST request. Please use the login form.</p>";
}
?>
