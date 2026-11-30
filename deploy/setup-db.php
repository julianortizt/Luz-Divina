<?php
declare(strict_types=1);
/*
 * Inicializa la base de datos en el arranque del contenedor.
 * Importa database.sql de forma idempotente y crea/actualiza el admin inicial.
 */

$config = require dirname(__DIR__) . '/config.php';

$host = (string)($config['db_host'] ?? 'localhost');
$port = (int)($config['db_port'] ?? 3306);
$name = preg_replace('/[^a-zA-Z0-9_]/', '', (string)($config['db_name'] ?? ''));
if ($name === '') {
    fwrite(STDERR, "DB_NAME inválido\n");
    exit(1);
}

$socket = trim((string)($config['db_socket'] ?? ''));
$dsn = $socket !== ''
    ? "mysql:unix_socket={$socket};charset=utf8mb4"
    : "mysql:host={$host};port={$port};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, (string)$config['db_user'], (string)$config['db_pass'], $options);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$name}`");

    $sql = (string)file_get_contents(dirname(__DIR__) . '/database.sql');
    $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);
    $sql = preg_replace('/CREATE DATABASE.*?;\s*/is', '', $sql);
    $sql = preg_replace('/USE\s+.*?;\s*/is', '', $sql);
    $statements = array_filter(array_map('trim', preg_split('/;\s*\n/', $sql)));
    foreach ($statements as $statement) {
        if ($statement !== '') $pdo->exec($statement);
    }

    $adminEmail = (string)(getenv('ADMIN_EMAIL') ?: ($config['admin_email'] ?? ''));
    $adminPassword = (string)(getenv('ADMIN_PASSWORD') ?: ($config['admin_password'] ?? ''));
    $isPlaceholderEmail = str_contains($adminEmail, 'tu-dominio') || str_contains($adminEmail, 'example.com');
    if (!$isPlaceholderEmail && filter_var($adminEmail, FILTER_VALIDATE_EMAIL) && $adminPassword !== '' && $adminPassword !== 'CAMBIAR_PASSWORD_AQUI') {
        $hash = password_hash($adminPassword, PASSWORD_DEFAULT);
        $st = $pdo->prepare('SELECT id FROM admins WHERE email=? LIMIT 1');
        $st->execute([$adminEmail]);
        if ($st->fetch()) {
            $up = $pdo->prepare("UPDATE admins SET password_hash=?, name='Administrador' WHERE email=?");
            $up->execute([$hash, $adminEmail]);
        } else {
            $ins = $pdo->prepare('INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)');
            $ins->execute(['Administrador', $adminEmail, $hash]);
        }
        echo "Admin inicial verificado\n";
    } else {
        echo "Aviso: ADMIN_EMAIL/ADMIN_PASSWORD no válidos; no se creó admin inicial\n";
    }

    echo "Base de datos lista\n";
} catch (Throwable $e) {
    fwrite(STDERR, 'Error de BD: ' . $e->getMessage() . "\n");
    exit(1);
}
