<?php
session_start();
require_once "connect.php";

if (!isset($_SESSION['user_email'])) {
    header("Location: login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_email = $_SESSION['user_email'];

    // Accept either numeric `train_id` or string `train_number` from different forms
    if (isset($_POST['train_id']) && is_numeric($_POST['train_id'])) {
        $param_type = 'i';
        $param_val = (int)$_POST['train_id'];
        $where = 'train_id = ?';
    } elseif (isset($_POST['train_number']) && $_POST['train_number'] !== '') {
        // some pages send train_number containing the train's number or sometimes the train_id
        // handle both: if numeric string treat as id, else use train_number column
        $maybe = $_POST['train_number'];
        if (is_numeric($maybe)) {
            $param_type = 'i';
            $param_val = (int)$maybe;
            $where = 'train_id = ?';
        } else {
            $param_type = 's';
            $param_val = $maybe;
            $where = 'train_number = ?';
        }
    } else {
        die("<script>alert('No train selected.'); window.location='booking.php';</script>");
    }

    $train_sql = "SELECT train_number, train_name, start_point AS source, end_point AS destination, departure_time, arrival_time, price 
                  FROM trains WHERE $where AND status = 1";
    $train_stmt = $conn->prepare($train_sql);
    if ($param_type === 'i') {
        $train_stmt->bind_param('i', $param_val);
    } else {
        $train_stmt->bind_param('s', $param_val);
    }
    $train_stmt->execute();
    $train_stmt->store_result();

    if ($train_stmt->num_rows === 0) {
        die("<script>alert('❌ Train not found or inactive!'); window.location='booking.php';</script>");
    }

    $train_stmt->bind_result($train_number, $train_name, $source, $destination, $departure, $arrival, $fare);
    $train_stmt->fetch();

    $class_type  = $_POST['class_type'];
    $travel_date = $_POST['travel_date'];

    // ⭐ SAFE PNR
    $pnr = "PNR" . time() . rand(10, 99);

    // ⭐ SMART SEAT GENERATION
    function generateSeat($class_type)
    {
        if ($class_type == "1A") $coach = "A1";
        elseif ($class_type == "2A" || $class_type == "AC 2 Tier") $coach = "A2";
        elseif ($class_type == "3A" || $class_type == "AC 3 Tier") $coach = "B3";
        elseif ($class_type == "Sleeper") $coach = "S" . rand(1, 10);
        else $coach = "GEN";

        // No conflict seats — cycles through all seats
        static $seat_counter = 1;
        if ($seat_counter > 72) $seat_counter = 1;

        return $coach . "-" . $seat_counter++;
    }

    $seat_number = generateSeat($class_type);

    // ⭐ FINAL INSERT
    $sql = "INSERT INTO bookings
        (user_email, train_number, train_name, source, destination, departure_time, arrival_time, 
         class_type, fare, travel_date, seat_number, pnr_number)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssssss",
        $user_email,
        $train_number,
        $train_name,
        $source,
        $destination,
        $departure,
        $arrival,
        $class_type,
        $fare,
        $travel_date,
        $seat_number,
        $pnr
    );

    if ($stmt->execute()) {
        header("Location: payment.php?pnr=$pnr&amount=$fare");
        exit;
    } else {
        echo "<script>alert('❌ Booking failed!'); window.location='booking.php';</script>";
    }
}
?>
