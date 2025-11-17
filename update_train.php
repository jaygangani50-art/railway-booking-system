<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

require "connect.php";

$message = "";

// Step 1: Get train details by ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM trains WHERE train_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $train = $stmt->get_result()->fetch_assoc();

    if (!$train) {
        die("Invalid Train ID!");
    }
}

// Step 2: Update train on submit
if (isset($_POST['update_train'])) {

    $id = $_POST['id'];
    $train_name = $_POST['train_name'];
    $start_point = $_POST['start_point'];
    $end_point = $_POST['end_point'];
    $price = $_POST['price'];
    $total_seats = $_POST['total_seats'];
    $available_seats = $_POST['available_seats'];

    $sql = "UPDATE trains 
            SET train_name=?, start_point=?, end_point=?, price=?, total_seats=?, available_seats=? 
            WHERE train_id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiiii", $train_name, $start_point, $end_point, $price, $total_seats, $available_seats, $id);

    if ($stmt->execute()) {
        $message = "Train Updated Successfully!";
    } else {
        $message = "Update Error!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Train</title>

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

        input {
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
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>

</head>
<body>

<div class="header">Update Train</div>

<div class="container">

    <a class="backBtn" href="admin_dashboard.php">← Back to Dashboard</a>

    <?php if ($message != "") echo "<div class='msg'>$message</div>"; ?>

    <form method="POST">

        <input type="hidden" name="id" value="<?php echo $train['train_id']; ?>">

        <label>Train Name</label>
        <input type="text" name="train_name" value="<?php echo $train['train_name']; ?>" required>

        <label>Start Point</label>
        <input type="text" name="start_point" value="<?php echo $train['start_point']; ?>" required>

        <label>End Point</label>
        <input type="text" name="end_point" value="<?php echo $train['end_point']; ?>" required>

        <label>Ticket Price</label>
        <input type="number" name="price" value="<?php echo $train['price']; ?>" required>

        <label>Total Seats</label>
        <input type="number" name="total_seats" value="<?php echo $train['total_seats']; ?>" required>

        <label>Available Seats</label>
        <input type="number" name="available_seats" value="<?php echo $train['available_seats']; ?>" required>

        <button class="button" type="submit" name="update_train">Update Train</button>

    </form>

</div>

</body>
</html>
