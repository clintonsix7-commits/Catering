<?php
require __DIR__.'/config/database.php';

if (!empty($_GET['seed'])) {
    $hash = password_hash('Temp123!', PASSWORD_DEFAULT);
    $demoHash = password_hash('123456', PASSWORD_DEFAULT);
    $users = [
        ['System Administrator','admin@catering.local','admin',$hash],
        ['Catering Manager','manager@catering.local','manager',$hash],
        ['Catering Manager','manager2@catering.local','manager',$hash],
        ['Demo Customer','customer@catering.local','customer',$hash],
        ['Elena Mendoza','elena.kuya@gmail.com','customer',$demoHash]
    ];
    $insert = $pdo->prepare('INSERT INTO users (full_name,email,password_hash,role) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), password_hash=VALUES(password_hash), role=VALUES(role), is_active=1');
    foreach ($users as $u) {
        $insert->execute([$u[0],$u[1],$u[3],$u[2]]);
    }
    echo 'Accounts seeded. Demo customer: elena.kuya@gmail.com / 123456. Manager accounts: Temp123!';
    exit;
}

echo 'For local setup, import database.sql in phpMyAdmin. Then open <a href="setup.php?seed=1">this seed link</a>. Delete setup.php after setup.';
