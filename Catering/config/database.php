<?php
// Copy this file as-is locally. For InfinityFree, replace values below.
$db = [
    'host' => '127.0.0.1',
    'name' => 'catering_db',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4'
];

// InfinityFree example (after creating your MySQL database):
// 'host' => 'sqlXXX.infinityfree.com',
// 'name' => 'if0_XXXX_catering',
// 'user' => 'if0_XXXX',
// 'pass' => 'your_database_password'

try {
    $pdo = new PDO(
        "mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}",
        $db['user'],
        $db['pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check config/database.php.');
}
