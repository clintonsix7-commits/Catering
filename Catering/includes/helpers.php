<?php
require_once __DIR__.'/auth.php';

function log_activity(PDO $pdo, string $action, ?string $details = null): void {
    if (!isset($_SESSION['user']['id'])) return;
    try {
        if (!table_exists($pdo,'activity_logs')) return;
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt = $pdo->prepare('INSERT INTO activity_logs(user_id,action,details,ip_address) VALUES(?,?,?,?)');
        $stmt->execute([$_SESSION['user']['id'],$action,$details,$ip]);
    } catch (Throwable $e) {
        // Activity logging must never block the primary operation.
    }
}

function table_exists(PDO $pdo, string $table): bool {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=?');
    $stmt->execute([$table]);
    return (int)$stmt->fetchColumn() > 0;
}

function column_exists(PDO $pdo, string $table, string $column): bool {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name=? AND column_name=?');
    $stmt->execute([$table,$column]);
    return (int)$stmt->fetchColumn() > 0;
}

function clean_text(string $value, int $max = 255): string {
    return mb_substr(trim($value), 0, $max);
}

function status_badge(string $status): string {
    $safe = htmlspecialchars(strtolower($status));
    return '<span class="status-badge '.$safe.'">'.htmlspecialchars(ucfirst($status)).'</span>';
}

function ensure_profile_columns(PDO $pdo): array {
    $result=['phone'=>false,'account_type'=>false];
    try {
        $columns=$pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('phone',$columns,true)) {
            $pdo->exec('ALTER TABLE users ADD COLUMN phone VARCHAR(30) NULL AFTER email');
        }
        $result['phone']=true;
        $columns=$pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('account_type',$columns,true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN account_type VARCHAR(30) NOT NULL DEFAULT 'Individual' AFTER phone");
        }
        $result['account_type']=true;
    } catch (Throwable $e) {
        // Pages continue using database-safe fallback queries below.
    }
    return $result;
}
