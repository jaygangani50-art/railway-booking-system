<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

require "connect.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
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

        .action-btn {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
        }

        .edit {
            background: green;
        }

        .delete {
            background: red;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="header">Admin Dashboard</div>

<div class="container">
    <h2>Welcome, Admin</h2>

    <!-- Main Buttons -->
    <a class="button" href="add_train.php">Add New Train</a>
    <a class="button" href="view_users.php">View Users</a>
    <a class="button" href="view_bookings.php">View Bookings</a>
    <a class="button" href="logout.php">Logout</a>

    <h2>Train List</h2>

    <?php
    $sql = "SELECT * FROM trains WHERE status = 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Train Name</th>
                <th>From</th>
                <th>To</th>
                <th>Price</th>
                <th>Total Seats</th>
                <th>Available Seats</th>
                <th>Actions</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['train_id']}</td>
                    <td>{$row['train_name']}</td>
                    <td>{$row['start_point']}</td>
                    <td>{$row['end_point']}</td>
                    <td>{$row['price']}</td>
                    <td>{$row['total_seats']}</td>
                    <td>{$row['available_seats']}</td>
                    <td>
                        <a class='action-btn edit' href='update_train.php?id={$row['train_id']}'>Edit</a>
                        <a class='action-btn delete' href='delete_train.php?id={$row['train_id']}'
                           onclick=\"return confirm('Are you sure you want to delete this train?')\">Delete</a>
                    </td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No trains found.</p>";
    }
    ?>
</div>

</body>
</html>
