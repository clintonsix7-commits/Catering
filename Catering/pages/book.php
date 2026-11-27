<?php
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/auth.php'; require_role(['customer']);
$error=$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf($_POST['csrf']??''))$error='Invalid form session.';else{
  $name=trim($_POST['event_name']??'');$date=$_POST['event_date']??'';$guests=(int)($_POST['guests']??0);$location=trim($_POST['location']??'');$notes=trim($_POST['notes']??'');
  if($name===''||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||$guests<1)$error='Provide a valid event, date, and guest count.';
  elseif(strtotime($date)<strtotime(date('Y-m-d'))) $error='Event date cannot be in the past.';
  else{$s=$pdo->prepare('INSERT INTO bookings(customer_id,event_name,event_date,guests,location,notes) VALUES(?,?,?,?,?,?)');$s->execute([$_SESSION['user']['id'],$name,$date,$guests,$location,$notes]);$success='Booking submitted successfully.';}
 }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>New Booking | Kusina Ni Kuya Jay</title><link rel="stylesheet" href="../assets/css/professional.css"></head><body><div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-mark">KN</span><h2>Kusina Ni Kuya Jay</h2></div><a href="../dashboard.php">▦ &nbsp; Overview</a><a href="book.php">＋ &nbsp; New Booking</a><a href="my_bookings.php">▣ &nbsp; My Bookings</a><a href="../logout.php">↗ &nbsp; Logout</a></aside><main class="main"><div class="topbar"><h1>New Catering Booking</h1></div><?php if($error):?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif?><?php if($success):?><div class="alert success"><?=htmlspecialchars($success)?></div><?php endif?><section class="panel"><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><div class="form-group"><label>Event Name</label><input name="event_name" required></div><div class="form-group"><label>Event Date</label><input type="date" name="event_date" min="<?=date('Y-m-d')?>" required></div><div class="form-group"><label>Guest Count</label><input type="number" name="guests" min="1" required></div><div class="form-group"><label>Venue / Location</label><input name="location"></div><div class="form-group"><label>Notes</label><textarea name="notes"></textarea></div><button class="btn">Submit Booking</button></form></section></main></div></body></html>
