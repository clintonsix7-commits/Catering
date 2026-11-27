<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_role(['admin','manager','customer']);

try {
    if ($_SESSION['user']['role'] === 'customer') {
        $stmt=$pdo->prepare('SELECT l.*,u.full_name,u.email FROM activity_logs l LEFT JOIN users u ON u.id=l.user_id WHERE l.user_id=? ORDER BY l.created_at DESC LIMIT 100');
        $stmt->execute([$_SESSION['user']['id']]);
    } else {
        $stmt=$pdo->query('SELECT l.*,u.full_name,u.email FROM activity_logs l LEFT JOIN users u ON u.id=l.user_id ORDER BY l.created_at DESC LIMIT 100');
    }
    $logs=$stmt->fetchAll();
} catch (Throwable $e) { $logs=[]; }
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Activity Log | Kusina Ni Kuya Jay</title><link rel="stylesheet" href="../assets/css/professional.css"><script src="../assets/js/app.js" defer></script></head><body><div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-mark">KN</span><h2>Kusina Ni Kuya Jay</h2></div><a href="../dashboard.php">▦ &nbsp; Overview</a><a href="menu.php">▤ &nbsp; Menu &amp; Dishes</a><a href="bookings.php">▣ &nbsp; Bookings</a><a href="users.php">♙ &nbsp; User Accounts</a><a href="activity.php">↟ &nbsp; Activity Log</a><a href="../logout.php">↗ &nbsp; Logout</a></aside><main class="main"><div class="topbar"><h1>System Activity Log</h1></div><section class="panel"><input type="search" class="table-search" data-search-table="#activityTable" placeholder="Search activity..."><div class="table-wrap"><table id="activityTable"><thead><tr><th data-sort>Date</th><th data-sort>User</th><th data-sort>Action</th><th>Details</th><th data-sort>IP Address</th></tr></thead><tbody><?php if(!$logs):?><tr><td colspan="5" class="empty-state">No system activities recorded yet.</td></tr><?php endif; foreach($logs as$l):?><tr><td><?=htmlspecialchars(date('M d, Y h:i A',strtotime($l['created_at'])))?></td><td><?=htmlspecialchars($l['full_name']??'System')?><br><small><?=htmlspecialchars($l['email']??'')?></small></td><td><?=htmlspecialchars($l['action'])?></td><td><?=htmlspecialchars($l['details']??'—')?></td><td><?=htmlspecialchars($l['ip_address']??'—')?></td></tr><?php endforeach?></tbody></table></div></section></main></div></body></html>
