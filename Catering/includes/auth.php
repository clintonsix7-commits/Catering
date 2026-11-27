<?php
session_start();

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /Catering/login.php');
        exit;
    }
}

function require_role(array $roles): void {
    require_login();
    $role = $_SESSION['user']['role'];
    // Staff was merged into Manager. Preserve legacy sessions safely.
    if ($role === 'staff') $role = 'manager';
    if (!in_array($role, $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(string $token): bool {
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function require_valid_post(array $allowedActions = []): string {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid or expired form session.');
    }
    $action = $_POST['action'] ?? '';
    if ($allowedActions && !in_array($action, $allowedActions, true)) {
        http_response_code(400);
        exit('Invalid action.');
    }
    return $action;
}
