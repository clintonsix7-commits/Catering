<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        $error = 'Invalid form session. Please try again.';
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare('SELECT id,full_name,email,password_hash,role,is_active FROM users WHERE email=?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && (int)$user['is_active'] === 1 && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['full_name'],'email'=>$user['email'],'role'=>$user['role']];
            header('Location: dashboard.php'); exit;
        }
        $error = 'Invalid email or password.';
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | Kusina Ni Kuya Jay</title><link rel="stylesheet" href="assets/css/professional.css"></head><body class="auth-page"><main class="card"><div class="brand"><span class="brand-mark">KN</span><h1>Kusina Ni Kuya Jay</h1><p>Sign in to your account</p></div><?php if($error): ?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><div class="form-group"><label>Email Address *</label><input type="email" name="email" maxlength="190" placeholder="elena.kuya@gmail.com" required value="<?=htmlspecialchars($_POST['email']??'')?>"></div><div class="form-group password-wrap"><label>Password *</label><input id="loginPassword" type="password" name="password" placeholder="Enter your password" required><button class="password-toggle" type="button" aria-label="Show password" onclick="const p=document.getElementById('loginPassword');p.type=p.type==='password'?'text':'password'">◉</button></div><button class="btn full">Sign In</button></form><p class="auth-demo">Demo: <strong>elena.kuya@gmail.com</strong> / <strong>123456</strong></p><div class="links"><a href="register.php">Create a customer account</a></div></main><script src="assets/js/app.js" defer></script></body></html>
