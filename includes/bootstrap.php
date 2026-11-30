<?php
declare(strict_types=1);
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');
if (!headers_sent()) header('Content-Type: text/html; charset=UTF-8');
$config = require __DIR__ . '/../config.php';
require_once __DIR__ . '/content.php';
session_start();

function db(): PDO {
    static $pdo = null;
    global $config;
    if ($pdo instanceof PDO) return $pdo;
    $socket = trim((string)($config['db_socket'] ?? ''));
    if ($socket !== '') {
        $dsn = "mysql:unix_socket={$socket};dbname={$config['db_name']};charset={$config['db_charset']}";
    } else {
        $port = !empty($config['db_port']) ? ';port=' . (int)$config['db_port'] : '';
        $dsn = "mysql:host={$config['db_host']}{$port};dbname={$config['db_name']};charset={$config['db_charset']}";
    }
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
    ]);
    return $pdo;
}

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

function enabled_langs(): array {
    global $config;
    $supported = $config['supported_langs'] ?? ['es'];
    $enabled = $config['enabled_langs'] ?? ['es'];
    $enabled = array_values(array_intersect($supported, $enabled));
    if (!in_array('es', $enabled, true)) array_unshift($enabled, 'es');
    return $enabled;
}

function current_lang(): string {
    global $config;
    $enabled = enabled_langs();
    $lang = $_GET['lang'] ?? $_SESSION['lang'] ?? ($config['default_lang'] ?? 'es');
    if (!in_array($lang, $enabled, true)) $lang = in_array($config['default_lang'] ?? 'es', $enabled, true) ? $config['default_lang'] : 'es';
    $_SESSION['lang'] = $lang;
    return $lang;
}

function load_lang(string $lang): array {
    $base = dirname(__DIR__) . '/lang/';
    $file = $base . $lang . '.json';
    if (!is_file($file)) $file = $base . 'es.json';
    $json = json_decode((string)file_get_contents($file), true);
    return is_array($json) ? $json : [];
}

function t(string $key, ?array $langData = null): string {
    static $cache = [];
    global $config;
    $lang = current_lang();
    if (!isset($cache[$lang])) $cache[$lang] = load_lang($lang);
    $data = $langData ?? $cache[$lang];
    $value = $data[$key] ?? $cache[$lang][$key] ?? $key;
    return is_string($value) ? $value : $key;
}

function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void {
    if (!is_admin()) { header('Location: /admin/login.php'); exit; }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check(?string $token): bool {
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function json_response($data, int $status=200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function module_enabled(string $key): bool {
    global $config;
    $mods = $config['modules'] ?? [];
    return !array_key_exists($key, $mods) ? true : (bool)$mods[$key];
}

function prices_hidden(): bool {
    global $config;
    return !empty($config['hide_prices']);
}

function hidden_price_text(): string {
    global $config;
    $text = trim((string)($config['price_hidden_text'] ?? ''));
    return $text !== '' ? $text : 'Consultar precio';
}

function price_html(float $amount): string {
    global $config;
    if (prices_hidden()) {
        return '<div class="price">' . e(hidden_price_text()) . '</div>';
    }
    $symbol = trim((string)($config['currency_symbol'] ?? ''));
    if ($symbol === '') $symbol = '€';
    return '<div class="price">' . number_format($amount, 2) . ' ' . e($symbol) . '</div>';
}
