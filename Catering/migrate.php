<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/auth.php';
require_role(['admin']);

try {
    $pdo->exec("UPDATE users SET role='manager' WHERE role='staff'");
    $pdo->exec("ALTER TABLE users MODIFY role ENUM('admin','manager','customer') NOT NULL DEFAULT 'customer'");

    $columns = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('phone',$columns,true)) $pdo->exec('ALTER TABLE users ADD COLUMN phone VARCHAR(30) NULL AFTER email');
    if (!in_array('account_type',$columns,true)) $pdo->exec("ALTER TABLE users ADD COLUMN account_type VARCHAR(30) NOT NULL DEFAULT 'Individual' AFTER phone");

    $pdo->exec("CREATE TABLE IF NOT EXISTS activity_logs (id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,action VARCHAR(100) NOT NULL,details TEXT NULL,ip_address VARCHAR(45) NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL)");
    echo '<style>body{font-family:Arial;padding:40px;background:#f7f5ef;color:#333}a{color:#9a7426}</style><h1>Migration complete</h1><p>Staff accounts are now managers. Activity logging is ready.</p><a href="dashboard.php">Return to dashboard</a><p><b>Delete migrate.php after migration.</b></p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Migration failed: '.htmlspecialchars($e->getMessage());
}
