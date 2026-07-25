<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

sessionCheck();

$pdo = getDbConnection();

logActivity($pdo, $_SESSION['user_id'], $_SESSION['username'], 'viewed_dashboard');

$recentLogs = getRecentLogs($pdo, $_SESSION['user_id'], 5);
$initials = getInitials($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — System Access</title>
<style>
  :root{
    --ink:#1C2430;
    --ink-soft:#3A4454;
    --paper:#F6F4EF;
    --panel:#FFFFFF;
    --line:#E4E0D6;
    --amber:#E8A23D;
    --amber-deep:#C97F1F;
    --sage:#7FA684;
    --sage-soft:#EAF1EA;
    --slate:#6B7280;
    --lilac:#8B7FC7;
    --lilac-soft:#EFECF8;
    --amber-soft:#FBF0DD;
    --coral-soft:#F9E9E4;
    --coral:#C97155;
    --radius:14px;
    --shadow: 0 1px 2px rgba(28,36,48,0.04), 0 8px 24px rgba(28,36,48,0.06);
  }
  *{box-sizing:border-box; margin:0; padding:0;}
  body{
    font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
    background:var(--paper);
    color:var(--ink);
    -webkit-font-smoothing:antialiased;
  }
  .app{ display:grid; grid-template-columns:76px 1fr; min-height:100vh; }

  .sidebar{
    background:var(--ink);
    display:flex; flex-direction:column; align-items:center;
    padding:22px 0; gap:28px; position:relative;
  }
  .brand-mark{
    width:34px; height:34px; border-radius:9px;
    background:linear-gradient(155deg, var(--amber), var(--amber-deep));
    display:flex; align-items:center; justify-content:center;
    font-weight:700; color:var(--ink); font-size:15px;
    text-decoration:none;
  }
  .nav-icons{
    display:flex; flex-direction:column; gap:6px; flex:1;
  }
  .nav-icons a{
    width:44px; height:44px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    color:rgba(255,255,255,0.45);
    text-decoration:none;
    transition:background .15s ease, color .15s ease;
    position:relative;
  }
  .nav-icons a:hover{ color:rgba(255,255,255,0.85); background:rgba(255,255,255,0.06); }
  .nav-icons a.active{ color:var(--ink); background:var(--amber); }
  .nav-icons svg{ width:19px; height:19px; }
  .avatar{
    width:34px; height:34px; border-radius:50%;
    background:var(--lilac);
    display:flex; align-items:center; justify-content:center;
    color:#fff; font-size:11px; font-weight:700;
  }

  main{ padding:36px 44px 60px; max-width:1200px; width:100%; }

  .eyebrow{
    font-size:11px; letter-spacing:.14em; text-transform:uppercase;
    color:var(--amber-deep);
    display:flex; align-items:center; gap:8px;
    margin-bottom:10px;
  }
  .eyebrow .dot{
    width:6px; height:6px; border-radius:50%;
    background:var(--sage);
    box-shadow:0 0 0 3px var(--sage-soft);
    animation:pulse 2.2s ease-in-out infinite;
  }
  @keyframes pulse{
    0%,100%{ box-shadow:0 0 0 3px var(--sage-soft); }
    50%{ box-shadow:0 0 0 6px var(--sage-soft); }
  }

  h1{
    font-weight:600; font-size:30px; letter-spacing:-0.01em;
    margin-bottom:6px;
  }
  .subtext{ color:var(--slate); font-size:14.5px; max-width:560px; line-height:1.5; margin-bottom:28px;}

  .card{
    background:var(--panel);
    border:1px solid var(--line);
    border-radius:var(--radius);
    box-shadow:var(--shadow);
  }

  .section-label{
    display:flex; align-items:center; justify-content:space-between;
    margin-bottom:14px;
  }
  .section-label h2{
    font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:.06em;
    color:var(--ink-soft);
  }
  .section-label .meta{
    font-size:11px; color:var(--slate);
  }

  .actions-card{ padding:22px 24px 24px; margin-bottom:28px; }
  .actions-row{ display:flex; gap:10px; flex-wrap:wrap; }
  .btn{
    display:inline-flex; align-items:center; gap:8px;
    padding:10px 16px;
    border-radius:9px;
    font-size:13.5px; font-weight:600;
    border:1px solid var(--line);
    background:var(--panel);
    color:var(--ink);
    cursor:pointer; text-decoration:none;
    transition:transform .12s ease, box-shadow .12s ease, border-color .12s ease;
  }
  .btn:hover{ transform:translateY(-1px); box-shadow:0 4px 12px rgba(28,36,48,0.08); }
  .btn.primary{
    background:var(--ink); color:#fff; border-color:var(--ink);
  }
  .btn svg{ width:15px; height:15px; }

  .quick-grid{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:16px;
    margin-bottom:36px;
  }
  .quick-card{
    padding:20px;
    display:flex; align-items:flex-start; gap:14px;
    cursor:pointer;
    transition:transform .15s ease, box-shadow .15s ease, border-color .15s ease;
    text-decoration:none;
    color:inherit;
  }
  .quick-card:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 28px rgba(28,36,48,0.09);
    border-color:#D8D2C3;
  }
  .quick-icon{
    width:38px; height:38px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    flex-shrink:0;
  }
  .quick-icon svg{ width:18px; height:18px; }
  .quick-icon.blue{ background:var(--lilac-soft); color:var(--lilac); }
  .quick-icon.sage{ background:var(--sage-soft); color:#4F7A56; }
  .quick-icon.amber{ background:var(--amber-soft); color:var(--amber-deep); }
  .quick-icon.coral{ background:var(--coral-soft); color:var(--coral); }
  .quick-body h3{ font-size:14.5px; font-weight:600; margin-bottom:3px; }
  .quick-body p{ font-size:12.5px; color:var(--slate); line-height:1.4; }
  .quick-arrow{ margin-left:auto; color:var(--slate); align-self:center; opacity:0; transition:opacity .15s ease, transform .15s ease; }
  .quick-card:hover .quick-arrow{ opacity:1; transform:translateX(2px); }

  .grid-2col{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:16px;
  }
  .stat-card{ padding:20px 22px; }
  .stat-top{ display:flex; align-items:center; justify-content:space-between; margin-bottom:18px;}
  .stat-top span{
    font-size:11px; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--slate);
  }
  .stat-icon{
    width:26px; height:26px; border-radius:7px;
    display:flex; align-items:center; justify-content:center;
  }
  .stat-icon svg{ width:13px; height:13px; }
  .stat-icon.amber{ background:var(--amber-soft); color:var(--amber-deep); }
  .stat-icon.blue{ background:var(--lilac-soft); color:var(--lilac); }
  .stat-icon.sage{ background:var(--sage-soft); color:#4F7A56; }
  .stat-value{
    font-size:36px; font-weight:600; line-height:1;
  }
  .stat-foot{ font-size:11.5px; color:var(--slate); margin-top:8px; }

  .activity-card{ padding:20px 22px; }
  .activity-list{ list-style:none; }
  .activity-item{
    display:flex; align-items:center; justify-content:space-between;
    padding:10px 0; border-bottom:1px solid var(--line);
  }
  .activity-item:last-child{ border-bottom:none; }
  .activity-action{ font-size:13px; font-weight:500; }
  .activity-time{ font-size:11px; color:var(--slate); }

  .warn-banner{
    margin-bottom:20px; padding:12px 16px;
    background:#fef2f2; border:1px solid #fca5a5; border-radius:8px;
    font-size:13px; color:#991b1b;
  }
  .warn-banner a{ color:#991b1b; font-weight:600; }

  .logout-link{
    width:44px; height:44px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    color:rgba(255,255,255,0.35);
    transition:color .15s ease;
  }
  .logout-link:hover{ color:#ef4444; }

  @media (max-width: 860px){
    .app{ grid-template-columns:64px 1fr; }
    .quick-grid, .grid-2col{ grid-template-columns:1fr; }
    main{ padding:28px 20px 50px; }
    h1{ font-size:24px; }
  }
</style>
</head>
<body>

<div class="app">
  <aside class="sidebar">
    <a href="dashboard.php" class="brand-mark">SA</a>
    <nav class="nav-icons">
      <a href="dashboard.php" class="active" title="Dashboard">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>
      </a>
      <a href="requests.php" title="Requests">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
      </a>
      <a href="tracking.php" title="Tracking">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
      </a>
      <a href="messages.php" title="Messages">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      </a>
      <a href="disputes.php" title="Disputes">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>
      </a>
      <a href="settings.php" title="Settings">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.6 1.6 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.6 1.6 0 0 0-1.8-.3 1.6 1.6 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.2a1.6 1.6 0 0 0-1-1.5 1.6 1.6 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.6 1.6 0 0 0 .3-1.8 1.6 1.6 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.2a1.6 1.6 0 0 0 1.5-1 1.6 1.6 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.6 1.6 0 0 0 1.8.3H9a1.6 1.6 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.2a1.6 1.6 0 0 0 1 1.5 1.6 1.6 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.6 1.6 0 0 0-.3 1.8V9a1.6 1.6 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.2a1.6 1.6 0 0 0-1.5 1z"/></svg>
      </a>
    </nav>
    <a href="logs.php" title="Activity Logs">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;color:rgba(255,255,255,0.35);margin-bottom:4px;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
    </a>
    <div class="avatar" title="<?php echo htmlspecialchars($_SESSION['username']); ?>"><?php echo $initials; ?></div>
    <a href="auth/logout.php" class="logout-link" title="Logout">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </a>
  </aside>

  <main>
    <?php if (!empty($_SESSION['password_expired'])): ?>
    <div class="warn-banner">
      Your password has expired. Please <a href="reset-password.php">change your password</a> to continue using the system securely.
    </div>
    <?php endif; ?>

    <div class="eyebrow"><span class="dot"></span> Overview</div>
    <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
    <p class="subtext">Track your requests, monitor live updates, messages, and support tickets — all in one place.</p>

    <div class="card actions-card">
      <div class="section-label">
        <h2>Quick Actions</h2>
        <span class="meta"><?php echo date('M j, Y g:i A'); ?></span>
      </div>
      <div class="actions-row">
        <a href="requests.php?action=new" class="btn primary">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
          New Request
        </a>
        <a href="requests.php" class="btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
          My Requests
        </a>
        <a href="messages.php" class="btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
          Notifications
        </a>
        <a href="dashboard.php" class="btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 4v6h-6"/><path d="M20.5 14a8 8 0 1 1-2.3-8.3L23 10"/></svg>
          Refresh
        </a>
      </div>
    </div>

    <div class="section-label">
      <h2>Quick Access</h2>
    </div>
    <div class="quick-grid">
      <a class="card quick-card" href="requests.php?action=new">
        <div class="quick-icon blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg>
        </div>
        <div class="quick-body">
          <h3>New Request</h3>
          <p>Create a service request quickly.</p>
        </div>
        <div class="quick-arrow">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </div>
      </a>
      <a class="card quick-card" href="requests.php">
        <div class="quick-icon sage">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
        </div>
        <div class="quick-body">
          <h3>My Requests</h3>
          <p>Review all your service requests.</p>
        </div>
        <div class="quick-arrow">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </div>
      </a>
      <a class="card quick-card" href="tracking.php">
        <div class="quick-icon blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
        </div>
        <div class="quick-body">
          <h3>Live Tracking</h3>
          <p>Real-time status of requests.</p>
        </div>
        <div class="quick-arrow">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </div>
      </a>
      <a class="card quick-card" href="messages.php">
        <div class="quick-icon amber">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div class="quick-body">
          <h3>Messages</h3>
          <p>View system updates & messages.</p>
        </div>
      </a>
      <a class="card quick-card" href="disputes.php">
        <div class="quick-icon coral">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>
        </div>
        <div class="quick-body">
          <h3>Help / Disputes</h3>
          <p>Submit and track escalations.</p>
        </div>
      </a>
    </div>

    <div class="grid-2col">
      <div>
        <div class="section-label">
          <h2>Summary</h2>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:20px;">
          <div class="card stat-card">
            <div class="stat-top">
              <span>Active</span>
              <div class="stat-icon amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z"/></svg>
              </div>
            </div>
            <div class="stat-value">0</div>
            <div class="stat-foot">No open requests</div>
          </div>
          <div class="card stat-card">
            <div class="stat-top">
              <span>In Progress</span>
              <div class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4a8 8 0 1 0 5.29 14"/><path d="M11 4v7l4 2"/></svg>
              </div>
            </div>
            <div class="stat-value">0</div>
            <div class="stat-foot">No jobs underway</div>
          </div>
          <div class="card stat-card">
            <div class="stat-top">
              <span>Completed</span>
              <div class="stat-icon sage">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
              </div>
            </div>
            <div class="stat-value">0</div>
            <div class="stat-foot">Last 30 days</div>
          </div>
        </div>
      </div>
      <div>
        <div class="section-label">
          <h2>Recent Activity</h2>
          <a href="logs.php" style="font-size:11px;color:var(--slate);text-decoration:none;">View all</a>
        </div>
        <div class="card activity-card">
          <?php if (count($recentLogs) > 0): ?>
          <ul class="activity-list">
            <?php foreach ($recentLogs as $log): ?>
            <li class="activity-item">
              <span class="activity-action"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $log['action']))); ?></span>
              <span class="activity-time"><?php echo date('M j, g:i A', strtotime($log['created_at'])); ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php else: ?>
          <p style="font-size:13px;color:var(--slate);padding:8px 0;">No activity recorded yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>
</div>

</body>
</html>
