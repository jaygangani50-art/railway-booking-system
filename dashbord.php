<?php
session_start();
require_once "connect.php";

if (!isset($_SESSION['user_email'])) {
    header("Location: login.html");
    exit;
}

$user_email = $_SESSION['user_email'];

// ✅ Fetch user info
$sql = "SELECT full_name, email_address, phone_number, age, gender FROM user WHERE email_address = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Railway Express</title>
<link rel="stylesheet" href="styles.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Recent bookings card: light card with dark text so entries are readable */
        .recent-card{
            background:#ffffff; /* white card */
            color:#111;
            padding:16px;
            border-radius:10px;
            box-shadow:0 8px 24px rgba(2,6,23,0.08);
            overflow:auto;
        }
        .recent-card table{width:100%; border-collapse:collapse; margin-top:8px; font-size:14px}
        .recent-card th{background:transparent; color:#333; text-align:left; padding:8px; font-weight:700}
        .recent-card td{padding:8px; color:#111; vertical-align:middle}
        /* Allow long text to wrap within the cell instead of overflowing */
        .recent-card td, .recent-card th { word-break:break-word; white-space:normal }
        .recent-card .no-bookings{color:#666}
        .recent-card td:nth-child(2){white-space:normal}
        @media (max-width:800px){ .recent-card th, .recent-card td{font-size:13px;padding:6px} }
    </style>
</head>

<body>
    <!-- ✅ Animated Background -->
    <div class="animated-bg">
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
        </div>
    </div>

    <div class="container">
        <!-- ✅ Header Section -->
        <header class="header fade-in">
            <div class="logo">
                <i class="fas fa-train train-icon"></i>
                <h1>Railway Express</h1>
            </div>
            <nav class="nav">
                <span class="welcome-message">
                    Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!
                </span>
                <a href="booking.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Book Ticket
                </a>
                <a href="profile.html" class="btn btn-outline">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="logout.php" class="btn btn-outline glow-on-hover">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </header>

        <!-- ✅ Main Dashboard -->
        <main class="dashboard fade-in">
            <div class="dashboard-grid">

                <!-- ✅ 1. User Profile -->
                <div class="user-info card-hover">
                    <div class="card-header">
                        <i class="fas fa-user-circle"></i>
                        <h2>User Profile</h2>
                    </div>
                    <div class="user-details">
                        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email_address']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone_number']); ?></p>
                        <p><strong>Age:</strong> <?php echo htmlspecialchars($user['age']); ?></p>
                        <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
                    </div>
                    <a href="profile.html" class="btn btn-outline btn-small">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                </div>

                <!-- ✅ 2. Quick Booking -->
                <div class="booking-section card-hover">
                    <div class="card-header">
                        <i class="fas fa-ticket-alt"></i>
                        <h2>Quick Booking</h2>
                    </div>
                    <p>Book your next journey with ease and get instant confirmation.</p>
                    <a href="booking.php" class="btn btn-primary pulse-btn">
                        <i class="fas fa-plus"></i> Book New Ticket
                    </a>
                </div>

                <!-- ✅ 3. Recent Bookings -->
                <div class="recent-bookings card-hover">
                    <div class="card-header">
                        <i class="fas fa-history"></i>
                        <h2>Recent Bookings</h2>
                    </div>
                    <div class="booking-list">
                        <div class="recent-card">
                        <?php
                        // Allow toggling: show today's bookings or recent bookings
                        $filter = isset($_GET['filter']) && $_GET['filter'] === 'today' ? 'today' : 'recent';
                        echo '<div style="margin-bottom:8px">';
                        echo '<a class="btn btn-outline btn-small" href="dashbord.php?filter=recent" style="margin-right:8px;">Recent</a>';
                        echo '<a class="btn btn-outline btn-small" href="dashbord.php?filter=today">Today</a>';
                        echo '</div>';

                        if ($filter === 'today') {
                            // Show bookings where travel_date is today
                            $sql = "SELECT pnr_number, train_number, train_name, travel_date, seat_number, fare FROM bookings WHERE user_email = ? AND DATE(travel_date) = CURDATE() ORDER BY travel_date DESC";
                        } else {
                            // Show last 5 bookings
                            $sql = "SELECT pnr_number, train_number, train_name, travel_date, seat_number, fare FROM bookings WHERE user_email = ? ORDER BY travel_date DESC LIMIT 5";
                        }
                        $bst = $conn->prepare($sql);
                        if ($bst) {
                            $bst->bind_param('s', $user_email);
                            $bst->execute();
                            $bres = $bst->get_result();
                            if ($bres && $bres->num_rows > 0) {
                                echo '<table>';
                                echo '<tr><th>PNR</th><th>Train</th><th style="text-align:center">Date</th><th style="text-align:center">Seat</th><th style="text-align:center">Fare</th></tr>';
                                while ($b = $bres->fetch_assoc()) {
                                    echo '<tr>';
                                    echo '<td>' . htmlspecialchars($b['pnr_number']) . '</td>';
                                    echo '<td>' . htmlspecialchars($b['train_number'] . ' - ' . $b['train_name']) . '</td>';
                                    echo '<td style="text-align:center">' . htmlspecialchars($b['travel_date']) . '</td>';
                                    echo '<td style="text-align:center">' . htmlspecialchars($b['seat_number'] ?? 'N/A') . '</td>';
                                    echo '<td style="text-align:center">₹' . htmlspecialchars($b['fare'] ?? '0') . '</td>';
                                    echo '</tr>';
                                }
                                echo '</table>';
                            } else {
                                echo '<p class="no-bookings">No recent bookings yet.</p>';
                            }
                            $bst->close();
                        } else {
                            echo '<p style="color:#ffdddd">Error loading bookings: ' . htmlspecialchars($conn->error) . '</p>';
                        }
                        ?>
                        </div>
                    </div>
                    <a href="my_bookings.php" class="btn btn-outline btn-small" style="margin-top: 1rem;">
                        <i class="fas fa-list"></i> View All Bookings
                    </a>
                </div>

                <!-- ✅ 4. Quick Actions -->
                <div class="quick-actions card-hover">
                    <div class="card-header">
                        <i class="fas fa-bolt"></i>
                        <h2>Quick Actions</h2>
                    </div>
                    <div class="action-buttons">
                        <button class="action-btn" onclick="openPNRPopup()">
                            <i class="fas fa-search"></i>
                            <span>Check PNR</span>
                        </button>
                        <button class="action-btn" onclick="alert('🚉 Live Train Status feature coming soon!')">
                            <i class="fas fa-clock"></i>
                            <span>Live Status</span>
                        </button>
                        <button class="action-btn" onclick="window.location.href='booking.php'">
                            <i class="fas fa-map-marked-alt"></i>
                            <span>Find Trains</span>
                        </button>
                        <button class="action-btn" onclick="alert('📞 Contact support@railway.com')">
                            <i class="fas fa-headset"></i>
                            <span>Support</span>
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- ✅ PNR Popup -->
    <div id="pnrPopup">
        <div class="pnr-box">
            <button class="close-btn" onclick="closePNRPopup()">✖</button>
            <h2><i class="fas fa-search"></i> Check PNR Status</h2>
            <input type="text" id="pnrInput" placeholder="Enter 10-digit PNR number">
            <button onclick="checkPNR()">Check Status</button>
            <div id="pnrResult" style="margin-top:10px; color:#333;"></div>
        </div>
    </div>

      <script>
      function openPNRPopup(){document.getElementById('pnrPopup').style.display='flex'}
      function closePNRPopup(){document.getElementById('pnrPopup').style.display='none'}
      function checkPNR(){const pnr=document.getElementById('pnrInput').value.trim();const resultBox=document.getElementById('pnrResult');if(pnr===''){resultBox.innerHTML="<p style='color:red'>⚠️ Please enter a valid PNR number.</p>";return;}resultBox.innerHTML='<p style="color:#666">Checking…</p>';fetch('pnr_status.php?format=json&pnr='+encodeURIComponent(pnr),{headers:{'Accept':'application/json'}}).then(r=>r.json()).then(data=>{if(data&&data.ok){resultBox.innerHTML='<div style="padding:10px;background:#f6f8fa;border-radius:6px"><div><strong>PNR:</strong> '+escapeHtml(data.pnr)+'</div><div><strong>Train:</strong> '+escapeHtml(data.train||'N/A')+'</div><div><strong>Seat:</strong> '+escapeHtml(data.seat||'N/A')+'</div><div><strong>Date:</strong> '+escapeHtml(data.travel_date||'N/A')+'</div><div><strong>Status:</strong> '+escapeHtml(data.status||'Unknown')+'</div></div>'}else if(data&&data.message){resultBox.innerHTML='<div style="color:crimson">'+escapeHtml(data.message)+'</div>'}else{resultBox.innerHTML='<div style="color:crimson">PNR status unavailable</div>'}}).catch(err=>{console.error(err);resultBox.innerHTML='<p style="color:red">Error fetching PNR status.</p>'})}
      function escapeHtml(s){if(!s) return'';return String(s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c]})}
      </script>
    <!-- External dashboard scripts (from dashbord.html) -->
    <script src="auth.js"></script>
    <script src="animations.js"></script>
    <script src="dashboard.js"></script>
    <?php
    // Close connection at the end of the page to allow multiple queries above
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
    ?>
</body>
</html>
