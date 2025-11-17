<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Dashboard - JaySem (Full CRUD)</title>
  <style>
    /* Minimal CSS to make the dashboard usable and similar to original intention */
    :root{--bg:#0f1724;--panel:#0b1220;--accent:#0ea5a3;--muted:#94a3b8;--card:#0b1228}
    *{box-sizing:border-box;font-family:Inter,ui-sans-serif,system-ui,Segoe UI,Roboto,'Helvetica Neue',Arial}
    html,body{height:100%;margin:0;background:linear-gradient(180deg,#071026 0%, #081425 100%);color:#e6eef6}
    .bg{position:fixed;inset:0;z-index:-1;background:radial-gradient(circle at 10% 10%, rgba(14,165,163,0.06), transparent 6%), radial-gradient(circle at 90% 90%, rgba(99,102,241,0.03), transparent 8%)}
    .sidebar{width:220px;position:fixed;left:0;top:0;bottom:0;padding:20px;background:rgba(3,7,18,0.85);border-right:1px solid rgba(255,255,255,0.02);display:flex;flex-direction:column}
    .brand{display:flex;align-items:center;gap:10px;margin-bottom:20px}
    .logo{width:40px;height:40px;background:linear-gradient(135deg,#06b6d4,#6366f1);display:flex;align-items:center;justify-content:center;border-radius:8px;font-weight:700}
    .title{font-weight:700}
    .nav{display:flex;flex-direction:column;gap:6px;margin-top:10px}
    .nav a{padding:10px;border-radius:6px;cursor:pointer;color:var(--muted);text-decoration:none}
    .nav a.active{background:rgba(255,255,255,0.04);color:#fff}
    .sidebar-footer{margin-top:auto}
    .sidebar button{width:100%;padding:10px;border-radius:6px;border:0;background:#1f2937;color:#fff;cursor:pointer}

    .main{margin-left:220px;padding:18px}
    .topbar{display:flex;align-items:center;gap:12px;margin-bottom:12px}
    #toggleBtn{padding:8px;border-radius:6px;border:0;background:transparent;color:#fff;font-size:18px;cursor:pointer}
    .search input{padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);min-width:260px;background:transparent;color:#fff}
    .profile{margin-left:auto;padding:6px 10px;background:rgba(255,255,255,0.02);border-radius:8px}

    .content h2{margin-top:0}
    .section{background:linear-gradient(180deg, rgba(255,255,255,0.01), transparent);padding:12px;border-radius:10px;margin-bottom:14px}
    .hidden{display:none}
    .cards{display:flex;gap:12px;margin-bottom:12px}
    .card{background:var(--card);padding:12px;border-radius:8px;min-width:150px}
    .card-title{font-size:13px;color:var(--muted)}
    .card-value{font-size:20px;font-weight:700}
    .panel{background:rgba(255,255,255,0.02);padding:10px;border-radius:8px}
    .table-wrap{overflow:auto}
    table{width:100%;border-collapse:collapse;color:#e6eef6}
    th,td{padding:8px;text-align:left;border-bottom:1px solid rgba(255,255,255,0.03)}
    th{color:var(--muted);font-size:13px}
    .actions{display:flex;gap:8px;align-items:center;margin-bottom:8px}
    .actions input{padding:8px;border-radius:6px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:#fff}
    .actions button{padding:8px 10px;border-radius:6px;border:0;background:var(--accent);color:#012;cursor:pointer}
    .action-small{padding:6px 10px;border-radius:6px;border:0;background:var(--accent);color:#012}

    /* Modal */
    .modal-backdrop{position:fixed;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(2,6,23,0.6)}
    .modal{background:#041226;padding:18px;border-radius:10px;min-width:300px;max-width:720px}
    form .row{display:flex;gap:8px;margin-bottom:8px}
    label{font-size:13px;color:var(--muted);display:block;margin-bottom:4px}
    input[type=text],input[type=number],input[type=email],select{width:100%;padding:8px;border-radius:6px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:#fff}

    .btn-link{background:transparent;border:0;color:#38bdf8;cursor:pointer}

    @media (max-width:800px){.sidebar{position:relative;width:100%;height:auto}.main{margin-left:0}}
  </style>
</head>
<body>
  <div class="bg" aria-hidden="true"></div>
  <aside class="sidebar" id="sidebar">
    <div class="brand">
      <div class="logo">JS</div>
      <div class="title">JaySem Admin</div>
    </div>
    <nav class="nav" role="navigation" aria-label="Main navigation">
      <a class="active" data-section="dashboard">Dashboard</a>
      <a data-section="trains">Trains</a>
      <a data-section="users">Users</a>
      <a data-section="tickets">Tickets</a>
    </nav>
    <div class="sidebar-footer">
      <button id="logoutBtn" type="button">Logout</button>
    </div>
  </aside>

  <main class="main" id="main">
    <header class="topbar">
      <button id="toggleBtn" aria-label="Toggle sidebar">☰</button>
      <div class="search">
        <input id="globalSearch" placeholder="Search trains, users, bookings..." aria-label="Global search" />
      </div>
      <div class="profile" aria-hidden="true">Admin</div>
    </header>

    <section class="content" id="content">
      <!-- Dashboard -->
      <div class="section" id="dashboard">
        <h2>Overview</h2>
        <div class="cards">
          <div class="card stat" data-key="trains">
            <div class="card-title">Trains</div>
            <div class="card-value" id="cntTrains">0</div>
          </div>
          <div class="card stat" data-key="users">
            <div class="card-title">Users</div>
            <div class="card-value" id="cntUsers">0</div>
          </div>
          <div class="card stat" data-key="bookings">
            <div class="card-title">Bookings</div>
            <div class="card-value" id="cntBookings">0</div>
          </div>
          <div class="card stat" data-key="earnings">
            <div class="card-title">Earnings</div>
            <div class="card-value" id="cntEarnings">₹0</div>
          </div>
        </div>

        <div class="panel">
          <h3>Recent Bookings</h3>
          <div class="table-wrap"><table id="tblRecent"><thead><tr><th>ID</th><th>User</th><th>Train</th><th>Status</th><th>Amount</th><th>Action</th></tr></thead><tbody></tbody></table></div>
        </div>
      </div>

      <!-- Trains -->
      <div class="section hidden" id="trains">
        <h2>Train Management</h2>
        <div class="actions">
          <button id="btnAddTrain">+ Add Train</button>
          <input id="searchTrain" placeholder="Search train by name or id" aria-label="Search trains" />
        </div>
        <div class="panel">
          <div class="table-wrap"><table id="tblTrains"><thead><tr><th>ID</th><th>Name</th><th>From</th><th>To</th><th>Fare</th><th>Action</th></tr></thead><tbody></tbody></table></div>
        </div>
      </div>

      <!-- Users -->
      <div class="section hidden" id="users">
        <h2>User Management</h2>
        <div class="actions">
          <button id="exportUsers">Export Users</button>
          <input id="searchUser" placeholder="Search users..." aria-label="Search users" />
        </div>
        <div class="panel">
          <div class="table-wrap"><table id="tblUsers"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr></thead><tbody></tbody></table></div>
        </div>
      </div>

      <!-- Tickets -->
      <div class="section hidden" id="tickets">
        <h2>Ticket / Booking Management</h2>
        <div class="actions">
          <input id="searchTicket" placeholder="Search tickets..." aria-label="Search tickets" />
        </div>
        <div class="panel">
          <div class="table-wrap"><table id="tblTickets"><thead><tr><th>ID</th><th>User</th><th>Train</th><th>Status</th><th>Amount</th><th>Action</th></tr></thead><tbody></tbody></table></div>
        </div>
      </div>
    </section>
  </main>

  <!-- Modal (single reusable modal) -->
  <div class="modal-backdrop hidden" id="modalBackdrop" role="dialog" aria-modal="true">
    <div class="modal" id="modal">
      <h3 id="modalTitle">Edit</h3>
      <form id="modalForm">
        <div id="modalBody"></div>
        <div class="modal-actions" style="display:flex;gap:8px;justify-content:flex-end;margin-top:10px">
          <button type="button" id="modalCancel" class="action-small">Cancel</button>
          <button type="submit" id="modalSave" class="action-small">Save</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Provide safe demo data if none exists
    if(!localStorage.getItem('trains')) {
      const demoTrains = [
        {id: 'T101', name: 'Express A', from:'City A', to:'City B', fare:450},
        {id: 'T102', name: 'Express B', from:'City C', to:'City D', fare:700}
      ];
      localStorage.setItem('trains', JSON.stringify(demoTrains));
    }
    if(!localStorage.getItem('users')){
      const users = [{id:'U1',name:'Harsh',email:'harsh@example.com',phone:'9999999999'},{id:'U2',name:'Asha',email:'asha@example.com',phone:'8888888888'}];
      localStorage.setItem('users', JSON.stringify(users));
    }
    if(!localStorage.getItem('bookings')){
      const bookings = [{id:'B1',userId:'U1',trainId:'T101',status:'confirmed',amount:450},{id:'B2',userId:'U2',trainId:'T102',status:'pending',amount:700}];
      localStorage.setItem('bookings', JSON.stringify(bookings));
    }

    // ---------- Utilities ----------
    const $ = selector => document.querySelector(selector);
    const $$ = selector => Array.from(document.querySelectorAll(selector));
    const uid = (prefix='ID') => prefix + Math.random().toString(36).slice(2,8).toUpperCase();

    function read(key){return JSON.parse(localStorage.getItem(key) || '[]')}
    function write(key, val){localStorage.setItem(key, JSON.stringify(val))}

    // ---------- UI logic ----------
    const navLinks = $$('.nav a');
    navLinks.forEach(a=>a.addEventListener('click', ()=>{
      navLinks.forEach(x=>x.classList.remove('active'));
      a.classList.add('active');
      showSection(a.dataset.section);
    }));

    function showSection(id){
      $$('.section').forEach(s=>s.classList.add('hidden'));
      const el = document.getElementById(id);
      if(el) el.classList.remove('hidden');
    }

    // sidebar toggle for small screens
    $('#toggleBtn').addEventListener('click', ()=>{
      document.getElementById('sidebar').classList.toggle('hidden');
    });

    // Logout clears demo session (customize as needed)
    $('#logoutBtn').addEventListener('click', ()=>{
      if(confirm('Log out? This will not delete your data, only simulate a logout.')){
        // simulate
        alert('Logged out (simulation)');
      }
    });

    // Global search: filters visible tables
    $('#globalSearch').addEventListener('input', e=>{
      const q = e.target.value.trim().toLowerCase();
      filterTables(q);
    });

    function filterTables(q){
      // filter trains/users/bookings tables by matching text in any column
      ['tblTrains','tblUsers','tblTickets','tblRecent'].forEach(id=>{
        const tbody = document.getElementById(id)?.querySelector('tbody');
        if(!tbody) return;
        Array.from(tbody.querySelectorAll('tr')).forEach(tr=>{
          const txt = tr.textContent.toLowerCase();
          tr.style.display = q ? (txt.includes(q) ? '' : 'none') : '';
        });
      });
    }

    // ---------- Rendering ----------
    function renderStats(){
      const trains = read('trains');
      const users = read('users');
      const bookings = read('bookings');
      $('#cntTrains').textContent = trains.length;
      $('#cntUsers').textContent = users.length;
      $('#cntBookings').textContent = bookings.length;
      const earnings = bookings.reduce((s,b)=>s + (Number(b.amount)||0),0);
      $('#cntEarnings').textContent = '₹' + earnings;
    }

    function renderTrains(filter=''){
      const tbody = $('#tblTrains tbody'); tbody.innerHTML='';
      const trains = read('trains').filter(t=>!filter || (t.id+t.name+t.from+t.to).toLowerCase().includes(filter.toLowerCase()));
      trains.forEach(t=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${t.id}</td><td>${t.name}</td><td>${t.from}</td><td>${t.to}</td><td>${t.fare}</td><td>
          <button class="btn-link" data-act="edit" data-id="${t.id}">Edit</button> | 
          <button class="btn-link" data-act="delete" data-id="${t.id}">Delete</button>
        </td>`;
        tbody.appendChild(tr);
      });
    }

    function renderUsers(filter=''){
      const tbody = $('#tblUsers tbody'); tbody.innerHTML='';
      const users = read('users').filter(u=>!filter || (u.id+u.name+u.email+u.phone).toLowerCase().includes(filter.toLowerCase()));
      users.forEach(u=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${u.id}</td><td>${u.name}</td><td>${u.email}</td><td>${u.phone}</td><td>
          <button class="btn-link" data-act="edit-user" data-id="${u.id}">Edit</button> | 
          <button class="btn-link" data-act="delete-user" data-id="${u.id}">Delete</button>
        </td>`;
        tbody.appendChild(tr);
      });
    }

    function renderBookings(filter=''){
      const tbody = $('#tblTickets tbody'); tbody.innerHTML='';
      const recent = $('#tblRecent tbody'); recent.innerHTML='';
      const bookings = read('bookings').filter(b=>!filter || (b.id+b.status+''+b.amount).toLowerCase().includes(filter.toLowerCase()));
      const users = read('users'); const trains = read('trains');
      bookings.forEach(b=>{
        const user = users.find(u=>u.id===b.userId)?.name || b.userId;
        const train = trains.find(t=>t.id===b.trainId)?.name || b.trainId;
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${b.id}</td><td>${user}</td><td>${train}</td><td>${b.status}</td><td>${b.amount}</td><td>
          <button class="btn-link" data-act="edit-booking" data-id="${b.id}">Edit</button> | 
          <button class="btn-link" data-act="delete-booking" data-id="${b.id}">Delete</button>
        </td>`;
        tbody.appendChild(tr);

        // also append to recent table (show last 5)
        const rtr = tr.cloneNode(true);
        recent.appendChild(rtr);
      });
      // keep only 5 recent rows
      while($('#tblRecent tbody').children.length>5) $('#tblRecent tbody').removeChild($('#tblRecent tbody').firstChild);
    }

    // initial render
    function renderAll(){ renderStats(); renderTrains(); renderUsers(); renderBookings(); }
    renderAll();

    // ---------- Events: Trains CRUD ----------
    $('#btnAddTrain').addEventListener('click', ()=>openTrainModal());

    $('#tblTrains').addEventListener('click', e=>{
      const btn = e.target.closest('button'); if(!btn) return;
      const act = btn.dataset.act; const id = btn.dataset.id;
      if(act==='edit'){
        const trains = read('trains'); const t = trains.find(x=>x.id===id); openTrainModal(t);
      } else if(act==='delete'){
        if(confirm('Delete train '+id+'?')){
          let trains = read('trains'); trains = trains.filter(x=>x.id!==id); write('trains',trains); renderAll();
        }
      }
    });

    function openTrainModal(train){
      $('#modalTitle').textContent = train ? 'Edit Train' : 'Add Train';
      $('#modalBody').innerHTML = `
        <div class="row"><div style="flex:1"><label>ID</label><input name="id" type="text" value="${train?train.id:uid('T')}"></div>
        <div style="flex:2"><label>Name</label><input name="name" type="text" value="${train?train.name:''}" required></div></div>
        <div class="row"><div style="flex:1"><label>From</label><input name="from" type="text" value="${train?train.from:''}"></div>
        <div style="flex:1"><label>To</label><input name="to" type="text" value="${train?train.to:''}"></div>
        <div class="row"><div style="flex:1"><label>Fare</label><input name="fare" type="number" value="${train?train.fare:''}"></div></div>
      `;
      showModal(()=>{
        // on submit
        const form = $('#modalForm');
        const formData = new FormData(form);
        const newTrain = {id: formData.get('id').trim(), name: formData.get('name').trim(), from: formData.get('from').trim(), to: formData.get('to').trim(), fare: Number(formData.get('fare')||0)};
        let trains = read('trains');
        const exists = trains.find(t=>t.id===newTrain.id);
        if(exists && !train){ alert('Train with this ID already exists'); return false; }
        if(train){
          trains = trains.map(t=> t.id===train.id ? newTrain : t);
        } else trains.push(newTrain);
        write('trains',trains); renderAll(); return true;
      });
    }

    // ---------- Events: Users CRUD ----------
    $('#tblUsers').addEventListener('click', e=>{
      const btn = e.target.closest('button'); if(!btn) return;
      const act = btn.dataset.act; const id = btn.dataset.id;
      if(act==='edit-user'){
        const users = read('users'); const u = users.find(x=>x.id===id); openUserModal(u);
      } else if(act==='delete-user'){
        if(confirm('Delete user '+id+'?')){
          let users = read('users'); users = users.filter(x=>x.id!==id); write('users',users); renderAll();
        }
      }
    });

    function openUserModal(user){
      $('#modalTitle').textContent = user ? 'Edit User' : 'Add User';
      $('#modalBody').innerHTML = `
        <div class="row"><div style="flex:1"><label>ID</label><input name="id" type="text" value="${user?user.id:uid('U')}"></div>
        <div style="flex:2"><label>Name</label><input name="name" type="text" value="${user?user.name:''}" required></div></div>
        <div class="row"><div style="flex:1"><label>Email</label><input name="email" type="email" value="${user?user.email:''}" required></div>
        <div style="flex:1"><label>Phone</label><input name="phone" type="text" value="${user?user.phone:''}"></div></div>
      `;
      showModal(()=>{
        const form = $('#modalForm');
        const formData = new FormData(form);
        const newUser = {id: formData.get('id').trim(), name: formData.get('name').trim(), email: formData.get('email').trim(), phone: formData.get('phone').trim()};
        let users = read('users');
        const exists = users.find(u=>u.id===newUser.id);
        if(exists && !user){ alert('User with this ID already exists'); return false; }
        if(user){ users = users.map(u=> u.id===user.id ? newUser : u); }
        else users.push(newUser);
        write('users',users); renderAll(); return true;
      });
    }

    // export users
    $('#exportUsers').addEventListener('click', ()=>{
      const users = read('users');
      if(!users.length){ alert('No users to export'); return; }
      const csv = ['ID,Name,Email,Phone', ...users.map(u=>`${u.id},${u.name},${u.email},${u.phone}`)].join('\n');
      const blob = new Blob([csv], {type:'text/csv'});
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a'); a.href = url; a.download = 'users.csv'; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
    });

    // ---------- Bookings CRUD ----------
    $('#tblTickets').addEventListener('click', e=>{
      const btn = e.target.closest('button'); if(!btn) return;
      const act = btn.dataset.act; const id = btn.dataset.id;
      if(act==='edit-booking'){
        const bookings = read('bookings'); const b = bookings.find(x=>x.id===id); openBookingModal(b);
      } else if(act==='delete-booking'){
        if(confirm('Delete booking '+id+'?')){
          let bookings = read('bookings'); bookings = bookings.filter(x=>x.id!==id); write('bookings',bookings); renderAll();
        }
      }
    });

    function openBookingModal(booking){
      $('#modalTitle').textContent = booking ? 'Edit Booking' : 'Add Booking';
      const users = read('users'); const trains = read('trains');
      $('#modalBody').innerHTML = `
        <div class="row"><div style="flex:1"><label>ID</label><input name="id" type="text" value="${booking?booking.id:uid('B')}"></div>
        <div style="flex:1"><label>User</label>
          <select name="userId">${users.map(u=>`<option value="${u.id}" ${booking && booking.userId===u.id ? 'selected': ''}>${u.name} (${u.id})</option>`).join('')}</select>
        </div>
        <div style="flex:1"><label>Train</label>
          <select name="trainId">${trains.map(t=>`<option value="${t.id}" ${booking && booking.trainId===t.id ? 'selected': ''}>${t.name} (${t.id})</option>`).join('')}</select>
        </div></div>
        <div class="row"><div style="flex:1"><label>Status</label><select name="status"><option value="confirmed">confirmed</option><option value="pending">pending</option><option value="cancelled">cancelled</option></select></div>
        <div style="flex:1"><label>Amount</label><input name="amount" type="number" value="${booking?booking.amount:0}"></div></div>
      `;
      // set selected status if editing
      if(booking) $('#modalBody select[name=status]').value = booking.status;

      showModal(()=>{
        const formData = new FormData($('#modalForm'));
        const newBooking = {id: formData.get('id').trim(), userId: formData.get('userId'), trainId: formData.get('trainId'), status: formData.get('status'), amount: Number(formData.get('amount')||0)};
        let bookings = read('bookings');
        const exists = bookings.find(b=>b.id===newBooking.id);
        if(exists && !booking){ alert('Booking with this ID already exists'); return false; }
        if(booking) bookings = bookings.map(b=> b.id===booking.id ? newBooking : b); else bookings.push(newBooking);
        write('bookings',bookings); renderAll(); return true;
      });
    }

    // ---------- Modal helpers ----------
    function showModal(onSubmitAttempt){
      const backdrop = $('#modalBackdrop'); backdrop.classList.remove('hidden');
      const form = $('#modalForm');
      const cancel = $('#modalCancel');
      const onCancel = ()=>{ backdrop.classList.add('hidden'); form.onsubmit = null; cancel.removeEventListener('click', onCancel); }
      cancel.addEventListener('click', onCancel);
      form.onsubmit = function(ev){ ev.preventDefault(); const ok = onSubmitAttempt(); if(ok){ backdrop.classList.add('hidden'); form.onsubmit = null; cancel.removeEventListener('click', onCancel); }};
    }

    // close modal on backdrop click
    $('#modalBackdrop').addEventListener('click', e=>{ if(e.target.id==='modalBackdrop') $('#modalBackdrop').classList.add('hidden'); });

    // handle search boxes per table
    $('#searchTrain').addEventListener('input', e=> renderTrains(e.target.value));
    $('#searchUser').addEventListener('input', e=> renderUsers(e.target.value));
    $('#searchTicket').addEventListener('input', e=> renderBookings(e.target.value));

    // delegate clicks in recent & tickets for actions (they share classes)
    document.body.addEventListener('click', e=>{
      const btn = e.target.closest('button'); if(!btn || !btn.dataset.act) return;
      // handled by respective table listeners (they look for data-act and data-id)
    });

    // keep UI live if storage changes externally
    window.addEventListener('storage', ()=> renderAll());

    // Accessibility: focus trap improvements could be added later
  </script>
</body>
</html>
