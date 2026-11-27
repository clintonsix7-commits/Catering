<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/auth.php';
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) $error = 'Invalid form session.';
    else {
        $name = trim($_POST['full_name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (strlen($name) < 2) $error = 'Enter your full name.';
        elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
        elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/',$password)) $error = 'Password must be 8+ characters with upper/lowercase and a number.';
        elseif ($password !== $confirm) $error = 'Passwords do not match.';
        else {
            $exists = $pdo->prepare('SELECT id FROM users WHERE email=?'); $exists->execute([$email]);
            if ($exists->fetch()) $error = 'This email is already registered.';
            else {
                $hash = password_hash($password,PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users(full_name,email,password_hash,role) VALUES(?,?,?,"customer")');
                $stmt->execute([$name,$email,$hash]);
                $success = 'Registration complete. You can now sign in.';
            }
        }
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registration | Kusina Ni Kuya Jay</title><link rel="stylesheet" href="assets/css/professional.css"></head><body class="auth-page"><main class="card"><div class="brand"><span class="brand-mark">KN</span><h1>Kusina Ni Kuya Jay</h1><p>Create your customer account</p></div><?php if($error): ?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif; ?><?php if($success): ?><div class="alert success"><?=htmlspecialchars($success)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><div class="form-group"><label>Full Name *</label><input name="full_name" maxlength="100" placeholder="Juan Dela Cruz" required value="<?=htmlspecialchars($_POST['full_name']??'')?>"></div><div class="auth-grid"><div class="form-group"><label>Contact Number *</label><input name="contact_number" placeholder="0917-555-0192"></div><div class="form-group"><label>Type</label><select name="account_type"><option>Individual</option><option>Corporate</option></select></div></div><div class="form-group"><label>Email Address *</label><input type="email" name="email" maxlength="190" placeholder="juan.delacruz@email.com" required value="<?=htmlspecialchars($_POST['email']??'')?>"></div><div class="auth-grid"><div class="form-group password-wrap"><label>Password *</label><input type="password" name="password" minlength="8" placeholder="Min. 8 characters" required></div><div class="form-group"><label>Confirm *</label><input type="password" name="confirm_password" minlength="8" placeholder="Repeat password" required></div></div><button class="btn full">Create Account</button></form><div class="links"><a href="login.php">Already registered? Sign in</a></div></main><script src="assets/js/app.js" defer></script></body></html>
