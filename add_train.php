<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

require "connect.php";

$message = "";

if (isset($_POST['add_train'])) {

    $train_name = $_POST['train_name'];
    $start_point = $_POST['start_point'];
    $end_point = $_POST['end_point'];
    $price = $_POST['price'];
    $total_seats = $_POST['total_seats'];

    $available_seats = $total_seats;

    $sql = "INSERT INTO trains (train_name, start_point, end_point, price, total_seats, available_seats, status)
            VALUES (?, ?, ?, ?, ?, ?, 1)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiii", $train_name, $start_point, $end_point, $price, $total_seats, $available_seats);

    if ($stmt->execute()) {
        $message = "Train added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Train</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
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
            width: 60%;
            margin: auto;
            margin-top: 30px;
            background: white;
            color: black;
            padding: 25px;
            border-radius: 10px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid gray;
        }

        .button {
            width: 100%;
            padding: 12px;
            background: cyan;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
        }

        .button:hover {
            background: #00bcd4;
        }

        a.backBtn {
            display: inline-block;
            padding: 10px 15px;
            background: #005f8f;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .msg {
            padding: 10px;
            background: #d4ffd4;
            border-left: 5px solid green;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>

</head>
<body>

<div class="header">Add New Train</div>

<div class="container">

    <a class="backBtn" href="admin_dashboard.php">← Back to Dashboard</a>

    <?php if ($message != "") { echo "<div class='msg'>{$message}</div>"; } ?>

    <form method="POST">

        <label>Train Name</label>
        <input type="text" name="train_name" required>

        <label>Start Point</label>
        <input type="text" name="start_point" required>

        <label>End Point</label>
        <input type="text" name="end_point" required>

        <label>Ticket Price</label>
        <input type="number" name="price" required>

        <label>Total Seats</label>
        <input type="number" name="total_seats" required>

        <button class="button" type="submit" name="add_train">Add Train</button>
    </form>

</div>

</body>
</html>
