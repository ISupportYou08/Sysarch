<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
sessionCheck();
$pdo = getDbConnection();
logActivity($pdo, $_SESSION['user_id'], $_SESSION['username'], 'viewed_settings');
$initials = getInitials($_SESSION['username']);

$stmt = $pdo->prepare('SELECT username, email, created_at, last_login FROM users WHERE id = :id');
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings — System Access</title>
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
  main{ padding:36px 44px 60px; max-width:800px; width:100%; }
  h1{ font-weight:600; font-size:28px; margin-bottom:6px; }
  .subtext{ color:var(--slate); font-size:14px; margin-bottom:24px; }
  .card{ background:var(--panel); border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow); padding:24px; margin-bottom:20px; }
  .card h3{ font-size:15px; font-weight:600; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid var(--line); }
  .field{ margin-bottom:16px; }
  .field label{ display:block; font-size:12px; font-weight:600; color:var(--ink-soft); margin-bottom:4px; }
  .field .value{ font-size:14px; color:var(--ink); padding:8px 0; }
  .field input{ width:100%; padding:10px 12px; border:1px solid var(--line); border-radius:8px; font-size:13px; background:var(--panel); }
  .btn{
    display:inline-flex; align-items:center; gap:8px; padding:9px 16px; border-radius:9px;
    font-size:13px; font-weight:600; border:1px solid var(--line); background:var(--panel);
    color:var(--ink); cursor:pointer; text-decoration:none;
    transition:transform .12s ease, box-shadow .12s ease;
  }
  .btn:hover{ transform:translateY(-1px); box-shadow:0 4px 12px rgba(28,36,48,0.08); }
  .btn.primary{ background:var(--ink); color:#fff; border-color:var(--ink); }
  .btn.danger{ background:var(--coral-soft); color:var(--coral); border-color:var(--coral-soft); }
  .btn svg{ width:15px; height:15px; }
  @media (max-width: 860px){
    .app{ grid-template-columns:64px 1fr; }
    main{ padding:28px 20px 50px; }
    h1{ font-size:22px; }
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
      <a href="disputes.php" title="Disputes"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg></a>
      <a href="settings.php" class="active" title="Settings"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.8-.3 1.6 1.6 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.2a1.6 1.6 0 0 0-1-1.5 1.6 1.6 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.6 1.6 0 0 0 .3-1.8 1.6 1.6 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.2a1.6 1.6 0 0 0 1.5-1 1.6 1.6 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 1.8.3H9a1.6 1.6 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.2a1.6 1.6 0 0 0 1 1.5 1.6 1.6 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0-.3 1.8V9a1.6 1.6 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.2a1.6 1.6 0 0 0-1.5 1z"/></svg></a>
    </nav>
    <a href="logs.php" title="Activity Logs"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:rgba(255,255,255,0.35);margin-bottom:4px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></a>
    <div class="avatar" title="<?php echo htmlspecialchars($_SESSION['username']); ?>"><?php echo $initials; ?></div>
    <a href="auth/logout.php" class="logout-link" title="Logout"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></a>
  </aside>
  <main>
    <h1>Account Settings</h1>
    <p class="subtext">Manage your profile, security preferences, and account details.</p>

    <div class="card">
      <h3>Profile Information</h3>
      <div class="field">
        <label>Username</label>
        <div class="value"><?php echo htmlspecialchars($user['username']); ?></div>
      </div>
      <div class="field">
        <label>Email</label>
        <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
      </div>
      <div class="field">
        <label>Member Since</label>
        <div class="value"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></div>
      </div>
      <div class="field">
        <label>Last Login</label>
        <div class="value"><?php echo $user['last_login'] ? date('F j, Y g:i A', strtotime($user['last_login'])) : 'N/A'; ?></div>
      </div>
    </div>

    <div class="card">
      <h3>Security</h3>
      <div class="field">
        <label>Password</label>
        <div class="value">••••••••</div>
      </div>
      <a href="reset-password.php" class="btn primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Change Password
      </a>
    </div>

    <div class="card">
      <h3>Session</h3>
      <div class="field">
        <label>Session Timeout</label>
        <div class="value">30 minutes of inactivity</div>
      </div>
      <a href="auth/logout.php" class="btn danger">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Log Out
      </a>
    </div>
  </main>
</div>
</body>
</html>
