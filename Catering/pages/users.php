<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/helpers.php';
require_role(['admin']);
ensure_profile_columns($pdo);
$message='';
$allowedRoles=['admin','manager','customer'];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action=require_valid_post(['create','update','toggle','delete','reset']);
    $id=(int)($_POST['id']??0);

    if ($action==='create') {
        $name=clean_text($_POST['full_name']??'',100);
        $email=strtolower(clean_text($_POST['email']??'',190));
        $phone=clean_text($_POST['phone']??'',30);
        $role=$_POST['role']??'customer';
        $password=$_POST['password']??'';
        if ($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8||!in_array($role,$allowedRoles,true)) $message='Please provide valid account information.';
        else {
            $exists=$pdo->prepare('SELECT id FROM users WHERE email=?'); $exists->execute([$email]);
            if ($exists->fetch()) $message='An account with this email already exists.';
            else {
                $hash=password_hash($password,PASSWORD_DEFAULT);
                $stmt=$pdo->prepare('INSERT INTO users(full_name,email,phone,account_type,password_hash,role,is_active) VALUES(?,?,?,?,?,?,1)');
                $stmt->execute([$name,$email,$phone,clean_text($_POST['account_type']??'Individual',30),$hash,$role]);
                log_activity($pdo,'Created account',"Created $email with role $role");
                $message='Account created successfully.';
            }
        }
    } elseif ($action==='update') {
        $name=clean_text($_POST['full_name']??'',100);
        $email=strtolower(clean_text($_POST['email']??'',190));
        $role=$_POST['role']??'customer';
        if ($id<1||$name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||!in_array($role,$allowedRoles,true)) $message='Please provide valid account information.';
        else {
            if ($id===$_SESSION['user']['id']) $role='admin';
            $stmt=$pdo->prepare('UPDATE users SET full_name=?,email=?,phone=?,account_type=?,role=? WHERE id=?');
            $stmt->execute([$name,$email,clean_text($_POST['phone']??'',30),clean_text($_POST['account_type']??'Individual',30),$role,$id]);
            log_activity($pdo,'Updated account',"Updated account ID $id");
            $message='Account updated successfully.';
        }
    } elseif ($action==='toggle') {
        if ($id>0 && $id!==$_SESSION['user']['id']) {
            $pdo->prepare('UPDATE users SET is_active=NOT is_active WHERE id=?')->execute([$id]);
            log_activity($pdo,'Changed account status',"Updated account ID $id");
            $message='Account status updated.';
        } else $message='You cannot deactivate your own account.';
    } elseif ($action==='delete') {
        if ($id>0 && $id!==$_SESSION['user']['id']) {
            $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
            log_activity($pdo,'Deleted account',"Deleted account ID $id");
            $message='Account deleted permanently.';
        } else $message='You cannot delete your own account.';
    } elseif ($action==='reset') {
        if ($id>0) {
            $bytes=random_bytes(5); $temporary='KNJ'.strtoupper(bin2hex($bytes));
            $hash=password_hash($temporary,PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([$hash,$id]);
            log_activity($pdo,'Reset password',"Reset account ID $id");
            $message='Temporary password: '.$temporary;
        }
    }
}

$search=clean_text($_GET['q']??'',100);
$roleFilter=$_GET['role']??'';
$statusFilter=$_GET['status']??'';
$sql='SELECT id,full_name,email,COALESCE(phone,"") phone,COALESCE(account_type,"Individual") account_type,role,is_active,created_at FROM users WHERE 1=1'; $params=[];
if ($search!==''||$roleFilter!==''||$statusFilter!=='') {
    if($search!==''){$sql.=' AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)';$params[]='%'.$search.'%';$params[]='%'.$search.'%';$params[]='%'.$search.'%';}
    if(in_array($roleFilter,$allowedRoles,true)){$sql.=' AND role=?';$params[]=$roleFilter;}
    if(in_array($statusFilter,['active','inactive'],true)){$sql.=' AND is_active=?';$params[]=($statusFilter==='active'?1:0);}
}
$sql.=' ORDER BY created_at DESC,id DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$users=$stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>User Accounts | Kusina Ni Kuya Jay</title><link rel="stylesheet" href="../assets/css/professional.css"><script src="../assets/js/app.js" defer></script></head><body><div class="layout"><aside class="sidebar"><div class="brand"><span class="brand-mark">KN</span><h2>Kusina Ni Kuya Jay</h2></div><a href="../dashboard.php">Overview</a><a href="menu.php">Menu &amp; Dishes</a><a href="bookings.php">Bookings</a><a href="users.php" class="active">User Accounts</a><a href="activity.php">Activity Log</a><a href="../logout.php">Logout</a></aside><main class="main"><div class="topbar"><h1>User Account Management</h1><button type="button" class="btn" onclick="document.getElementById('createAccount').showModal()">＋ Add Account</button></div><?php if($message):?><div class="alert success"><?=htmlspecialchars($message)?></div><?php endif?><section class="panel"><div class="table-toolbar"><form method="get" class="filter-form"><input type="search" name="q" placeholder="Search name, email or phone..." value="<?=htmlspecialchars($search)?>"><select name="role"><option value="">All roles</option><?php foreach($allowedRoles as$r):?><option value="<?=$r?>" <?=($roleFilter==$r?'selected':'')?>><?=ucfirst($r)?></option><?php endforeach?></select><select name="status"><option value="">All statuses</option><option value="active" <?=($statusFilter==='active'?'selected':'')?>>Active</option><option value="inactive" <?=($statusFilter==='inactive'?'selected':'')?>>Inactive</option></select><button class="btn secondary" type="submit">Filter</button><a class="btn secondary" href="users.php">Clear</a></form></div><div class="table-wrap"><table id="usersTable"><thead><tr><th data-sort>Name</th><th data-sort>Email</th><th data-sort>Role</th><th data-sort>Status</th><th>Actions</th></tr></thead><tbody><?php if(!$users):?><tr><td colspan="5" class="empty-state">No accounts match your filters.</td></tr><?php endif; foreach($users as$u):?><tr><td><strong><?=htmlspecialchars($u['full_name'])?></strong><?php if($u['phone']):?><br><small><?=htmlspecialchars($u['phone'])?></small><?php endif?></td><td><?=htmlspecialchars($u['email'])?></td><td><span class="role-badge <?=htmlspecialchars($u['role'])?>"><?=ucfirst($u['role'])?></span></td><td><form method="post" class="toggle-form"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=$u['id']?>"><label class="toggle-switch" title="<?=($u['is_active']?'Active':'Inactive')?>"><input type="checkbox" name="active" <?=($u['is_active']?'checked':'')?> <?=$u['id']===$_SESSION['user']['id']?'disabled':''?>><span></span></label></form></td><td><button type="button" class="btn small secondary" onclick='openEdit(<?=htmlspecialchars(json_encode($u),ENT_QUOTES,'UTF-8')?>)'>Edit</button><form method="post" class="inline-form"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?=$u['id']?>"><button class="btn small secondary" type="submit">Reset</button></form><form method="post" class="inline-form"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$u['id']?>"><button class="btn small danger" type="submit" data-confirm="Permanently delete this account?" <?=$u['id']===$_SESSION['user']['id']?'disabled':''?>>Delete</button></form></td></tr><?php endforeach?></tbody></table></div></section></main></div>
<dialog id="createAccount" class="modal"><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="create"><div class="modal-head"><h2>Create Account</h2><button type="button" class="modal-close" onclick="this.closest('dialog').close()">×</button></div><div class="modal-body"><div class="form-grid"><div class="form-group"><label>Full Name *</label><input name="full_name" required maxlength="100"></div><div class="form-group"><label>Email *</label><input type="email" name="email" required maxlength="190"></div><div class="form-group"><label>Phone</label><input name="phone" data-phone placeholder="0917-5550192"></div><div class="form-group"><label>Role *</label><select name="role" required><?php foreach($allowedRoles as$r):?><option value="<?=$r?>"><?=ucfirst($r)?></option><?php endforeach?></select></div><div class="form-group"><label>Account Type</label><select name="account_type"><option>Individual</option><option>Corporate</option></select></div><div class="form-group password-wrap"><label>Temporary Password *</label><input type="password" name="password" minlength="8" required><button type="button" class="password-toggle">◉</button></div></div></div><div class="modal-actions"><button type="button" class="btn secondary" onclick="this.closest('dialog').close()">Cancel</button><button type="submit" class="btn">Create Account</button></div></form></dialog>
<dialog id="editAccount" class="modal"><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" id="editId"><div class="modal-head"><h2>Edit Account</h2><button type="button" class="modal-close" onclick="this.closest('dialog').close()">×</button></div><div class="modal-body"><div class="form-grid"><div class="form-group"><label>Full Name *</label><input name="full_name" id="editName" required maxlength="100"></div><div class="form-group"><label>Email *</label><input type="email" name="email" id="editEmail" required maxlength="190"></div><div class="form-group"><label>Phone</label><input name="phone" id="editPhone" data-phone></div><div class="form-group"><label>Role *</label><select name="role" id="editRole" required><?php foreach($allowedRoles as$r):?><option value="<?=$r?>"><?=ucfirst($r)?></option><?php endforeach?></select></div><div class="form-group"><label>Account Type</label><select name="account_type" id="editType"><option>Individual</option><option>Corporate</option></select></div></div></div><div class="modal-actions"><button type="button" class="btn secondary" onclick="this.closest('dialog').close()">Cancel</button><button type="submit" class="btn">Save Changes</button></div></form></dialog>
<script>function openEdit(u){document.getElementById('editId').value=u.id;document.getElementById('editName').value=u.full_name;document.getElementById('editEmail').value=u.email;document.getElementById('editPhone').value=u.phone||'';document.getElementById('editRole').value=u.role;document.getElementById('editType').value=u.account_type||'Individual';document.getElementById('editAccount').showModal()}</script></body></html>

