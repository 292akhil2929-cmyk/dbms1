<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LibraCore – Smart Library Management System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">
<style>
/* ===== DESIGN TOKENS ===== */
:root {
  --ink:       #0f1117;
  --ink-soft:  #3a3d4a;
  --ink-muted: #7a7f8e;
  --bg:        #f5f3ee;
  --bg-card:   #ffffff;
  --bg-sidebar:#0f1117;
  --accent:    #c8622a;
  --accent-2:  #1d6a5c;
  --accent-3:  #8b3a6b;
  --gold:      #d4a84b;
  --border:    #e0ddd5;
  --danger:    #c0392b;
  --success:   #1d6a5c;
  --warn:      #c8622a;
  --radius:    12px;
  --shadow:    0 2px 12px rgba(15,17,23,.08), 0 1px 3px rgba(15,17,23,.06);
  --shadow-lg: 0 8px 40px rgba(15,17,23,.14);
  --font-serif: 'DM Serif Display', Georgia, serif;
  --font-sans:  'DM Sans', system-ui, sans-serif;
  --sidebar-w: 240px;
  --transition: all 0.22s cubic-bezier(.4,0,.2,1);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: var(--font-sans);
  background: var(--bg);
  color: var(--ink);
  min-height: 100vh;
  font-size: 14px;
  line-height: 1.6;
}

/* ===== LAYOUT ===== */
#app { display: flex; min-height: 100vh; }

/* ===== SIDEBAR ===== */
#sidebar {
  width: var(--sidebar-w);
  background: var(--bg-sidebar);
  color: #fff;
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0; left: 0; bottom: 0;
  z-index: 100;
  padding: 0;
}
.sidebar-logo {
  padding: 28px 24px 20px;
  border-bottom: 1px solid rgba(255,255,255,.08);
}
.sidebar-logo h1 {
  font-family: var(--font-serif);
  font-size: 22px;
  color: #fff;
  letter-spacing: -.3px;
  line-height: 1.2;
}
.sidebar-logo small {
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  color: rgba(255,255,255,.35);
  font-weight: 500;
}
.sidebar-nav {
  flex: 1;
  padding: 16px 12px;
  display: flex;
  flex-direction: column;
  gap: 2px;
  overflow-y: auto;
}
.nav-section {
  font-size: 9px;
  text-transform: uppercase;
  letter-spacing: 1.8px;
  color: rgba(255,255,255,.3);
  padding: 12px 12px 4px;
  font-weight: 600;
}
.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 12px;
  border-radius: 8px;
  cursor: pointer;
  color: rgba(255,255,255,.6);
  font-size: 13.5px;
  font-weight: 400;
  transition: var(--transition);
  user-select: none;
}
.nav-item:hover { background: rgba(255,255,255,.07); color: #fff; }
.nav-item.active { background: rgba(200,98,42,.22); color: #fff; }
.nav-item .nav-icon { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }
.nav-badge {
  margin-left: auto;
  background: var(--accent);
  color: #fff;
  font-size: 10px;
  font-weight: 600;
  padding: 1px 6px;
  border-radius: 20px;
  min-width: 18px;
  text-align: center;
}
.sidebar-footer {
  padding: 16px;
  border-top: 1px solid rgba(255,255,255,.08);
}
.staff-pill {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  background: rgba(255,255,255,.06);
  border-radius: 8px;
  cursor: pointer;
}
.staff-avatar {
  width: 32px; height: 32px;
  border-radius: 50%;
  background: var(--accent);
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 13px; color: #fff; flex-shrink: 0;
}
.staff-info { flex: 1; min-width: 0; }
.staff-info .name { font-size: 12.5px; color: #fff; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.staff-info .role { font-size: 10px; color: rgba(255,255,255,.4); }

/* ===== MAIN CONTENT ===== */
#main {
  margin-left: var(--sidebar-w);
  flex: 1;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}
#topbar {
  background: var(--bg-card);
  border-bottom: 1px solid var(--border);
  padding: 14px 32px;
  display: flex;
  align-items: center;
  gap: 16px;
  position: sticky;
  top: 0;
  z-index: 50;
}
#topbar h2 { font-family: var(--font-serif); font-size: 20px; color: var(--ink); flex: 1; }
.topbar-actions { display: flex; gap: 10px; }

#content {
  padding: 28px 32px;
  flex: 1;
}

/* ===== CARDS ===== */
.card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow: hidden;
}
.card-header {
  padding: 18px 24px 14px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.card-header h3 {
  font-family: var(--font-serif);
  font-size: 17px;
  color: var(--ink);
}
.card-body { padding: 20px 24px; }

/* ===== STAT CARDS ===== */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 16px;
  margin-bottom: 28px;
}
.stat-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 20px 22px;
  position: relative;
  overflow: hidden;
  transition: var(--transition);
}
.stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
.stat-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: var(--c, var(--accent));
}
.stat-card .icon {
  font-size: 24px;
  margin-bottom: 10px;
  display: block;
}
.stat-card .val {
  font-family: var(--font-serif);
  font-size: 30px;
  color: var(--ink);
  line-height: 1;
  margin-bottom: 4px;
}
.stat-card .lbl {
  font-size: 12px;
  color: var(--ink-muted);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: .7px;
}

/* ===== TABLES ===== */
.table-wrap { overflow-x: auto; }
table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13.5px;
}
thead tr { background: var(--bg); }
th {
  padding: 10px 14px;
  text-align: left;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: .8px;
  color: var(--ink-muted);
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}
td {
  padding: 11px 14px;
  border-bottom: 1px solid var(--border);
  color: var(--ink-soft);
  vertical-align: middle;
}
tr:last-child td { border-bottom: none; }
tbody tr:hover { background: rgba(200,98,42,.04); }

/* ===== BADGES ===== */
.badge {
  display: inline-flex;
  align-items: center;
  padding: 2px 9px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  white-space: nowrap;
}
.badge-green  { background: #d4ede7; color: #1d6a5c; }
.badge-red    { background: #fde8e8; color: #c0392b; }
.badge-orange { background: #fde9d5; color: #c8622a; }
.badge-blue   { background: #ddeeff; color: #1a5faa; }
.badge-gray   { background: #ebebeb; color: #555; }
.badge-purple { background: #ede0f4; color: #6d2d8b; }

/* ===== BUTTONS ===== */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-family: var(--font-sans);
  font-size: 13.5px;
  font-weight: 500;
  transition: var(--transition);
  text-decoration: none;
  white-space: nowrap;
}
.btn-primary { background: var(--accent); color: #fff; }
.btn-primary:hover { background: #b0541f; }
.btn-secondary { background: var(--bg); border: 1px solid var(--border); color: var(--ink-soft); }
.btn-secondary:hover { background: var(--border); }
.btn-success { background: var(--success); color: #fff; }
.btn-success:hover { background: #155047; }
.btn-danger { background: var(--danger); color: #fff; }
.btn-danger:hover { background: #a53025; }
.btn-ghost { background: transparent; color: var(--ink-muted); padding: 6px 10px; }
.btn-ghost:hover { background: var(--bg); color: var(--ink); }
.btn-sm { padding: 5px 11px; font-size: 12px; }
.btn:disabled { opacity: .45; pointer-events: none; }

/* ===== FORMS ===== */
.form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 16px;
}
.field { display: flex; flex-direction: column; gap: 5px; }
.field label { font-size: 12px; font-weight: 600; color: var(--ink-soft); text-transform: uppercase; letter-spacing: .6px; }
.field input, .field select, .field textarea {
  padding: 9px 12px;
  border: 1.5px solid var(--border);
  border-radius: 8px;
  font-family: var(--font-sans);
  font-size: 13.5px;
  color: var(--ink);
  background: var(--bg-card);
  transition: var(--transition);
  outline: none;
}
.field input:focus, .field select:focus, .field textarea:focus {
  border-color: var(--accent);
  box-shadow: 0 0 0 3px rgba(200,98,42,.12);
}
.field textarea { resize: vertical; min-height: 80px; }
.field-full { grid-column: 1 / -1; }

/* ===== SEARCH BAR ===== */
.search-row {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
  flex-wrap: wrap;
  align-items: center;
}
.search-box {
  flex: 1;
  min-width: 200px;
  position: relative;
}
.search-box input {
  width: 100%;
  padding: 9px 14px 9px 36px;
  border: 1.5px solid var(--border);
  border-radius: 8px;
  font-size: 13.5px;
  background: var(--bg-card);
  transition: var(--transition);
  outline: none;
}
.search-box input:focus { border-color: var(--accent); }
.search-box::before {
  content: '🔍';
  position: absolute;
  left: 11px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 13px;
  pointer-events: none;
}
select.filter-sel {
  padding: 9px 12px;
  border: 1.5px solid var(--border);
  border-radius: 8px;
  font-size: 13px;
  background: var(--bg-card);
  cursor: pointer;
  outline: none;
}

/* ===== MODAL ===== */
.modal-bg {
  position: fixed; inset: 0;
  background: rgba(15,17,23,.45);
  backdrop-filter: blur(4px);
  z-index: 200;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  animation: fadeIn .18s ease;
}
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.modal {
  background: var(--bg-card);
  border-radius: 16px;
  box-shadow: var(--shadow-lg);
  width: 100%;
  max-width: 560px;
  max-height: 85vh;
  overflow-y: auto;
  animation: slideUp .22s ease;
}
@keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.modal-header {
  padding: 22px 26px 16px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.modal-header h3 { font-family: var(--font-serif); font-size: 19px; }
.modal-body { padding: 22px 26px; }
.modal-footer {
  padding: 16px 26px 20px;
  border-top: 1px solid var(--border);
  display: flex;
  gap: 10px;
  justify-content: flex-end;
}

/* ===== TOAST ===== */
#toast-area {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 999;
  display: flex;
  flex-direction: column;
  gap: 10px;
  align-items: flex-end;
}
.toast {
  padding: 12px 18px;
  border-radius: 10px;
  box-shadow: var(--shadow-lg);
  color: #fff;
  font-size: 13.5px;
  font-weight: 500;
  max-width: 340px;
  animation: slideUp .22s ease;
  display: flex;
  align-items: center;
  gap: 8px;
}
.toast-success { background: var(--success); }
.toast-error   { background: var(--danger); }
.toast-info    { background: #1a5faa; }

/* ===== LOGIN PAGE ===== */
#login-page {
  position: fixed; inset: 0;
  background: var(--bg-sidebar);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 300;
}
.login-box {
  background: var(--bg-card);
  border-radius: 20px;
  padding: 44px 48px;
  width: 400px;
  text-align: center;
  box-shadow: var(--shadow-lg);
}
.login-box .logo { font-family: var(--font-serif); font-size: 30px; color: var(--ink); margin-bottom: 4px; }
.login-box .subtitle { color: var(--ink-muted); font-size: 13px; margin-bottom: 32px; }
.login-box .field { text-align: left; margin-bottom: 14px; }
.login-btn {
  width: 100%;
  padding: 12px;
  background: var(--accent);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  margin-top: 8px;
  transition: var(--transition);
  font-family: var(--font-sans);
}
.login-btn:hover { background: #b0541f; }
.login-hint { font-size: 12px; color: var(--ink-muted); margin-top: 16px; }

/* ===== MISC ===== */
.section-title {
  font-family: var(--font-serif);
  font-size: 22px;
  color: var(--ink);
  margin-bottom: 6px;
}
.section-sub {
  color: var(--ink-muted);
  font-size: 13px;
  margin-bottom: 24px;
}
.page { display: none; }
.page.active { display: block; }
.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.three-col { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.empty-state { text-align: center; padding: 48px 24px; color: var(--ink-muted); }
.empty-state .emoji { font-size: 40px; display: block; margin-bottom: 12px; }
.overdue-row td { background: #fff8f7 !important; }
.chip {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 9px; border-radius: 6px;
  font-size: 12px; font-weight: 500;
  background: var(--bg); color: var(--ink-soft);
  border: 1px solid var(--border);
}
.sep { height: 1px; background: var(--border); margin: 20px 0; }
.text-muted { color: var(--ink-muted); }
.text-accent { color: var(--accent); }
.flex-between { display: flex; align-items: center; justify-content: space-between; gap: 12px; }

/* Scrollbar */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }

/* ===== RESPONSIVE ===== */
@media (max-width: 900px) {
  #sidebar { width: 60px; }
  .sidebar-logo, .nav-section, .nav-item span, .staff-info { display: none; }
  #main { margin-left: 60px; }
  #content { padding: 20px 16px; }
  .two-col, .three-col { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<!-- ===== LOGIN PAGE ===== -->
<div id="login-page">
  <div class="login-box">
    <div class="logo">📚 LibraCore</div>
    <div class="subtitle">Smart Library Management System</div>
    <div class="field">
      <label>Email Address</label>
      <input type="email" id="login-email" value="aisha@library.ae" placeholder="staff@library.ae">
    </div>
    <div class="field">
      <label>Password</label>
      <input type="password" id="login-pass" value="admin123" placeholder="••••••••">
    </div>
    <button class="login-btn" onclick="doLogin()">Sign In</button>
    <div class="login-hint">Demo: aisha@library.ae / admin123</div>
  </div>
</div>

<!-- ===== APP SHELL ===== -->
<div id="app" style="display:none">
  <!-- SIDEBAR -->
  <aside id="sidebar">
    <div class="sidebar-logo">
      <div style="font-size:22px;margin-bottom:6px">📚</div>
      <h1>LibraCore</h1>
      <small>BITS Pilani Dubai</small>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-section">Main</div>
      <div class="nav-item active" onclick="showPage('dashboard')">
        <span class="nav-icon">🏠</span><span>Dashboard</span>
      </div>
      <div class="nav-item" onclick="showPage('books')">
        <span class="nav-icon">📖</span><span>Books</span>
      </div>
      <div class="nav-item" onclick="showPage('members')">
        <span class="nav-icon">👥</span><span>Members</span>
      </div>
      <div class="nav-section">Transactions</div>
      <div class="nav-item" onclick="showPage('borrows')">
        <span class="nav-icon">🔄</span><span>Borrows</span>
        <span class="nav-badge" id="badge-overdue">0</span>
      </div>
      <div class="nav-item" onclick="showPage('fines')">
        <span class="nav-icon">💰</span><span>Fines</span>
      </div>
      <div class="nav-item" onclick="showPage('reservations')">
        <span class="nav-icon">🔖</span><span>Reservations</span>
      </div>
      <div class="nav-section">Analysis</div>
      <div class="nav-item" onclick="showPage('queries')">
        <span class="nav-icon">🔬</span><span>SQL Reports</span>
      </div>
      <div class="nav-item" onclick="showPage('audit')">
        <span class="nav-icon">📋</span><span>Audit Log</span>
      </div>
    </nav>
    <div class="sidebar-footer">
      <div class="staff-pill" onclick="doLogout()">
        <div class="staff-avatar" id="staff-avatar">A</div>
        <div class="staff-info">
          <div class="name" id="staff-name-display">Loading…</div>
          <div class="role" id="staff-role-display"></div>
        </div>
        <span style="color:rgba(255,255,255,.3);font-size:12px">↩</span>
      </div>
    </div>
  </aside>

  <!-- MAIN -->
  <main id="main">
    <div id="topbar">
      <h2 id="page-title">Dashboard</h2>
      <div class="topbar-actions" id="topbar-actions"></div>
    </div>
    <div id="content">

      <!-- ====== DASHBOARD ====== -->
      <div class="page active" id="page-dashboard">
        <div class="stats-grid" id="stats-grid">
          <!-- populated by JS -->
        </div>
        <div class="two-col">
          <div class="card">
            <div class="card-header"><h3>Active Borrows</h3><a class="btn btn-ghost btn-sm" onclick="showPage('borrows')">View all →</a></div>
            <div class="table-wrap">
              <table id="dash-borrow-table">
                <thead><tr><th>Member</th><th>Book</th><th>Due</th><th>Status</th></tr></thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
          <div class="card">
            <div class="card-header"><h3>Pending Fines</h3><a class="btn btn-ghost btn-sm" onclick="showPage('fines')">View all →</a></div>
            <div class="table-wrap">
              <table id="dash-fines-table">
                <thead><tr><th>Member</th><th>Book</th><th>Amount</th><th>Status</th></tr></thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- ====== BOOKS ====== -->
      <div class="page" id="page-books">
        <div class="search-row">
          <div class="search-box"><input type="text" id="book-search" placeholder="Search by title, ISBN, author…" oninput="loadBooks()"></div>
          <select class="filter-sel" id="book-genre-filter" onchange="loadBooks()">
            <option value="">All Genres</option>
          </select>
          <select class="filter-sel" id="book-avail-filter" onchange="loadBooks()">
            <option value="">All Copies</option>
            <option value="1">Available Only</option>
          </select>
        </div>
        <div class="card">
          <div class="card-header">
            <h3>Book Catalogue</h3>
            <button class="btn btn-primary btn-sm" onclick="openAddBook()">＋ Add Book</button>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Title</th><th>Author</th><th>Genre</th><th>ISBN</th><th>Publisher</th><th>Copies</th><th>Rack</th><th>Actions</th></tr></thead>
              <tbody id="books-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ====== MEMBERS ====== -->
      <div class="page" id="page-members">
        <div class="search-row">
          <div class="search-box"><input type="text" id="member-search" placeholder="Search by name or email…" oninput="loadMembers()"></div>
          <select class="filter-sel" id="member-type-filter" onchange="loadMembers()">
            <option value="">All Types</option>
            <option>Student</option><option>Faculty</option><option>Staff</option><option>External</option>
          </select>
          <select class="filter-sel" id="member-status-filter" onchange="loadMembers()">
            <option value="">All Status</option>
            <option>Active</option><option>Suspended</option><option>Expired</option>
          </select>
        </div>
        <div class="card">
          <div class="card-header">
            <h3>Member Directory</h3>
            <button class="btn btn-primary btn-sm" onclick="openAddMember()">＋ Add Member</button>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Name</th><th>Email</th><th>Type</th><th>Joined</th><th>Status</th><th>Borrows</th><th>Fine</th><th>Actions</th></tr></thead>
              <tbody id="members-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ====== BORROWS ====== -->
      <div class="page" id="page-borrows">
        <div class="two-col" style="margin-bottom:20px">
          <div class="card">
            <div class="card-header"><h3>📤 Issue Book</h3></div>
            <div class="card-body">
              <div class="form-grid">
                <div class="field">
                  <label>Member ID</label>
                  <input type="number" id="issue-member-id" placeholder="Enter member ID">
                </div>
                <div class="field">
                  <label>Book ID</label>
                  <input type="number" id="issue-book-id" placeholder="Enter book ID">
                </div>
              </div>
              <button class="btn btn-primary" style="margin-top:12px" onclick="issueBook()">Issue Book</button>
              <div id="issue-result" style="margin-top:10px;font-size:13px"></div>
            </div>
          </div>
          <div class="card">
            <div class="card-header"><h3>📥 Return Book</h3></div>
            <div class="card-body">
              <div class="field">
                <label>Borrow ID</label>
                <input type="number" id="return-borrow-id" placeholder="Enter borrow transaction ID">
              </div>
              <button class="btn btn-success" style="margin-top:12px" onclick="returnBook()">Process Return</button>
              <div id="return-result" style="margin-top:10px;font-size:13px"></div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><h3>Active & Overdue Borrows</h3><button class="btn btn-ghost btn-sm" onclick="loadBorrows()">↻ Refresh</button></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>ID</th><th>Member</th><th>Book</th><th>Borrowed</th><th>Due</th><th>Days Late</th><th>Status</th><th>Action</th></tr></thead>
              <tbody id="borrows-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ====== FINES ====== -->
      <div class="page" id="page-fines">
        <div class="search-row">
          <select class="filter-sel" id="fine-status-filter" onchange="loadFines()">
            <option value="">All</option>
            <option>Pending</option><option>Partial</option><option>Paid</option><option>Waived</option>
          </select>
        </div>
        <div class="card">
          <div class="card-header"><h3>Fines Register</h3></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Fine ID</th><th>Member</th><th>Book</th><th>Due Date</th><th>Amount</th><th>Paid</th><th>Outstanding</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody id="fines-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ====== RESERVATIONS ====== -->
      <div class="page" id="page-reservations">
        <div class="two-col" style="margin-bottom:20px">
          <div class="card">
            <div class="card-header"><h3>🔖 New Reservation</h3></div>
            <div class="card-body">
              <div class="form-grid">
                <div class="field">
                  <label>Member ID</label>
                  <input type="number" id="res-member-id" placeholder="Member ID">
                </div>
                <div class="field">
                  <label>Book ID</label>
                  <input type="number" id="res-book-id" placeholder="Book ID">
                </div>
              </div>
              <button class="btn btn-primary" style="margin-top:12px" onclick="makeReservation()">Reserve</button>
              <div id="res-result" style="margin-top:10px;font-size:13px"></div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><h3>Pending Reservations</h3><button class="btn btn-ghost btn-sm" onclick="loadReservations()">↻ Refresh</button></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>ID</th><th>Member</th><th>Book</th><th>Reserved On</th><th>Available</th><th>Status</th></tr></thead>
              <tbody id="reservations-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ====== SQL REPORTS ====== -->
      <div class="page" id="page-queries">
        <p class="section-sub">Demonstrating advanced SQL: nested subqueries, correlated subqueries, multi-table JOINs, aggregate functions, and stored procedure calls.</p>
        <div style="display:flex;flex-direction:column;gap:20px">
          <div class="card">
            <div class="card-header">
              <div>
                <h3>Query 1 – Members Who Have Never Borrowed</h3>
                <div class="text-muted" style="font-size:12px;margin-top:3px">Uses: <span class="chip">NOT IN</span> <span class="chip">Nested Subquery</span></div>
              </div>
              <button class="btn btn-secondary btn-sm" onclick="runQuery('never_borrowed','q1-result')">▶ Run</button>
            </div>
            <div class="card-body">
              <pre style="background:var(--bg);padding:14px;border-radius:8px;font-size:12px;overflow-x:auto;margin-bottom:14px">SELECT member_id, name, email, member_type
FROM Member
WHERE member_id NOT IN (SELECT DISTINCT member_id FROM Borrow);</pre>
              <div id="q1-result"></div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <div>
                <h3>Query 2 – Books With Above-Average Borrow Count</h3>
                <div class="text-muted" style="font-size:12px;margin-top:3px">Uses: <span class="chip">Correlated Subquery</span> <span class="chip">AVG()</span> <span class="chip">Derived Table</span></div>
              </div>
              <button class="btn btn-secondary btn-sm" onclick="runQuery('top_books','q2-result')">▶ Run</button>
            </div>
            <div class="card-body">
              <pre style="background:var(--bg);padding:14px;border-radius:8px;font-size:12px;overflow-x:auto;margin-bottom:14px">SELECT bk.title,
  (SELECT COUNT(*) FROM Borrow br WHERE br.book_id = bk.book_id) AS borrow_count
FROM Book bk
WHERE (SELECT COUNT(*) FROM Borrow br WHERE br.book_id = bk.book_id) >
  (SELECT AVG(cnt) FROM (SELECT COUNT(*) AS cnt FROM Borrow GROUP BY book_id) AS sub)
ORDER BY borrow_count DESC;</pre>
              <div id="q2-result"></div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <div>
                <h3>Query 3 – Overdue Borrows with Fine Details</h3>
                <div class="text-muted" style="font-size:12px;margin-top:3px">Uses: <span class="chip">Multi-table JOIN</span> <span class="chip">LEFT JOIN</span> <span class="chip">DATEDIFF()</span></div>
              </div>
              <button class="btn btn-secondary btn-sm" onclick="runQuery('overdue_detail','q3-result')">▶ Run</button>
            </div>
            <div class="card-body">
              <pre style="background:var(--bg);padding:14px;border-radius:8px;font-size:12px;overflow-x:auto;margin-bottom:14px">SELECT m.name, m.email, bk.title,
  br.due_date, DATEDIFF(NOW(), br.due_date) AS days_late,
  COALESCE(f.amount, 0) AS fine_due
FROM Borrow br
JOIN Member m ON br.member_id = m.member_id
JOIN Book bk  ON br.book_id = bk.book_id
LEFT JOIN Fine f ON br.borrow_id = f.borrow_id
WHERE br.return_date IS NULL AND br.due_date &lt; NOW()
ORDER BY days_late DESC;</pre>
              <div id="q3-result"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- ====== AUDIT LOG ====== -->
      <div class="page" id="page-audit">
        <div class="card">
          <div class="card-header"><h3>System Audit Log</h3><button class="btn btn-ghost btn-sm" onclick="loadAuditLog()">↻ Refresh</button></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Time</th><th>Table</th><th>Operation</th><th>Record ID</th><th>Changed By</th><th>Old Value</th><th>New Value</th></tr></thead>
              <tbody id="audit-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </main>
</div>

<!-- ===== MODALS ===== -->
<div id="modal-container"></div>

<!-- ===== TOAST AREA ===== -->
<div id="toast-area"></div>

<script>
/* ================================================================
   LibraCore – Frontend JavaScript
   All pages: dashboard, books, members, borrows, fines,
   reservations, SQL reports, audit log
================================================================ */

let _staffName = '', _staffRole = '';

/* ---------- UTILS ---------- */
function api(action, params = {}, method = 'GET') {
  const url = 'api.php?action=' + action;
  if (method === 'GET') {
    const qs = new URLSearchParams(params).toString();
    return fetch(url + (qs ? '&' + qs : '')).then(r => r.json());
  } else {
    const fd = new FormData();
    Object.entries(params).forEach(([k, v]) => fd.append(k, v));
    return fetch(url, { method: 'POST', body: fd }).then(r => r.json());
  }
}

function toast(msg, type = 'success') {
  const el = document.createElement('div');
  el.className = `toast toast-${type}`;
  el.innerHTML = (type === 'success' ? '✓' : type === 'error' ? '✗' : 'ℹ') + ' ' + msg;
  document.getElementById('toast-area').appendChild(el);
  setTimeout(() => el.remove(), 3500);
}

function badge(val, cls) {
  return `<span class="badge badge-${cls}">${val}</span>`;
}

function statusBadge(s) {
  const map = {
    Active: 'green', Returned: 'gray', Overdue: 'red', Lost: 'red',
    Pending: 'orange', Partial: 'blue', Paid: 'green', Waived: 'gray',
    Fulfilled: 'green', Cancelled: 'gray', Expired: 'gray',
    Student: 'blue', Faculty: 'purple', Staff: 'gray', External: 'gray',
    Suspended: 'red'
  };
  return badge(s, map[s] || 'gray');
}

function closeModal() {
  document.getElementById('modal-container').innerHTML = '';
}

function openModal(title, bodyHtml, footerHtml = '') {
  document.getElementById('modal-container').innerHTML = `
    <div class="modal-bg" onclick="if(event.target===this)closeModal()">
      <div class="modal">
        <div class="modal-header">
          <h3>${title}</h3>
          <button class="btn btn-ghost btn-sm" onclick="closeModal()">✕</button>
        </div>
        <div class="modal-body">${bodyHtml}</div>
        ${footerHtml ? `<div class="modal-footer">${footerHtml}</div>` : ''}
      </div>
    </div>`;
}

/* ---------- AUTH ---------- */
function doLogin() {
  const email = document.getElementById('login-email').value;
  const password = document.getElementById('login-pass').value;
  api('login', { email, password }, 'POST').then(d => {
    if (d.ok) {
      _staffName = d.name;
      _staffRole = d.role;
      document.getElementById('staff-name-display').textContent = d.name;
      document.getElementById('staff-role-display').textContent = d.role;
      document.getElementById('staff-avatar').textContent = d.name[0].toUpperCase();
      document.getElementById('login-page').style.display = 'none';
      document.getElementById('app').style.display = 'flex';
      loadDashboard();
    } else {
      toast(d.msg, 'error');
    }
  });
}

function doLogout() {
  if (!confirm('Sign out?')) return;
  api('logout', {}, 'POST').then(() => location.reload());
}

/* ---------- NAVIGATION ---------- */
const pageTitles = {
  dashboard: 'Dashboard', books: 'Book Catalogue', members: 'Member Directory',
  borrows: 'Borrow / Return', fines: 'Fines Register', reservations: 'Reservations',
  queries: 'SQL Reports', audit: 'Audit Log'
};

function showPage(page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('page-' + page).classList.add('active');
  document.querySelectorAll('.nav-item').forEach(n => {
    if (n.getAttribute('onclick')?.includes(`'${page}'`)) n.classList.add('active');
  });
  document.getElementById('page-title').textContent = pageTitles[page] || page;

  const loaders = {
    dashboard: loadDashboard, books: loadBooks, members: loadMembers,
    borrows: loadBorrows, fines: loadFines, reservations: loadReservations,
    audit: loadAuditLog
  };
  if (loaders[page]) loaders[page]();
}

/* ---------- DASHBOARD ---------- */
function loadDashboard() {
  api('get_stats').then(d => {
    const g = document.getElementById('stats-grid');
    g.innerHTML = `
      <div class="stat-card" style="--c:#c8622a"><span class="icon">📖</span><div class="val">${d.total_books}</div><div class="lbl">Total Books</div></div>
      <div class="stat-card" style="--c:#1d6a5c"><span class="icon">📚</span><div class="val">${d.total_copies}</div><div class="lbl">Total Copies</div></div>
      <div class="stat-card" style="--c:#1a5faa"><span class="icon">👥</span><div class="val">${d.total_members}</div><div class="lbl">Active Members</div></div>
      <div class="stat-card" style="--c:#d4a84b"><span class="icon">🔄</span><div class="val">${d.active_borrows}</div><div class="lbl">Active Borrows</div></div>
      <div class="stat-card" style="--c:#c0392b"><span class="icon">⚠️</span><div class="val">${d.overdue}</div><div class="lbl">Overdue</div></div>
      <div class="stat-card" style="--c:#8b3a6b"><span class="icon">💰</span><div class="val">AED ${parseFloat(d.pending_fines).toFixed(0)}</div><div class="lbl">Pending Fines</div></div>
    `;
    document.getElementById('badge-overdue').textContent = d.overdue;
  });

  api('get_active_borrows').then(rows => {
    const tb = document.querySelector('#dash-borrow-table tbody');
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="4" class="empty-state"><span class="emoji">✅</span>No active borrows</td></tr>'; return; }
    tb.innerHTML = rows.slice(0, 8).map(r => `
      <tr class="${r.days_overdue > 0 ? 'overdue-row' : ''}">
        <td>${r.member_name}</td>
        <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="${r.book_title}">${r.book_title}</td>
        <td>${r.due_date}</td>
        <td>${r.days_overdue > 0 ? badge('Overdue '+r.days_overdue+'d','red') : badge('Active','green')}</td>
      </tr>`).join('');
  });

  api('get_fines', { status: 'Pending' }).then(rows => {
    const tb = document.querySelector('#dash-fines-table tbody');
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="4" class="empty-state"><span class="emoji">✅</span>No pending fines</td></tr>'; return; }
    tb.innerHTML = rows.slice(0, 8).map(r => `
      <tr>
        <td>${r.member_name}</td>
        <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${r.book_title}</td>
        <td>AED ${parseFloat(r.amount).toFixed(2)}</td>
        <td>${statusBadge(r.status)}</td>
      </tr>`).join('');
  });
}

/* ---------- BOOKS ---------- */
function loadBooks() {
  const q = document.getElementById('book-search')?.value || '';
  const genre = document.getElementById('book-genre-filter')?.value || '';
  const avail = document.getElementById('book-avail-filter')?.value || '';
  api('get_books', { q, genre, avail }).then(books => {
    const tb = document.getElementById('books-tbody');
    if (!books.length) { tb.innerHTML = '<tr><td colspan="8"><div class="empty-state"><span class="emoji">🔍</span>No books found</div></td></tr>'; return; }
    tb.innerHTML = books.map(b => `
      <tr>
        <td><strong>${b.title}</strong>${b.edition ? ` <span class="text-muted">(${b.edition} ed)</span>` : ''}</td>
        <td>${b.author_name || '—'}</td>
        <td><span class="chip">${b.genre_name || '—'}</span></td>
        <td class="text-muted" style="font-size:12px">${b.isbn}</td>
        <td>${b.publisher || '—'}</td>
        <td>
          <span class="${b.available_copies > 0 ? 'badge badge-green' : 'badge badge-red'}">${b.available_copies}/${b.total_copies}</span>
        </td>
        <td class="text-muted">${b.location_rack || '—'}</td>
        <td>
          <button class="btn btn-ghost btn-sm" onclick="viewBookDetail(${b.book_id})">👁</button>
          <button class="btn btn-ghost btn-sm text-accent" onclick="confirmDeleteBook(${b.book_id},'${b.title.replace(/'/g,"\\'")}')">🗑</button>
        </td>
      </tr>`).join('');
  });
}

function loadGenreFilter() {
  api('get_genres').then(genres => {
    const sel = document.getElementById('book-genre-filter');
    if (!sel) return;
    genres.forEach(g => {
      const o = document.createElement('option');
      o.value = g.genre_id; o.textContent = g.genre_name;
      sel.appendChild(o);
    });
  });
}

function viewBookDetail(id) {
  api('get_book', { id }).then(b => {
    openModal(`📖 ${b.title}`, `
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div class="field"><label>ISBN</label><div style="padding:8px 0">${b.isbn}</div></div>
        <div class="field"><label>Edition</label><div style="padding:8px 0">${b.edition || '—'}</div></div>
        <div class="field"><label>Author</label><div style="padding:8px 0">${b.author_name || '—'}</div></div>
        <div class="field"><label>Genre</label><div style="padding:8px 0">${b.genre_name || '—'}</div></div>
        <div class="field"><label>Publisher</label><div style="padding:8px 0">${b.publisher || '—'}</div></div>
        <div class="field"><label>Year</label><div style="padding:8px 0">${b.publish_year || '—'}</div></div>
        <div class="field"><label>Copies</label><div style="padding:8px 0">${b.available_copies} available / ${b.total_copies} total</div></div>
        <div class="field"><label>Rack</label><div style="padding:8px 0">${b.location_rack || '—'}</div></div>
      </div>`,
      `<button class="btn btn-secondary" onclick="closeModal()">Close</button>`
    );
  });
}

function openAddBook() {
  Promise.all([api('get_genres'), api('get_publishers')]).then(([genres, pubs]) => {
    const genOpts = genres.map(g => `<option value="${g.genre_id}">${g.genre_name}</option>`).join('');
    const pubOpts = pubs.map(p => `<option value="${p.publisher_id}">${p.name}</option>`).join('');
    openModal('＋ Add New Book', `
      <div class="form-grid">
        <div class="field field-full"><label>Title *</label><input id="nb-title" type="text" placeholder="Book title"></div>
        <div class="field"><label>ISBN *</label><input id="nb-isbn" type="text" placeholder="978-…"></div>
        <div class="field"><label>Edition</label><input id="nb-edition" type="text" placeholder="e.g. 3rd"></div>
        <div class="field"><label>Publish Year</label><input id="nb-year" type="number" placeholder="2023" min="1800" max="2030"></div>
        <div class="field"><label>Genre</label><select id="nb-genre"><option value="">Select…</option>${genOpts}</select></div>
        <div class="field"><label>Publisher</label><select id="nb-pub"><option value="">Select…</option>${pubOpts}</select></div>
        <div class="field"><label>Total Copies *</label><input id="nb-copies" type="number" value="1" min="1"></div>
        <div class="field"><label>Rack Location</label><input id="nb-rack" type="text" placeholder="e.g. CS-A1"></div>
      </div>`,
      `<button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
       <button class="btn btn-primary" onclick="submitAddBook()">Add Book</button>`
    );
  });
}

function submitAddBook() {
  const data = {
    title: document.getElementById('nb-title').value,
    isbn: document.getElementById('nb-isbn').value,
    edition: document.getElementById('nb-edition').value,
    publish_year: document.getElementById('nb-year').value,
    genre_id: document.getElementById('nb-genre').value,
    publisher_id: document.getElementById('nb-pub').value,
    total_copies: document.getElementById('nb-copies').value,
    location_rack: document.getElementById('nb-rack').value,
  };
  if (!data.title || !data.isbn) { toast('Title and ISBN are required.', 'error'); return; }
  api('add_book', data, 'POST').then(d => {
    if (d.ok) { toast('Book added successfully!'); closeModal(); loadBooks(); }
    else toast(d.msg, 'error');
  });
}

function confirmDeleteBook(id, title) {
  if (confirm(`Delete "${title}"?`)) {
    api('delete_book', { id }, 'POST').then(d => {
      if (d.ok) { toast('Book deleted.'); loadBooks(); }
      else toast(d.msg, 'error');
    });
  }
}

/* ---------- MEMBERS ---------- */
function loadMembers() {
  const q = document.getElementById('member-search')?.value || '';
  const type = document.getElementById('member-type-filter')?.value || '';
  const status = document.getElementById('member-status-filter')?.value || '';
  api('get_members', { q, type, status }).then(rows => {
    const tb = document.getElementById('members-tbody');
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="8"><div class="empty-state"><span class="emoji">🔍</span>No members found</div></td></tr>'; return; }
    tb.innerHTML = rows.map(m => `
      <tr>
        <td><strong>${m.first_name} ${m.last_name}</strong></td>
        <td class="text-muted">${m.email}</td>
        <td>${statusBadge(m.member_type)}</td>
        <td class="text-muted">${m.membership_date}</td>
        <td>${statusBadge(m.status)}</td>
        <td>${m.can_borrow == 1 ? badge('Can Borrow','green') : badge('Blocked','red')}</td>
        <td>${parseFloat(m.outstanding_fine) > 0 ? `<span class="text-accent font-bold">AED ${parseFloat(m.outstanding_fine).toFixed(2)}</span>` : '—'}</td>
        <td>
          <button class="btn btn-ghost btn-sm" onclick="viewMemberHistory(${m.member_id},'${m.first_name} ${m.last_name}')">📋</button>
          <button class="btn btn-ghost btn-sm" onclick="toggleMemberStatus(${m.member_id},'${m.status}')">⚙</button>
        </td>
      </tr>`).join('');
  });
}

function openAddMember() {
  openModal('＋ Add New Member', `
    <div class="form-grid">
      <div class="field"><label>First Name *</label><input id="nm-fn" type="text" placeholder="First name"></div>
      <div class="field"><label>Last Name *</label><input id="nm-ln" type="text" placeholder="Last name"></div>
      <div class="field"><label>Email *</label><input id="nm-email" type="email" placeholder="email@example.com"></div>
      <div class="field"><label>Phone</label><input id="nm-phone" type="text" placeholder="+971…"></div>
      <div class="field"><label>Member Type</label>
        <select id="nm-type"><option>Student</option><option>Faculty</option><option>Staff</option><option>External</option></select>
      </div>
      <div class="field field-full"><label>Address</label><textarea id="nm-addr" placeholder="Postal address"></textarea></div>
    </div>`,
    `<button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
     <button class="btn btn-primary" onclick="submitAddMember()">Add Member</button>`
  );
}

function submitAddMember() {
  const data = {
    first_name: document.getElementById('nm-fn').value,
    last_name: document.getElementById('nm-ln').value,
    email: document.getElementById('nm-email').value,
    phone: document.getElementById('nm-phone').value,
    member_type: document.getElementById('nm-type').value,
    address: document.getElementById('nm-addr').value
  };
  if (!data.first_name || !data.last_name || !data.email) { toast('Name and email required.', 'error'); return; }
  api('add_member', data, 'POST').then(d => {
    if (d.ok) { toast('Member added. ID: ' + d.id); closeModal(); loadMembers(); }
    else toast(d.msg, 'error');
  });
}

function viewMemberHistory(id, name) {
  api('get_member_history', { id }).then(rows => {
    const trs = rows.length ? rows.map(r => `
      <tr>
        <td>${r.borrow_id}</td>
        <td>${r.title}</td>
        <td>${r.borrow_date}</td>
        <td>${r.due_date}</td>
        <td>${r.return_date || '—'}</td>
        <td>${statusBadge(r.status)}</td>
        <td>${parseFloat(r.fine_amount) > 0 ? 'AED ' + parseFloat(r.fine_amount).toFixed(2) : '—'}</td>
      </tr>`).join('') :
      '<tr><td colspan="7"><div class="empty-state"><span class="emoji">📭</span>No borrow history</div></td></tr>';
    openModal(`📋 Borrow History – ${name}`, `
      <div class="table-wrap">
        <table>
          <thead><tr><th>ID</th><th>Book</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th><th>Fine</th></tr></thead>
          <tbody>${trs}</tbody>
        </table>
      </div>`, `<button class="btn btn-secondary" onclick="closeModal()">Close</button>`);
  });
}

function toggleMemberStatus(id, currentStatus) {
  const newStatus = currentStatus === 'Active' ? 'Suspended' : 'Active';
  if (confirm(`Change status to ${newStatus}?`)) {
    api('update_member_status', { id, status: newStatus }, 'POST')
      .then(() => { toast(`Member status updated to ${newStatus}.`); loadMembers(); });
  }
}

/* ---------- BORROWS ---------- */
function loadBorrows() {
  api('get_active_borrows').then(rows => {
    const tb = document.getElementById('borrows-tbody');
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="8"><div class="empty-state"><span class="emoji">📭</span>No active borrows</div></td></tr>'; return; }
    tb.innerHTML = rows.map(r => `
      <tr class="${r.days_overdue > 0 ? 'overdue-row' : ''}">
        <td>${r.borrow_id}</td>
        <td>${r.member_name}</td>
        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="${r.book_title}">${r.book_title}</td>
        <td>${r.borrow_date}</td>
        <td>${r.due_date}</td>
        <td>${r.days_overdue > 0 ? `<strong class="text-accent">${r.days_overdue}d</strong>` : '—'}</td>
        <td>${r.days_overdue > 0 ? badge('Overdue','red') : badge('Active','green')}</td>
        <td>
          <button class="btn btn-success btn-sm" onclick="quickReturn(${r.borrow_id})">Return</button>
        </td>
      </tr>`).join('');
  });
}

function issueBook() {
  const member_id = document.getElementById('issue-member-id').value;
  const book_id   = document.getElementById('issue-book-id').value;
  if (!member_id || !book_id) { toast('Enter both Member ID and Book ID.', 'error'); return; }
  api('issue_book', { member_id, book_id }, 'POST').then(d => {
    const el = document.getElementById('issue-result');
    el.style.color = d.ok ? 'var(--success)' : 'var(--danger)';
    el.textContent = d.msg;
    if (d.ok) { toast(d.msg); loadBorrows(); }
  });
}

function returnBook() {
  const borrow_id = document.getElementById('return-borrow-id').value;
  if (!borrow_id) { toast('Enter Borrow ID.', 'error'); return; }
  api('return_book', { borrow_id }, 'POST').then(d => {
    const el = document.getElementById('return-result');
    el.style.color = d.ok ? 'var(--success)' : 'var(--danger)';
    el.textContent = d.msg;
    if (d.ok) { toast(d.msg); loadBorrows(); }
  });
}

function quickReturn(borrow_id) {
  if (!confirm('Process return for borrow #' + borrow_id + '?')) return;
  api('return_book', { borrow_id }, 'POST').then(d => {
    toast(d.msg, d.ok ? 'success' : 'error');
    if (d.ok) loadBorrows();
  });
}

/* ---------- FINES ---------- */
function loadFines() {
  const status = document.getElementById('fine-status-filter')?.value || '';
  api('get_fines', { status }).then(rows => {
    const tb = document.getElementById('fines-tbody');
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="9"><div class="empty-state"><span class="emoji">✅</span>No fines</div></td></tr>'; return; }
    tb.innerHTML = rows.map(f => `
      <tr>
        <td>${f.fine_id}</td>
        <td>${f.member_name}</td>
        <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${f.book_title}</td>
        <td>${f.due_date}</td>
        <td>AED ${parseFloat(f.amount).toFixed(2)}</td>
        <td>AED ${parseFloat(f.paid_amount).toFixed(2)}</td>
        <td><strong>AED ${(parseFloat(f.amount)-parseFloat(f.paid_amount)).toFixed(2)}</strong></td>
        <td>${statusBadge(f.status)}</td>
        <td>
          ${f.status !== 'Paid' && f.status !== 'Waived' ? `
            <button class="btn btn-success btn-sm" onclick="payFine(${f.fine_id}, ${f.amount - f.paid_amount})">Pay</button>
            <button class="btn btn-ghost btn-sm" onclick="waiveFine(${f.fine_id})">Waive</button>
          ` : '—'}
        </td>
      </tr>`).join('');
  });
}

function payFine(fine_id, outstanding) {
  const amount = prompt(`Pay fine #${fine_id}\nOutstanding: AED ${parseFloat(outstanding).toFixed(2)}\n\nEnter payment amount:`, outstanding.toFixed(2));
  if (!amount) return;
  api('pay_fine', { fine_id, amount }, 'POST').then(() => { toast('Payment recorded.'); loadFines(); });
}

function waiveFine(fine_id) {
  if (!confirm('Waive fine #' + fine_id + '?')) return;
  api('waive_fine', { fine_id }, 'POST').then(() => { toast('Fine waived.'); loadFines(); });
}

/* ---------- RESERVATIONS ---------- */
function loadReservations() {
  api('get_reservations').then(rows => {
    const tb = document.getElementById('reservations-tbody');
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="6"><div class="empty-state"><span class="emoji">🔖</span>No pending reservations</div></td></tr>'; return; }
    tb.innerHTML = rows.map(r => `
      <tr>
        <td>${r.reservation_id}</td>
        <td>${r.member_name}</td>
        <td>${r.book_title}</td>
        <td>${r.reserved_on}</td>
        <td>${r.available_copies > 0 ? badge('Yes','green') : badge('No','red')}</td>
        <td>${statusBadge(r.status)}</td>
      </tr>`).join('');
  });
}

function makeReservation() {
  const member_id = document.getElementById('res-member-id').value;
  const book_id   = document.getElementById('res-book-id').value;
  if (!member_id || !book_id) { toast('Enter both Member ID and Book ID.', 'error'); return; }
  api('reserve_book', { member_id, book_id }, 'POST').then(d => {
    const el = document.getElementById('res-result');
    el.style.color = d.ok ? 'var(--success)' : 'var(--danger)';
    el.textContent = d.ok ? 'Reservation created successfully.' : d.msg;
    if (d.ok) { toast('Reservation created.'); loadReservations(); }
  });
}

/* ---------- SQL REPORTS ---------- */
function runQuery(qname, resultDivId) {
  const div = document.getElementById(resultDivId);
  div.innerHTML = '<div class="text-muted" style="padding:12px">⏳ Running query…</div>';
  api('query_' + qname).then(rows => {
    if (!rows.length) { div.innerHTML = '<div class="empty-state"><span class="emoji">🔍</span>No results returned.</div>'; return; }
    const cols = Object.keys(rows[0]);
    div.innerHTML = `
      <div class="table-wrap">
        <table>
          <thead><tr>${cols.map(c => `<th>${c}</th>`).join('')}</tr></thead>
          <tbody>${rows.map(r => `<tr>${cols.map(c => `<td>${r[c] ?? '—'}</td>`).join('')}</tr>`).join('')}</tbody>
        </table>
      </div>
      <div class="text-muted" style="font-size:12px;margin-top:8px">${rows.length} row(s) returned.</div>`;
  });
}

/* ---------- AUDIT LOG ---------- */
function loadAuditLog() {
  api('get_audit_log').then(rows => {
    const tb = document.getElementById('audit-tbody');
    if (!rows.length) { tb.innerHTML = '<tr><td colspan="7"><div class="empty-state">No audit records yet.</div></td></tr>'; return; }
    const opClass = { INSERT: 'green', UPDATE: 'blue', DELETE: 'red' };
    tb.innerHTML = rows.map(r => `
      <tr>
        <td class="text-muted" style="font-size:12px;white-space:nowrap">${r.change_time}</td>
        <td><span class="chip">${r.table_name}</span></td>
        <td>${badge(r.operation, opClass[r.operation] || 'gray')}</td>
        <td>${r.record_id || '—'}</td>
        <td class="text-muted">${r.changed_by || '—'}</td>
        <td class="text-muted" style="font-size:12px;max-width:120px;overflow:hidden;text-overflow:ellipsis">${r.old_value || '—'}</td>
        <td class="text-muted" style="font-size:12px;max-width:120px;overflow:hidden;text-overflow:ellipsis">${r.new_value || '—'}</td>
      </tr>`).join('');
  });
}

/* ---------- INIT ---------- */
window.onload = () => {
  loadGenreFilter();
  // Check if already logged in (session persists)
  <?php if (isLoggedIn()): ?>
    _staffName = '<?= $_SESSION['staff_name'] ?>';
    _staffRole = '<?= $_SESSION['staff_role'] ?>';
    document.getElementById('staff-name-display').textContent = _staffName;
    document.getElementById('staff-role-display').textContent = _staffRole;
    document.getElementById('staff-avatar').textContent = _staffName[0].toUpperCase();
    document.getElementById('login-page').style.display = 'none';
    document.getElementById('app').style.display = 'flex';
    loadDashboard();
  <?php endif; ?>
};
</script>
</body>
</html>
