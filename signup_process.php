<?php
// ✅ No output or spaces before this line!
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $age = trim($_POST['age']);
    $gender = trim($_POST['gender']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // ✅ Password match check
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    // ✅ Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Prepare and insert
    $sql = "INSERT INTO user (full_name, email_address, phone_number, age, gender, password, confirm_password)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database Error: " . $conn->error);
    }

    $stmt->bind_param("sssisss", $fullName, $email, $phone, $age, $gender, $hashedPassword, $hashedPassword);

    if ($stmt->execute()) {
        // ✅ Redirect with PHP header (no JS)
        header("Location: login.html");
        exit();
    } else {
        if ($conn->errno == 1062) {
            echo "<script>alert('Email already exists!'); window.location.href = 'login.html';</script>";
        } else {
            echo "<script>alert('Error while saving: " . addslashes($stmt->error) . "'); window.history.back();</script>";
        }
    }

    $stmt->close();
    $conn->close();
}
?>
