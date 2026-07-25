<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
sessionCheck();
$pdo = getDbConnection();
logActivity($pdo, $_SESSION['user_id'], $_SESSION['username'], 'viewed_disputes');
$initials = getInitials($_SESSION['username']);

$disputes = [
    ['id' => 'DSP-2025-001', 'subject' => 'Billing Discrepancy', 'status' => 'Open', 'updated' => '2025-07-24'],
    ['id' => 'DSP-2025-002', 'subject' => 'Service Quality Issue', 'status' => 'In Review', 'updated' => '2025-07-23'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Help & Disputes — System Access</title>
<style>
  :root{
    --ink:#1C2430; --ink-soft:#3A4454; --paper:#F6F4EF; --panel:#FFFFFF; --line:#E4E0D6;
    --amber:#E8A23D; --amber-deep:#C97F1F; --sage:#7FA684; --sage-soft:#EAF1EA;
    --slate:#6B7280; --lilac:#8B7FC7; --lilac-soft:#EFECF8; --amber-soft:#FBF0DD;
    --coral-soft:#F9E9E4; --coral:#C97155; --radius:14px;
    --shadow: 0 1px 2px rgba(28,36,48,0.04), 0 8px 24px rgba(28,36,48,0.06);
  }
  *{box-sizing:border-box; margin:0; padding:0;}
  body{
    font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
    background:var(--paper); color:var(--ink); -webkit-font-smoothing:antialiased;
  }
  .app{ display:grid; grid-template-columns:76px 1fr; min-height:100vh; }
  .sidebar{
    background:var(--ink); display:flex; flex-direction:column; align-items:center;
    padding:22px 0; gap:28px;
  }
  .brand-mark{
    width:34px; height:34px; border-radius:9px;
    background:linear-gradient(155deg, var(--amber), var(--amber-deep));
    display:flex; align-items:center; justify-content:center;
    font-weight:700; color:var(--ink); font-size:15px; text-decoration:none;
  }
  .nav-icons{ display:flex; flex-direction:column; gap:6px; flex:1; }
  .nav-icons a{
    width:44px; height:44px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    color:rgba(255,255,255,0.45); text-decoration:none;
    transition:background .15s ease, color .15s ease;
  }
  .nav-icons a:hover{ color:rgba(255,255,255,0.85); background:rgba(255,255,255,0.06); }
  .nav-icons a.active{ color:var(--ink); background:var(--amber); }
  .nav-icons svg{ width:19px; height:19px; }
  .avatar{
    width:34px; height:34px; border-radius:50%; background:var(--lilac);
    display:flex; align-items:center; justify-content:center;
    color:#fff; font-size:11px; font-weight:700;
  }
  .logout-link{
    width:44px; height:44px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    color:rgba(255,255,255,0.35); transition:color .15s ease;
  }
  .logout-link:hover{ color:#ef4444; }
  main{ padding:36px 44px 60px; max-width:1000px; width:100%; }
  h1{ font-weight:600; font-size:28px; margin-bottom:6px; }
  .subtext{ color:var(--slate); font-size:14px; margin-bottom:24px; }
  .card{ background:var(--panel); border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow); padding:24px; margin-bottom:16px; }
  .card h3{ font-size:15px; font-weight:600; margin-bottom:6px; }
  .card p{ font-size:13px; color:var(--slate); margin-bottom:14px; }
  .btn{
    display:inline-flex; align-items:center; gap:8px; padding:9px 16px; border-radius:9px;
    font-size:13px; font-weight:600; border:1px solid var(--line); background:var(--panel);
    color:var(--ink); cursor:pointer; text-decoration:none;
    transition:transform .12s ease, box-shadow .12s ease;
  }
  .btn:hover{ transform:translateY(-1px); box-shadow:0 4px 12px rgba(28,36,48,0.08); }
  .btn.primary{ background:var(--ink); color:#fff; border-color:var(--ink); }
  .btn svg{ width:15px; height:15px; }
  table{ width:100%; border-collapse:collapse; font-size:13.5px; }
  th{ text-align:left; padding:12px 16px; font-size:11px; text-transform:uppercase; letter-spacing:.06em; color:var(--slate); border-bottom:1px solid var(--line); }
  td{ padding:12px 16px; border-bottom:1px solid var(--line); }
  tr:last-child td{ border-bottom:none; }
  .badge{ display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
  .badge.open{ background:var(--coral-soft); color:var(--coral); }
  .badge.in-review{ background:var(--amber-soft); color:var(--amber-deep); }
  label{ display:block; font-size:12px; font-weight:600; color:var(--ink-soft); margin-bottom:4px; }
  input, select, textarea{ width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:8px; font-size:13px; background:var(--panel); }
  .grid-2{ display:grid; grid-template-columns:1fr 1fr; gap:16px; }
  @media (max-width: 860px){
    .app{ grid-template-columns:64px 1fr; }
    main{ padding:28px 20px 50px; }
    h1{ font-size:22px; }
    .grid-2{ grid-template-columns:1fr; }
  }
</style>
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <a href="dashboard.php" class="brand-mark">SA</a>
    <nav class="nav-icons">
      <a href="dashboard.php" title="Dashboard"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg></a>
      <a href="requests.php" title="Requests"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></a>
      <a href="tracking.php" title="Tracking"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></a>
      <a href="messages.php" title="Messages"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></a>
      <a href="disputes.php" class="active" title="Disputes"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg></a>
      <a href="settings.php" title="Settings"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.8-.3 1.6 1.6 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.2a1.6 1.6 0 0 0-1-1.5 1.6 1.6 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.6 1.6 0 0 0 .3-1.8 1.6 1.6 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.2a1.6 1.6 0 0 0 1.5-1 1.6 1.6 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 1.8.3H9a1.6 1.6 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.2a1.6 1.6 0 0 0 1 1.5 1.6 1.6 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0-.3 1.8V9a1.6 1.6 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.2a1.6 1.6 0 0 0-1.5 1z"/></svg></a>
    </nav>
    <a href="logs.php" title="Activity Logs"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:rgba(255,255,255,0.35);margin-bottom:4px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></a>
    <div class="avatar" title="<?php echo htmlspecialchars($_SESSION['username']); ?>"><?php echo $initials; ?></div>
    <a href="auth/logout.php" class="logout-link" title="Logout"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></a>
  </aside>
  <main>
    <h1>Help & Disputes</h1>
    <p class="subtext">Submit support tickets and track dispute resolutions.</p>
    <div class="grid-2">
      <div class="card">
        <h3>Submit a Ticket</h3>
        <p>Fill out the form below and we'll get back to you.</p>
        <form method="post" action="disputes.php">
          <div style="margin-bottom:12px;">
            <label>Subject</label>
            <input type="text" placeholder="e.g., Billing Issue">
          </div>
          <div style="margin-bottom:12px;">
            <label>Category</label>
            <select>
              <option>Billing</option>
              <option>Service Quality</option>
              <option>Account Access</option>
              <option>Technical Issue</option>
              <option>Other</option>
            </select>
          </div>
          <div style="margin-bottom:12px;">
            <label>Description</label>
            <textarea rows="4" placeholder="Describe your issue in detail..."></textarea>
          </div>
          <button type="submit" class="btn primary" style="justify-content:center;width:100%;">Submit Ticket</button>
        </form>
      </div>
      <div>
        <h3 style="font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--ink-soft);margin-bottom:14px;">Your Tickets</h3>
        <div class="card" style="padding:0;">
          <table>
            <thead><tr><th>ID</th><th>Subject</th><th>Status</th><th>Updated</th></tr></thead>
            <tbody>
              <?php if (count($disputes) > 0): ?>
                <?php foreach ($disputes as $d): ?>
                <tr>
                  <td style="font-weight:600;"><?php echo $d['id']; ?></td>
                  <td><?php echo htmlspecialchars($d['subject']); ?></td>
                  <td><span class="badge <?php echo strtolower(str_replace(' ', '-', $d['status'])); ?>"><?php echo $d['status']; ?></span></td>
                  <td style="color:var(--slate);"><?php echo $d['updated']; ?></td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--slate);">No tickets submitted yet.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>
</body>
</html>
