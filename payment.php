<?php
require "connect.php";

// Payment page: show payment options for a given PNR
if (!isset($_GET['pnr'])) {
    die("❌ PNR not provided");
}

$pnr = $_GET['pnr'];

$sql = "SELECT * FROM bookings WHERE pnr_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $pnr);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) {
    die("❌ Booking not found for PNR: " . htmlspecialchars($pnr));
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment</title>
    <style>
        body{font-family:Arial;background:#eef2f3}
        .container{width:420px;margin:40px auto;background:white;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.08)}
        .method{background:#f7f7f7;padding:12px;border-radius:6px;margin-bottom:12px}
        button{background:#005eff;color:#fff;border:none;padding:10px 14px;border-radius:6px;cursor:pointer}
    </style>
    <script>
    function submitForm(id){
        document.getElementById('main').style.display='none';
        document.getElementById('processing').style.display='block';
        setTimeout(()=>document.getElementById(id).submit(),1200);
    }
    </script>
</head>
<body>
<div class="container" id="main">
    <h2>Payment</h2>
    <p><strong>PNR:</strong> <?= htmlspecialchars($ticket['pnr_number']) ?></p>
    <p><strong>Train:</strong> <?= htmlspecialchars($ticket['train_number']) ?> - <?= htmlspecialchars($ticket['train_name']) ?></p>
    <p><strong>Fare:</strong> ₹<?= htmlspecialchars($ticket['fare']) ?></p>

    <div class="method">
        <h4>Card Payment</h4>
        <form id="cardForm" method="POST" action="process_payment.php">
            <input type="hidden" name="pnr" value="<?= htmlspecialchars($ticket['pnr_number']) ?>">
            <input type="hidden" name="method" value="CARD">
            <label>Card Number</label><br>
            <input name="card_number" required autocomplete="off"><br>
            <label>Expiry</label><input type="month" name="card_expiry" required><br>
            <label>CVV</label><input name="card_cvv" maxlength="3" required><br><br>
            <button type="button" onclick="submitForm('cardForm')">Pay ₹<?= htmlspecialchars($ticket['fare']) ?></button>
        </form>
    </div>

    <div class="method">
        <h4>UPI</h4>
        <?php
        // Build a UPI payment payload for QR (simulated). Replace `merchant@upi` with your VPA.
        $merchant_vpa = 'merchant@upi';
        $amount = number_format((float)$ticket['fare'], 2, '.', '');
        $upi_payload = "upi://pay?pa=" . urlencode($merchant_vpa) . "&pn=" . urlencode('Railway Express') . "&am=" . urlencode($amount) . "&tn=" . urlencode('PNR:' . $ticket['pnr_number']);
        $qr_src = 'https://chart.googleapis.com/chart?chs=240x240&cht=qr&chl=' . urlencode($upi_payload);
        ?>

        <div style="display:flex;gap:12px;align-items:center">
            <div>
                <img src="<?= $qr_src ?>" alt="UPI QR" style="width:180px;border:6px solid #fff;border-radius:8px;background:#fff">
            </div>
            <div>
                <p>Scan this QR with your UPI app and pay <strong>₹<?= htmlspecialchars($ticket['fare']) ?></strong></p>
                <p><small>UPI ID: <strong><?= htmlspecialchars($merchant_vpa) ?></strong></small></p>
                <form id="upiForm" method="POST" action="process_payment.php">
                    <input type="hidden" name="pnr" value="<?= htmlspecialchars($ticket['pnr_number']) ?>">
                    <input type="hidden" name="method" value="UPI">
                    <label>Paid from (optional VPA)</label><br>
                    <input name="payer_vpa" placeholder="your@upi"><br><br>
                    <button type="button" onclick="submitForm('upiForm')">I Have Paid</button>
                </form>
            </div>
        </div>
    </div>

    <div class="method">
        <h4>Net Banking</h4>
        <form id="bankForm" method="POST" action="process_payment.php">
            <input type="hidden" name="pnr" value="<?= htmlspecialchars($ticket['pnr_number']) ?>">
            <input type="hidden" name="method" value="NETBANKING">
            <label>Select Bank</label>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:8px">
                <?php
                $banks = ['SBI'=>'sbi.png','HDFC'=>'hdfc.png','ICICI'=>'icici.png','BOB'=>'bob.png','Axis'=>'axis.png','Kotak'=>'kotak.png'];
                foreach ($banks as $bname => $logo) {
                    // logos may not exist; show as button
                    echo '<label style="display:inline-block;text-align:center;width:110px"><input type="radio" name="bank_name" value="'.htmlspecialchars($bname).'" required style="display:none">'
                        . '<div style="padding:8px;border:1px solid #ddd;border-radius:8px;background:#fff;color:#000;cursor:pointer">'
                        . htmlspecialchars($bname) . '</div></label>';
                }
                ?>
            </div>
            <br>
            <button type="button" onclick="submitForm('bankForm')">Proceed to NetBanking (₹<?= htmlspecialchars($ticket['fare']) ?>)</button>
        </form>
    </div>

</div>
<div id="processing" style="display:none;text-align:center;margin-top:40px">
    <h3>Processing payment...</h3>
    <div style="width:48px;height:48px;border:4px solid #ccc;border-top:4px solid #005eff;border-radius:50%;margin:20px auto;animation:spin 1s linear infinite"></div>
</div>
<style>@keyframes spin{100%{transform:rotate(360deg)}}</style>
</body>
</html>
