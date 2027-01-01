<?php
$env = is_file(__DIR__.'/.env') ? parse_ini_file(__DIR__.'/.env', false, INI_SCANNER_RAW) : [];
function env($k, $d = '') { global $env; return getenv($k) ?: ($env[$k] ?? $d); }

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']), 'use_strict_mode' => true]);

$opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false];
if (env('DB_SSL_CA')) $opt[PDO::MYSQL_ATTR_SSL_CA] = env('DB_SSL_CA'); // encrypted link to RDS
$db = new PDO('mysql:host='.env('DB_HOST','127.0.0.1').';dbname='.env('DB_NAME','exam_db').';charset=utf8mb4',
    env('DB_USER','exam_user'), env('DB_PASS'), $opt);

function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function go($url) { header("Location: $url"); exit; }

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function csrf() { return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">'; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
    http_response_code(403); exit('Session expired. Reload the page and try again.');
}

function user($role = null) {
    $u = isset($_SESSION['uid']) ? q('SELECT id,name,role FROM users WHERE id=?', [$_SESSION['uid']])->fetch() : null;
    if (!$u) go('index.php');
    if ($role && $u['role'] !== $role) { http_response_code(403); exit('Not allowed'); }
    return $u;
}
function page($title) {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="style.css"></head><body><header><a href="dashboard.php">ExamSheet</a>'
        .(isset($_SESSION['uid']) ? '<form method="post" action="logout.php">'.csrf().'<button class="link">Log out</button></form>' : '')
        .'</header><main><h1>'.e($title).'</h1>';
}
function foot() { echo '</main><script src="app.js"></script></body></html>'; }
