<?php
// booking_logic.php
// Extracted backend logic for booking.php
// Expects: $conn (mysqli), $user_email (from session)

$serverError = '';
$filtered_trains = [];

/* -------------------------
   Handle search (DB-driven)
   ------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'search') {
    $from = trim($_POST['from'] ?? '');
    $to   = trim($_POST['to'] ?? '');
    $date = $_POST['travel_date'] ?? date('Y-m-d');

    // Build query with optional filters
    $sql = "SELECT * FROM trains WHERE status = 1";
    $params = [];
    $types = '';

    if ($from !== '') {
        $sql .= " AND LOWER(start_point) = LOWER(?)";
        $types .= 's';
        $params[] = $from;
    }
    if ($to !== '') {
        $sql .= " AND LOWER(end_point) = LOWER(?)";
        $types .= 's';
        $params[] = $to;
    }

    $sql .= " ORDER BY train_name ASC";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) {
            // provide a consistent array structure for front-end
            $filtered_trains[] = [
                'train_id' => $r['train_id'],
                'train_number' => $r['train_number'] ?? $r['train_id'],
                'train_name' => $r['train_name'],
                'start_point' => $r['start_point'],
                'end_point' => $r['end_point'],
                'departure_time' => $r['departure_time'] ?? '',
                'arrival_time' => $r['arrival_time'] ?? '',
                'price' => $r['price'],
                'total_seats' => $r['total_seats'] ?? 0,
                'available_seats' => $r['available_seats'] ?? 0
            ];
        }
        $stmt->close();
    } else {
        $serverError = "DB error (search): " . $conn->error;
    }
} else {
    // If user clicked "Show All"
    if (isset($_POST['show_all'])) {
        $sql = "SELECT * FROM trains WHERE status = 1 ORDER BY train_name ASC";
        $res = $conn->query($sql);
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $filtered_trains[] = [
                    'train_id' => $r['train_id'],
                    'train_number' => $r['train_number'] ?? $r['train_id'],
                    'train_name' => $r['train_name'],
                    'start_point' => $r['start_point'],
                    'end_point' => $r['end_point'],
                    'departure_time' => $r['departure_time'] ?? '',
                    'arrival_time' => $r['arrival_time'] ?? '',
                    'price' => $r['price'],
                    'total_seats' => $r['total_seats'] ?? 0,
                    'available_seats' => $r['available_seats'] ?? 0
                ];
            }
        } else {
            $serverError = "DB error (show all): " . $conn->error;
        }
    }
}


/* -------------------------
   Handle final booking (payment already validated client-side)
   - seat assignment (server-side)
   - decrement available_seats
   - insert into bookings
   ------------------------- */
if (isset($_POST['action']) && $_POST['action'] === 'final_submit') {
    // gather server-side posted fields
    $train_id       = $_POST['train_number'] ?? '';
    $train_name     = $_POST['train_name'] ?? '';
    $source         = $_POST['source'] ?? '';
    $destination    = $_POST['destination'] ?? '';
    $departure_time = $_POST['departure_time'] ?? '';
    $arrival_time   = $_POST['arrival_time'] ?? '';
    $fare           = floatval($_POST['fare'] ?? 0);
    $travel_date    = $_POST['travel_date'] ?? '';
    $class_type     = $_POST['class_type'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';

    // Basic validation
    if (!$train_id || !$travel_date || !$class_type) {
        $serverError = "Invalid booking details. Please try again.";
    } else {
        // Validate payment method details (server re-validation)
        $payment_ok = false;
        if ($payment_method === 'card') {
            $card_number = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
            $card_name   = trim($_POST['card_name'] ?? '');
            $card_exp    = trim($_POST['card_exp'] ?? '');
            $card_cvv    = trim($_POST['card_cvv'] ?? '');

            if (!preg_match('/^\d{13,19}$/', $card_number)) $serverError = "Enter a valid card number (13-19 digits).";
            elseif (!preg_match('/^[A-Za-z\s]{2,50}$/', $card_name)) $serverError = "Enter cardholder name.";
            elseif (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $card_exp)) $serverError = "Expiry must be MM/YY.";
            elseif (!preg_match('/^\d{3,4}$/', $card_cvv)) $serverError = "CVV must be 3 or 4 digits.";
            else $payment_ok = true;
        } elseif ($payment_method === 'upi') {
            $upi_id = trim($_POST['upi_id'] ?? '');
            if (!preg_match('/^[\w.\-]{2,}@[a-zA-Z]{2,}$/', $upi_id)) $serverError = "Enter a valid UPI ID (example@bank).";
            else $payment_ok = true;
        } elseif ($payment_method === 'netbank') {
            $bank = trim($_POST['bank_select'] ?? '');
            if ($bank === '') $serverError = "Select a bank for Netbanking.";
            else $payment_ok = true;
        } else {
            $serverError = "Select a payment method.";
        }

        if ($payment_ok) {
            // Fetch train record and available seats (use train_id)
           $trainRow = null;
           $sql = "SELECT * FROM trains WHERE train_id = ? AND status = 1 LIMIT 1";
           $stmt = $conn->prepare($sql);
           if ($stmt) {
               $stmt->bind_param("i", $train_id);
               $stmt->execute();
               $res = $stmt->get_result();
               $trainRow = $res->fetch_assoc();
               $stmt->close();
           }

           if (!$trainRow) {
               $serverError = "Selected train not available.";
           } else {
               $avail = intval($trainRow['available_seats'] ?? 0);
               $total = intval($trainRow['total_seats'] ?? 0);

               if ($avail <= 0) {
                   $serverError = "No seats available.";
               } else {
                   $seat_number = strval($total - $avail + 1);
                   $new_avail = $avail - 1;

                   $updateSql = "UPDATE trains SET available_seats = ? WHERE train_id = ? AND available_seats = ?";
                   $ustmt = $conn->prepare($updateSql);
                   if ($ustmt) {
                       $ustmt->bind_param("iii", $new_avail, $train_id, $avail);
                       $okUpdate = $ustmt->execute();
                       $affected = $ustmt->affected_rows;
                       $ustmt->close();

                       if (!$okUpdate || $affected === 0) {
                           $serverError = "Someone booked this seat just now. Try again.";
                       } else {
                           $pnr_number = "PNR" . rand(1000000000, 9999999999);

                           $insertQuery = "INSERT INTO bookings 
                               (user_email, train_number, train_name, source, destination, departure_time, arrival_time, class_type, fare, travel_date, seat_number, pnr_number)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                           $istmt = $conn->prepare($insertQuery);
                           if ($istmt) {
                               $train_number_val = $trainRow['train_number'];
                               $istmt->bind_param("sssssssssdss",
                                   $user_email,
                                   $train_number_val,
                                   $train_name,
                                   $source,
                                   $destination,
                                   $departure_time,
                                   $arrival_time,
                                   $class_type,
                                   $fare,
                                   $travel_date,
                                   $seat_number,
                                   $pnr_number
                               );

                               if ($istmt->execute()) {
                                   echo "<script>alert('Payment Success!\\nPNR: $pnr_number\\nSeat: $seat_number'); 
                                   window.location='dashboard.php';</script>";
                                   exit;
                               } else {
                                   $serverError = "Insert failed: " . $conn->error;
                               }
                           }
                       }
                   }
               }
           }
        }
    }
}

?>
