<?php
require_once "connect.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pnr = $_GET['pnr'] ?? '';

if (!$pnr) {
    echo "<h3 style='color:red;text-align:center;'>❌ Please enter a valid PNR number!</h3>";
    exit;
}

// Searching PNR in bookings table (correct table)
$sql = "SELECT * FROM bookings WHERE pnr_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $pnr);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $b = $result->fetch_assoc();

    echo "
    <div style='max-width:650px;margin:auto;background:#fff;padding:25px;
    border-radius:12px;text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    font-family:Arial;'>

    <h2 style='color:#00416A;'>🚉 PNR Status Found</h2>
    <hr>

    <p><strong>PNR:</strong> {$b['pnr_number']}</p>
    <p><strong>User:</strong> {$b['user_email']}</p>
    <p><strong>Train Number:</strong> {$b['train_number']}</p>
    <p><strong>Train Name:</strong> {$b['train_name']}</p>
    <p><strong>From:</strong> {$b['source']}</p>
    <p><strong>To:</strong> {$b['destination']}</p>
    <p><strong>Departure:</strong> {$b['departure_time']}</p>
    <p><strong>Arrival:</strong> {$b['arrival_time']}</p>
    <p><strong>Class:</strong> {$b['class_type']}</p>
    <p><strong>Seat Number:</strong> {$b['seat_number']}</p>
    <p><strong>Fare:</strong> ₹{$b['fare']}</p>
    <p><strong>Travel Date:</strong> {$b['travel_date']}</p>

    <a href='dashbord.php' 
       style='display:inline-block;margin-top:20px;padding:10px 20px;
       background:#00416A;color:white;border-radius:8px;text-decoration:none;'>
       ⬅ Back to Dashboard
    </a>
    </div>";
} else {

    echo "
    <h3 style='color:red;text-align:center;'>❌ No record found for PNR: $pnr</h3>
    <p style='text-align:center;'>
    <a href='dashbord.php'
       style='text-decoration:none;color:#00416A;font-size:18px;'>⬅ Back to Dashboard</a>
    </p>";
}
?>
