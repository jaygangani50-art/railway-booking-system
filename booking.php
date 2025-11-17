<?php
// booking.php — updated: DB-driven trains, seat assignment, improved payment UI + validation
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

session_start();
require_once "connect.php";

if (!isset($_SESSION['user_email'])) {
  header("Location: login.html");
  exit;
}
$user_email = $_SESSION['user_email'];

// include extracted booking logic
require_once __DIR__ . '/booking_logic.php';
?>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Booking — Railway Express</title>
<link rel="stylesheet" href="styles.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
:root{--p:#00416A;--accent:#0078AA;}
body{font-family:'Poppins',sans-serif;margin:0;background:linear-gradient(135deg,var(--p),#E4E5E6);color:#222;-webkit-font-smoothing:antialiased;}
.container{max-width:1150px;margin:36px auto;padding:20px;position:relative;z-index:2;}
.card{background:rgba(255,255,255,0.96);border-radius:14px;padding:18px;box-shadow:0 12px 30px rgba(0,0,0,0.14);border:1px solid rgba(255,255,255,0.5);animation:fadeIn .35s ease;}
@keyframes fadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
.header{display:flex;align-items:center;gap:12px;margin-bottom:12px;}
.header h1{margin:0;color:var(--p);}
.sub{color:#555;margin-bottom:14px;}
.search-row{display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:center;margin-bottom:12px;}
select,input[type="date"],button{padding:10px 12px;border-radius:10px;border:1px solid #ddd;font-size:14px;}
.btn-primary{background:var(--p);color:#fff;border:none;cursor:pointer;padding:10px 14px;border-radius:10px;}
.btn-outline{background:transparent;border:1px solid rgba(0,0,0,0.08);color:var(--p);padding:10px 12px;border-radius:10px;}
.trains{width:100%;border-collapse:collapse;margin-top:12px;}
.trains th{background:var(--p);color:#fff;padding:12px;text-align:center;}
.trains td{padding:12px;text-align:center;border-bottom:1px solid #eee;vertical-align:middle;}
.small{font-size:13px;color:#666;margin-top:6px}
.action-cell{white-space:nowrap;}
.book-btn{display:inline-block;padding:8px 12px;background:var(--accent);color:#fff;border:none;border-radius:8px;cursor:pointer;box-shadow:0 8px 20px rgba(0,0,0,0.08);}
.book-btn:hover{background:var(--p);}

/* Quick book compact button */
.quick-btn{min-width:140px;padding:8px 12px;height:40px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;background:transparent;border:1px solid rgba(0,0,0,0.08);color:var(--p);cursor:pointer;font-size:14px}
.quick-btn:hover{background:rgba(0,0,0,0.03)}

/* Payment step area (hidden until a train selected) */
#paymentStep{margin-top:18px;border-top:1px solid #f0f0f0;padding-top:16px;display:none;opacity:0;transition:all .25s ease}
#paymentStep.visible{display:block;opacity:1}
.payment-choices{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:10px;}
.paybox{background:#f8fafb;padding:12px;border-radius:10px;border:1px solid #e6eef3;}
.paybox h4{margin:0 0 8px 0;color:var(--p)}
.pay-input{display:block;width:100%;padding:10px;margin:6px 0;border-radius:8px;border:1px solid #ddd}
.submit-pay{background:var(--p);color:#fff;padding:10px 14px;border-radius:10px;border:none;cursor:pointer;margin-top:8px}

/* Card mini-format helper */
#cardPreview{background:#0b4b62;color:#fff;padding:12px;border-radius:10px;margin-bottom:8px;font-family:monospace}
#upiQR{background:#fff;border:1px dashed #ddd;padding:12px;border-radius:8px;text-align:center;color:#444}

/* Notification */
.error{background:#ffecec;border:1px solid #f5c2c2;color:#b80000;padding:10px;border-radius:8px;margin:8px 0}

/* responsive */
@media (max-width:860px){
  .search-row{flex-direction:column;gap:8px;}
  .trains td{font-size:14px}
}
</style>
</head>
<body>
  <div class="container">
    <div class="card">
      <div class="header">
        <i class="fas fa-train" style="font-size:28px;color:var(--p)"></i>
        <div>
          <h1>Book Tickets — Railway Express</h1>
          <div class="sub">Search → Select → Payment → Confirm</div>
        </div>
      </div>

      <!-- QUICK BOOKING: popular city pairs (compact: icon-only, tooltip shows route) -->
      <!--<div class="quick-book" style="margin:10px 0 16px;text-align:center">
        <div style="font-weight:600;color:#333;margin-bottom:8px">Quick Book — Popular Routes</div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center">
          <button type="button" class="quick-btn" title="Mumbai → Pune" aria-label="Mumbai to Pune" onclick="quickFill('Mumbai','Pune')">Mumbai → Pune</button>
          <button type="button" class="quick-btn" title="Pune → Mumbai" aria-label="Pune to Mumbai" onclick="quickFill('Pune','Mumbai')">Pune → Mumbai</button>
          <button type="button" class="quick-btn" title="Mumbai → Goa" aria-label="Mumbai to Goa" onclick="quickFill('Mumbai','Goa')">Mumbai → Goa</button>
          <button type="button" class="quick-btn" title="Pune → Nagpur" aria-label="Pune to Nagpur" onclick="quickFill('Pune','Nagpur')">Pune → Nagpur</button>
          <button type="button" class="quick-btn" title="Mumbai → Nashik" aria-label="Mumbai to Nashik" onclick="quickFill('Mumbai','Nashik')">Mumbai → Nashik</button>
          <button type="button" class="quick-btn" title="Pune → Kolhapur" aria-label="Pune to Kolhapur" onclick="quickFill('Pune','Kolhapur')">Pune → Kolhapur</button>
          <button type="button" class="quick-btn" title="Surat → Goa" aria-label="Surat to Goa" onclick="quickFill('Surat','Goa')">Surat → Goa</button>
          <button type="button" class="quick-btn" title="Ahmedabad → Surat" aria-label="Ahmedabad to Surat" onclick="quickFill('Ahmedabad','Surat')">Ahmedabad → Surat</button>
          <button type="button" class="quick-btn" title="Chennai → Vishakhapatnam" aria-label="Chennai to Vishakhapatnam" onclick="quickFill('Chennai','Vishakhapatnam')">Chennai → Vishakhapatnam</button>
          <button type="button" class="quick-btn" title="Hyderabad → Delhi" aria-label="Hyderabad to Delhi" onclick="quickFill('Hyderabad','Delhi')">Hyderabad → Delhi</button>
        </div>
      </div>-->

      <?php if ($serverError): ?>
        <div class="error"><?php echo htmlspecialchars($serverError); ?></div>
      <?php endif; ?>

      <!-- SEARCH FORM (action posts to same page) -->
      <form method="POST" class="search-row" id="searchForm" autocomplete="off">
        <input type="hidden" name="action" value="search">
        <?php
          // Build a combined city list: default popular cities + cities from trains table (start/end)
          $default_cities = [
            'Mumbai','Pune','Goa','Nagpur','Nashik','Kolhapur','Surat','Ahmedabad','Chennai','Hyderabad',
            'Delhi','Bengaluru','Kolkata','Lucknow','Jaipur','Vijayawada','Visakhapatnam','Bhopal','Indore','Patna'
          ];

          $cities_from_db = [];
          $r1 = $conn->query("SELECT DISTINCT start_point FROM trains WHERE status=1");
          if($r1 && $r1->num_rows > 0){
            while($row = $r1->fetch_assoc()) $cities_from_db[] = $row['start_point'];
          }
          $r2 = $conn->query("SELECT DISTINCT end_point FROM trains WHERE status=1");
          if($r2 && $r2->num_rows > 0){
            while($row = $r2->fetch_assoc()) $cities_from_db[] = $row['end_point'];
          }

          $cities = array_unique(array_merge($default_cities, $cities_from_db));
          // normalize and sort
          foreach($cities as &$c) $c = trim($c);
          unset($c);
          sort($cities, SORT_STRING);
        ?>

        <select name="from" required>
          <option value="" disabled selected hidden></option>
          <?php foreach($cities as $c){ $v = htmlspecialchars($c); echo "<option value=\"{$v}\">{$v}</option>"; } ?>
        </select>

        <select name="to" required>
          <option value="" disabled selected hidden></option>
          <?php foreach($cities as $c){ $v = htmlspecialchars($c); echo "<option value=\"{$v}\">{$v}</option>"; } ?>
        </select>

        <input type="date" name="travel_date" value="<?php echo date('Y-m-d'); ?>">

        <button class="btn-primary" type="submit">Search</button>
        <button class="btn-outline" type="submit" name="show_all">Show All</button>
      </form>

      <!-- TRAIN RESULTS -->
      <?php if (!empty($filtered_trains)): ?>
        <table class="trains" id="resultsTable">
          <thead>
            <tr>
              <th>Train No</th><th>Train Name</th><th>From</th><th>To</th><th>Dep</th><th>Arr</th><th>Fare</th><th>Seats</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($filtered_trains as $t): ?>
              <tr>
                <td><?php echo htmlspecialchars($t['train_number']); ?></td>
                <td>
                  <strong><?php echo htmlspecialchars($t['train_name']); ?></strong>
                </td>
                <td><?php echo htmlspecialchars($t['start_point']); ?></td>
                <td><?php echo htmlspecialchars($t['end_point']); ?></td>
                <td><?php echo htmlspecialchars($t['departure_time']); ?></td>
                <td><?php echo htmlspecialchars($t['arrival_time']); ?></td>
                <td>₹<?php echo number_format($t['price'],2); ?></td>
                <td><?php echo intval($t['available_seats']) . " / " . intval($t['total_seats']); ?></td>
                <td class="action-cell">
                  <form onsubmit="return false" data-embedded-form>
                    <!-- we keep train_id inside train_number hidden for compatibility with front-end -->
                    <input type="hidden" name="train_number" value="<?php echo htmlspecialchars($t['train_id']); ?>">
                    <input type="hidden" name="train_name" value="<?php echo htmlspecialchars($t['train_name']); ?>">
                    <input type="hidden" name="source" value="<?php echo htmlspecialchars($t['start_point']); ?>">
                    <input type="hidden" name="destination" value="<?php echo htmlspecialchars($t['end_point']); ?>">
                    <input type="hidden" name="departure_time" value="<?php echo htmlspecialchars($t['departure_time']); ?>">
                    <input type="hidden" name="arrival_time" value="<?php echo htmlspecialchars($t['arrival_time']); ?>">
                    <input type="hidden" name="fare" value="<?php echo htmlspecialchars($t['price']); ?>">
                    <select name="class_type" required style="padding:8px;border-radius:8px;">
                      <option value="">Select</option>
                      <option value="Sleeper">Sleeper</option>
                      <option value="3A">3A</option>
                      <option value="2A">2A</option>
                      <option value="1A">1A</option>
                      <option value="CC">CC</option>
                    </select>
                    <button class="book-btn" onclick="selectTrain(this)">Book</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php elseif (isset($_POST['action']) && $_POST['action']=='search' || isset($_POST['show_all'])): ?>
        <div style="text-align:center;margin-top:12px;color:#c0392b">No trains matched your search.</div>
      <?php else: ?>
        <div style="text-align:center;margin-top:12px;color:#555">Search trains using the form above.</div>
      <?php endif; ?>

      <!-- PAYMENT STEP (same page, initially hidden) -->
      <div id="paymentStep">
        <div id="selectedInfo" class="paybox" style="margin-bottom:12px;display:none"></div>

        <div class="paybox" id="paymentBox" style="display:none">
          <h4>Payment</h4>
          <div style="font-size:14px;color:#444;margin-bottom:8px">Choose payment method & enter details below.</div>

          <div class="payment-choices">
            <label style="display:flex;gap:8px;align-items:center;">
              <input type="radio" name="paymethod" value="card" onchange="showPayMethod('card')"> Card
            </label>
            <label style="display:flex;gap:8px;align-items:center;">
              <input type="radio" name="paymethod" value="upi" onchange="showPayMethod('upi')"> UPI
            </label>
            <label style="display:flex;gap:8px;align-items:center;">
              <input type="radio" name="paymethod" value="netbank" onchange="showPayMethod('netbank')"> Netbanking
            </label>
          </div>

          <div id="cardPreview" style="display:none">
            <div id="cardNumberPreview">•••• •••• •••• ••••</div>
            <div id="cardNamePreview" style="font-size:13px;margin-top:6px">CARDHOLDER</div>
            <div id="cardExpPreview" style="font-size:13px;margin-top:4px">MM/YY</div>
          </div>

          <!-- CARD -->
          <div id="cardForm" style="display:none;margin-top:8px">
            <input class="pay-input" type="text" id="card_number" placeholder="Card Number (13-19 digits)" maxlength="23" oninput="formatCard(this)">
            <input class="pay-input" type="text" id="card_name" placeholder="Cardholder Name" oninput="updateCardPreview()">
            <div style="display:flex;gap:8px;">
              <input class="pay-input" style="flex:1" type="text" id="card_exp" placeholder="Expiry (MM/YY)" maxlength="5" oninput="formatExpiry(this)">
              <input class="pay-input" style="width:110px" type="text" id="card_cvv" placeholder="CVV (3-4 digits)" maxlength="4">
            </div>
          </div>

          <!-- UPI -->
          <div id="upiForm" style="display:none;margin-top:8px">
            <input class="pay-input" type="text" id="upi_id" placeholder="UPI ID (example@bank)">
            <div id="upiQR" style="display:none;margin-top:8px">
              <div style="font-weight:bold">Simulated UPI — Scan / Use ID</div>
              <div id="upiText" style="margin-top:8px;color:#333"></div>
            </div>
          </div>

          <!-- NETBANK -->
          <div id="netForm" style="display:none;margin-top:8px">
            <select id="bank_select" class="pay-input">
              <option value="">Select Bank</option>
              <option>HDFC</option><option>ICICI</option><option>SBI</option><option>Axis</option><option>BankOfIndia</option>
            </select>
          </div>

          <!-- payment hidden form that posts to server -->
          <form method="POST" id="finalForm" style="margin-top:10px">
            <input type="hidden" name="action" value="final_submit">
            <input type="hidden" name="train_number" id="f_train_number">
            <input type="hidden" name="train_name" id="f_train_name">
            <input type="hidden" name="source" id="f_source">
            <input type="hidden" name="destination" id="f_destination">
            <input type="hidden" name="departure_time" id="f_departure">
            <input type="hidden" name="arrival_time" id="f_arrival">
            <input type="hidden" name="fare" id="f_fare">
            <input type="hidden" name="travel_date" id="f_travel_date">
            <input type="hidden" name="class_type" id="f_class_type">
            <input type="hidden" name="payment_method" id="f_payment_method">
            <!-- Card fields posted only when method=card -->
            <input type="hidden" name="card_number" id="h_card_number">
            <input type="hidden" name="card_name" id="h_card_name">
            <input type="hidden" name="card_exp" id="h_card_exp">
            <input type="hidden" name="card_cvv" id="h_card_cvv">
            <!-- UPI -->
            <input type="hidden" name="upi_id" id="h_upi_id">
            <!-- Netbank -->
            <input type="hidden" name="bank_select" id="h_bank_select">

            <button type="button" class="submit-pay" onclick="submitPayment()">Confirm & Pay (Fake)</button>
          </form>
        </div>
      </div>
      <!-- end payment step -->

    </div>
  </div>

<script>
/* Client-side UI logic */
/* Quick booking helper: set selects and date then submit search */
function quickFill(fromCity, toCity){
  // set selects by matching option value
  const fromSel = document.querySelector('select[name="from"]');
  const toSel = document.querySelector('select[name="to"]');
  if(!fromSel || !toSel) return alert('Search controls not found.');

  function setSelect(sel, value){
    // try exact value, otherwise try case-insensitive match
    let found = false;
    for(let opt of sel.options){
      if(opt.value === value){ opt.selected = true; found = true; break; }
    }
    if(!found){
      for(let opt of sel.options){
        if(opt.value.toLowerCase() === value.toLowerCase()){ opt.selected = true; found = true; break; }
      }
    }
    return found;
  }

  const fOK = setSelect(fromSel, fromCity);
  const tOK = setSelect(toSel, toCity);
  if(!fOK || !tOK){
    // If either city missing, ask user to run seeder (helpful hint)
    return alert('Quick route not available yet — please run the seeder or pick from the dropdown.');
  }

  // set today's date by default
  const dateEl = document.querySelector('input[name="travel_date"]');
  if(dateEl) dateEl.value = new Date().toISOString().slice(0,10);

  // submit the search form
  const form = document.getElementById('searchForm');
  if(form){
    // ensure action hidden field present
    const a = form.querySelector('input[name="action"]');
    if(a) a.value = 'search';
    form.submit();
  }
}
function selectTrain(btn){
  let tr = btn.closest('tr');
  if(!tr) return alert('Row not found');
  let form = tr.querySelector('form[data-embedded-form]') || tr.querySelector('form');
  if(!form) return alert('Form missing');

  let classSel = form.querySelector('select[name="class_type"]');
  if (!classSel || !classSel.value) {
    return alert('Please select class before booking.');
  }

  const get = (name) => (form.querySelector('[name="'+name+'"]') ? form.querySelector('[name="'+name+'"]').value : '');

  const train_number   = get('train_number'); // here actual train_id from DB
  const train_name     = get('train_name');
  const source         = get('source');
  const destination    = get('destination');
  const departure_time = get('departure_time');
  const arrival_time   = get('arrival_time');
  const fare           = get('fare');
  const class_type     = classSel.value;
  const travel_date_el = document.querySelector('input[name="travel_date"]');
  const travel_date    = travel_date_el ? travel_date_el.value : '';

  const infoBox = document.getElementById('selectedInfo');
  infoBox.style.display = 'block';
  infoBox.innerHTML = "<strong>Selected Train:</strong> "+train_name+" ("+train_number+")<br>"
    + "<strong>Route:</strong> "+source+" → "+destination+"<br>"
    + "<strong>Date:</strong> "+(travel_date || new Date().toISOString().slice(0,10))+" &nbsp; <strong>Class:</strong> "+class_type
    + "<br><strong>Fare:</strong> ₹"+fare;

  // copy to hidden final form fields
  document.getElementById('f_train_number').value = train_number;
  document.getElementById('f_train_name').value = train_name;
  document.getElementById('f_source').value = source;
  document.getElementById('f_destination').value = destination;
  document.getElementById('f_departure').value = departure_time;
  document.getElementById('f_arrival').value = arrival_time;
  document.getElementById('f_fare').value = fare;
  document.getElementById('f_travel_date').value = travel_date || new Date().toISOString().slice(0,10);
  document.getElementById('f_class_type').value = class_type;

  document.getElementById('paymentStep').classList.add('visible');
  document.getElementById('paymentBox').style.display = 'block';
  setTimeout(()=>{ document.getElementById('paymentBox').scrollIntoView({behavior:'smooth', block:'center'}); }, 150);
}

function showPayMethod(method){
  document.getElementById('cardForm').style.display = 'none';
  document.getElementById('upiForm').style.display = 'none';
  document.getElementById('netForm').style.display = 'none';
  document.getElementById('cardPreview').style.display = 'none';
  document.getElementById('upiQR').style.display = 'none';
  document.getElementById('f_payment_method').value = method || '';
  if(method === 'card') {
    document.getElementById('cardForm').style.display = 'block';
    document.getElementById('cardPreview').style.display = 'block';
  }
  if(method === 'upi')  {
    document.getElementById('upiForm').style.display = 'block';
    document.getElementById('upiQR').style.display = 'block';
  }
  if(method === 'netbank') document.getElementById('netForm').style.display = 'block';
}

function formatCard(el){
  // simple grouping by 4s
  let v = el.value.replace(/\D/g,'').slice(0,19);
  let parts = v.match(/.{1,4}/g);
  el.value = parts ? parts.join(' ') : v;
  // update preview
  document.getElementById('cardNumberPreview').textContent = el.value || '•••• •••• •••• ••••';
  updateCardPreview();
}

function formatExpiry(el){
  let v = el.value.replace(/\D/g,'').slice(0,4);
  if(v.length >= 3) v = v.slice(0,2) + '/' + v.slice(2);
  el.value = v;
  updateCardPreview();
}

function updateCardPreview(){
  const nm = document.getElementById('card_name').value.trim() || 'CARDHOLDER';
  const ex = document.getElementById('card_exp').value.trim() || 'MM/YY';
  document.getElementById('cardNamePreview').textContent = nm.toUpperCase();
  document.getElementById('cardExpPreview').textContent = ex;
}

function submitPayment(){
  const method = document.getElementById('f_payment_method').value;
  if(!method) return alert('Please select a payment method.');

  if(method === 'card'){
    const cn = document.getElementById('card_number').value.trim().replace(/\s+/g,'');
    const nm = document.getElementById('card_name').value.trim();
    const ex = document.getElementById('card_exp').value.trim();
    const cv = document.getElementById('card_cvv').value.trim();
    if(!/^\d{13,19}$/.test(cn)) return alert('Enter a valid card number (13-19 digits).');
    if(!/^[A-Za-z\s]{2,50}$/.test(nm)) return alert('Enter a valid cardholder name.');
    if(!/^(0[1-9]|1[0-2])\/\d{2}$/.test(ex)) return alert('Expiry must be MM/YY.');
    if(!/^\d{3,4}$/.test(cv)) return alert('CVV must be 3 or 4 digits.');
    document.getElementById('h_card_number').value = cn;
    document.getElementById('h_card_name').value = nm;
    document.getElementById('h_card_exp').value = ex;
    document.getElementById('h_card_cvv').value = cv;
    document.getElementById('h_upi_id').value = '';
    document.getElementById('h_bank_select').value = '';
  } else if(method === 'upi'){
    const upi = document.getElementById('upi_id').value.trim();
    if(!/^[\w.\-]{2,}@[A-Za-z]{2,}$/.test(upi)) return alert('Enter a valid UPI ID (example@bank).');
    document.getElementById('h_upi_id').value = upi;
    document.getElementById('h_card_number').value = '';
    document.getElementById('h_bank_select').value = '';
    // show upi text
    document.getElementById('upiText').textContent = upi;
  } else if(method === 'netbank'){
    const bank = document.getElementById('bank_select').value;
    if(!bank) return alert('Select a bank for Netbanking.');
    document.getElementById('h_bank_select').value = bank;
    document.getElementById('h_card_number').value = '';
    document.getElementById('h_upi_id').value = '';
  }

  // fake processing animation & submit
  const btn = document.querySelector('.submit-pay');
  btn.disabled = true;
  const old = btn.textContent;
  btn.textContent = 'Processing payment...';
  setTimeout(()=> {
    document.getElementById('finalForm').submit();
  }, 1100);
}
function selectTrain(btn){
  let tr = btn.closest('tr');
  let form = tr.querySelector('form[data-embedded-form]');
  let classSel = form.querySelector('select[name="class_type"]');

  if (!classSel.value) return alert("Please select class!");

  const get = (name) => form.querySelector('[name="'+name+'"]').value;

  const data = {
    train_number: get("train_number"),
    train_name: get("train_name"),
    source: get("source"),
    destination: get("destination"),
    departure: get("departure_time"),
    arrival: get("arrival_time"),
    fare: get("fare"),
    class_type: classSel.value,
    travel_date: document.querySelector('input[name="travel_date"]').value
  };

  // Fill hidden fields
  document.getElementById("f_train_number").value = data.train_number;
  document.getElementById("f_train_name").value = data.train_name;
  document.getElementById("f_source").value = data.source;
  document.getElementById("f_destination").value = data.destination;
  document.getElementById("f_departure").value = data.departure;
  document.getElementById("f_arrival").value = data.arrival;
  document.getElementById("f_fare").value = data.fare;
  document.getElementById("f_class_type").value = data.class_type;
  document.getElementById("f_travel_date").value = data.travel_date;

  // Show info box
  let info = `
    <b>${data.train_name}</b> (${data.train_number})<br>
    ${data.source} → ${data.destination}<br>
    ${data.departure} → ${data.arrival}<br>
    Class: ${data.class_type}<br>
    Fare: ₹${data.fare}
  `;
  document.getElementById("selectedInfo").innerHTML = info;
  document.getElementById("selectedInfo").style.display = "block";
  document.getElementById("paymentBox").style.display = "block";

  document.getElementById("paymentStep").classList.add("visible");
}

/* Show payment UI */
function showPayMethod(type){
  document.getElementById("f_payment_method").value = type;

  document.getElementById("cardForm").style.display = "none";
  document.getElementById("upiForm").style.display = "none";
  document.getElementById("netForm").style.display = "none";
  document.getElementById("cardPreview").style.display = "none";
  document.getElementById("upiQR").style.display = "none";

  if(type === "card"){
    document.getElementById("cardForm").style.display = "block";
    document.getElementById("cardPreview").style.display = "block";
  }
  else if(type === "upi"){
    document.getElementById("upiForm").style.display = "block";
  }
  else if(type === "netbank"){
    document.getElementById("netForm").style.display = "block";
  }
}

/* Submit Final Payment */
function submitPayment(){
  let type = document.getElementById("f_payment_method").value;

  if(!type){
    alert("Please select payment method!");
    return;
  }

  if(type === "card"){
    document.getElementById("h_card_number").value = document.getElementById("card_number").value;
    document.getElementById("h_card_name").value = document.getElementById("card_name").value;
    document.getElementById("h_card_exp").value = document.getElementById("card_exp").value;
    document.getElementById("h_card_cvv").value = document.getElementById("card_cvv").value;
  }

  if(type === "upi"){
    document.getElementById("h_upi_id").value = document.getElementById("upi_id").value;
  }

  if(type === "netbank"){
    document.getElementById("h_bank_select").value =
      document.getElementById("bank_select").value;
  }

  document.getElementById("finalForm").submit();
}

/* Formatting helpers */
function formatCard(el){
  el.value = el.value.replace(/\D/g,'').replace(/(.{4})/g,"$1 ").trim();
  document.getElementById("cardNumberPreview").innerHTML = el.value || "•••• •••• •••• ••••";
}
function updateCardPreview(){
  let name = document.getElementById("card_name").value;
  document.getElementById("cardNamePreview").innerHTML = name || "CARDHOLDER";
}
function formatExpiry(el){
  let v = el.value.replace(/\D/g,'');
  if(v.length >= 3) v = v.slice(0,2) + "/" + v.slice(2,4);
  el.value = v;
  document.getElementById("cardExpPreview").innerHTML = v || "MM/YY";
}

</script>
</body>
</html>


