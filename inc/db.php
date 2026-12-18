<?php
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    if (DB_DRIVER === 'sqlite') {
        $fresh = !file_exists(SQLITE_PATH);
        $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, $opts);
        $pdo->exec('PRAGMA foreign_keys = ON');
        if ($fresh) sqlite_init($pdo);
    } else {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
        $pdo->exec("SET time_zone = '+08:00'");
    }
    return $pdo;
}

// Convert the MySQL schema to SQLite for local testing only.
function sqlite_init(PDO $pdo): void {
    $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
    $schema = preg_replace('/ENGINE=InnoDB DEFAULT CHARSET=utf8mb4/', '', $schema);
    $schema = str_replace(['INT AUTO_INCREMENT PRIMARY KEY', ' ON UPDATE CURRENT_TIMESTAMP'], ['INTEGER PRIMARY KEY AUTOINCREMENT', ''], $schema);
    $pdo->exec($schema);
    $pdo->exec(file_get_contents(__DIR__ . '/../database/seed.sql'));
}

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rm($n): string { return 'RM ' . number_format((float)$n, 2); }

function setting(string $name, string $default = ''): string {
    $st = db()->prepare('SELECT value FROM settings WHERE name = ?');
    $st->execute([$name]);
    $v = $st->fetchColumn();
    return $v === false ? $default : $v;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Sesi tamat. Sila muat semula halaman.');
    }
}

const STATUSES = ['Diterima', 'Sedang Disediakan', 'Siap Diambil', 'Selesai', 'Dibatalkan'];
