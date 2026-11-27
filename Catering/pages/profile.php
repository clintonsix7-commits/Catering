<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/helpers.php';
require_login();
ensure_profile_columns($pdo);
$message='';

$stmt=$pdo->prepare('SELECT id,full_name,email,password_hash,COALESCE(phone,"") phone,COALESCE(account_type,"Individual") account_type,role,is_active,created_at FROM users WHERE id=?');
$stmt->execute([$_SESSION['user']['id']]);$profile=$stmt->fetch();

if($_SERVER['REQUEST_METHOD']==='POST'){
    require_valid_post(['profile','password']);
    if(($_POST['action']??'')==='profile'){
        $name=clean_text($_POST['full_name']??'',100);$phone=clean_text($_POST['phone']??'',30);
        $type=clean_text($_POST['account_type']??'Individual',30);
        if(strlen($name)<2)$message='Please enter your full name.';
        else{$pdo->prepare('UPDATE users SET full_name=?,phone=?,account_type=? WHERE id=?')->execute([$name,$phone,$type,$_SESSION['user']['id']]);$_SESSION['user']['name']=$name;log_activity($pdo,'Updated profile','Customer profile updated');$message='Profile updated successfully.';}
    } else {
        $current=$_POST['current_password']??'';$password=$_POST['password']??'';$confirm=$_POST['confirm_password']??'';
        if(!password_verify($current,$profile['password_hash']??'')){$message='Current password is incorrect.';} elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/',$password)){$message='Use 8+ characters with uppercase, lowercase and a number.';} elseif($password!==$confirm){$message='New passwords do not match.';} else {$hash=password_hash($password,PASSWORD_DEFAULT);$pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([$hash,$_SESSION['user']['id']]);log_activity($pdo,'Changed password','Account password changed');$message='Password changed successfully.';}
    }
    $stmt=$pdo->prepare('SELECT id,full_name,email,password_hash,COALESCE(phone,"") phone,COALESCE(account_type,"Individual") account_type,role,is_active,created_at FROM users WHERE id=?');$stmt->execute([$_SESSION['user']['id']]);$profile=$stmt->fetch();
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Profile | Kusina Ni Kuya Jay</title><link rel="stylesheet" href="../assets/css/professional.css"><script src="../assets/js/app.js" defer></script></head><body><div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-mark">KN</span><h2>Kusina Ni Kuya Jay</h2></div><a href="../dashboard.php">▦ &nbsp; Overview</a><a href="book.php">＋ &nbsp; New Booking</a><a href="my_bookings.php">▣ &nbsp; My Bookings</a><a href="profile.php">♙ &nbsp; Profile &amp; Password</a><a href="../logout.php">↗ &nbsp; Logout</a></aside><main class="main"><div class="topbar"><h1>Profile &amp; Password</h1></div><?php if($message):?><div class="alert success"><?=htmlspecialchars($message)?></div><?php endif?><div class="profile-grid"><section class="panel"><h2>Personal Information</h2><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="profile"><div class="form-group"><label>Full Name *</label><input name="full_name" value="<?=htmlspecialchars($profile['full_name'])?>" required></div><div class="form-group"><label>Email Address</label><input value="<?=htmlspecialchars($profile['email'])?>" readonly></div><div class="form-group"><label>Phone Number</label><input name="phone" data-phone value="<?=htmlspecialchars($profile['phone'])?>" placeholder="0917-555-0192"></div><div class="form-group"><label>Account Type</label><select name="account_type"><option <?=($profile['account_type']==='Individual'?'selected':'')?>>Individual</option><option <?=($profile['account_type']==='Corporate'?'selected':'')?>>Corporate</option></select></div><button class="btn" type="submit">Save Profile</button></form></section><section class="panel"><h2>Change Password</h2><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="password"><div class="form-group password-wrap"><label>Current Password *</label><input type="password" name="current_password" required><button type="button" class="password-toggle">◉</button></div><div class="form-group password-wrap"><label>New Password *</label><input type="password" name="password" minlength="8" required><button type="button" class="password-toggle">◉</button></div><div class="form-group"><label>Confirm Password *</label><input type="password" name="confirm_password" minlength="8" required></div><button class="btn" type="submit">Update Password</button></form></section></div></main></div></body></html>
