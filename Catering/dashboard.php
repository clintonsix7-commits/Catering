<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/auth.php';
require_login();
$user=$_SESSION['user'];
$role=$user['role']==='staff'?'manager':$user['role'];

$counts=['users'=>0,'admins'=>0,'managers'=>0,'customers'=>0,'active'=>0,'menu'=>0,'bookings'=>0,'pending'=>0,'approved'=>0,'completed'=>0,'cancelled'=>0];
if($role==='admin'){
    $counts['users']=$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $counts['admins']=$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
    $counts['managers']=$pdo->query("SELECT COUNT(*) FROM users WHERE role='manager'")->fetchColumn();
    $counts['customers']=$pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
    $counts['active']=$pdo->query('SELECT COUNT(*) FROM users WHERE is_active=1')->fetchColumn();
    $recent=$pdo->query('SELECT b.id,b.event_name,b.event_date,b.guests,b.status,u.full_name FROM bookings b JOIN users u ON u.id=b.customer_id ORDER BY b.id DESC LIMIT 6')->fetchAll();
} elseif($role==='manager') {
    $recent=$pdo->query('SELECT b.id,b.event_name,b.event_date,b.guests,b.status,u.full_name FROM bookings b JOIN users u ON u.id=b.customer_id ORDER BY b.id DESC LIMIT 8')->fetchAll();
} else {
    $stmt=$pdo->prepare('SELECT b.id,b.event_name,b.event_date,b.guests,b.status,u.full_name FROM bookings b JOIN users u ON u.id=b.customer_id WHERE b.customer_id=? ORDER BY b.id DESC LIMIT 6');
    $stmt->execute([$user['id']]); $recent=$stmt->fetchAll();
}
$counts['menu']=$pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();
$counts['bookings']=$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
foreach(['pending','approved','completed','cancelled'] as$status){$stmt=$pdo->prepare('SELECT COUNT(*) FROM bookings WHERE status=?');$stmt->execute([$status]);$counts[$status]=(int)$stmt->fetchColumn();}
if($role==='customer'){
    $stmt=$pdo->prepare('SELECT COUNT(*) FROM bookings WHERE customer_id=?');$stmt->execute([$user['id']]);$counts['bookings']=$stmt->fetchColumn();
    foreach(['pending','approved','completed','cancelled'] as$status){$stmt=$pdo->prepare('SELECT COUNT(*) FROM bookings WHERE customer_id=? AND status=?');$stmt->execute([$user['id'],$status]);$counts[$status]=(int)$stmt->fetchColumn();}
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard | Kusina Ni Kuya Jay</title><link rel="stylesheet" href="assets/css/professional.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-mark">KN</span><h2>Kusina Ni Kuya Jay</h2></div><a href="dashboard.php">▦ &nbsp; Overview</a><?php if(in_array($role,['admin'],true)): ?><a href="pages/menu.php">▤ &nbsp; Menu &amp; Dishes</a><a href="pages/bookings.php">▣ &nbsp; All Bookings</a><a href="pages/users.php">♙ &nbsp; User Accounts</a><a href="pages/activity.php">↟ &nbsp; Activity Log</a><?php endif; ?><?php if(in_array($role,['manager'],true)): ?><a href="pages/menu.php">▤ &nbsp; Menu &amp; Dishes</a><a href="pages/bookings.php">▣ &nbsp; All Bookings</a><a href="pages/activity.php">↟ &nbsp; Activity Log</a><?php endif; ?><?php if($role==='customer'): ?><a href="pages/menu.php">▤ &nbsp; Available Menu</a><a href="pages/book.php">＋ &nbsp; New Booking</a><a href="pages/my_bookings.php">▣ &nbsp; My Bookings</a><a href="pages/profile.php">♙ &nbsp; Profile &amp; Password</a><a href="pages/activity.php">↟ &nbsp; My Activity</a><?php endif; ?><a href="logout.php">↗ &nbsp; Logout</a></aside><main class="main"><div class="topbar"><div><h1><?=htmlspecialchars($user['name'])?> — Dashboard</h1></div></div><section class="grid"><?php if($role==='admin'): ?><div class="stat"><strong><?=$counts['users']?></strong>Total Users</div><div class="stat"><strong><?=$counts['managers']?></strong>Managers</div><div class="stat"><strong><?=$counts['active']?></strong>Active Accounts</div><div class="stat"><strong><?=$counts['bookings']?></strong>Total Bookings</div><?php elseif($role==='manager'): ?><div class="stat"><strong><?=$counts['pending']?></strong>Pending Bookings</div><div class="stat"><strong><?=$counts['approved']?></strong>Approved Bookings</div><div class="stat"><strong><?=$counts['menu']?></strong>Menu Items</div><div class="stat"><strong><?=$counts['completed']?></strong>Completed Events</div><?php else: ?><div class="stat"><strong><?=$counts['bookings']?></strong>My Bookings</div><div class="stat"><strong><?=$counts['pending']?></strong>Pending</div><div class="stat"><strong><?=$counts['approved']?></strong>Approved</div><div class="stat"><strong><?=$counts['completed']?></strong>Completed</div><?php endif; ?></section><section class="panel"><h2>Recent Booking Requests</h2><table><thead><tr><th>Ref ID</th><th>Customer</th><th>Event &amp; Package</th><th>Schedule</th><th>Status</th><th>Quotation</th></tr></thead><tbody><?php foreach($recent as $b): ?><tr><td><?=htmlspecialchars('#KNJ-'.$b['id'])?></td><td><?=htmlspecialchars($b['full_name'])?></td><td><?=htmlspecialchars($b['event_name'])?></td><td><?=htmlspecialchars(date('Y-m-d · h:i A',strtotime($b['event_date'].' 12:00'))) ?></td><td><?=htmlspecialchars(ucfirst($b['status']))?></td><td>—</td></tr><?php endforeach; ?></tbody></table></section></main></div><script src="assets/js/app.js" defer></script></body></html>
