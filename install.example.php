<?php
declare(strict_types=1);
/*
 * Plantilla del instalador.
 * Copia este archivo como install.php, completa el formulario en el navegador
 * y elimina install.php inmediatamente después de instalar.
 * No subas install.php con credenciales reales al repositorio.
 */
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$configFile = __DIR__ . '/config.php';
$config = file_exists($configFile) ? require $configFile : [];
$defaults = require __DIR__ . '/config.example.php';
$defaults['db_name'] = '';
$defaults['db_user'] = '';
$defaults['db_pass'] = '';
$defaults['admin_email'] = '';
$defaults['admin_password'] = '';
$config = array_merge($defaults, is_array($config) ? $config : []);
$msg = '';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach (['app_name','db_host','db_port','db_name','db_user','db_pass','whatsapp_number','whatsapp_message','admin_email','admin_password','groq_api_key','groq_model','default_lang'] as $k) {
    if (isset($_POST[$k])) $config[$k] = trim((string)$_POST[$k]);
  }
  $config['whatsapp_number'] = preg_replace('/\D+/', '', $config['whatsapp_number']);
  $config['db_port'] = (int)$config['db_port'];
  try {
    $dsn = "mysql:host={$config['db_host']};port={$config['db_port']};charset={$config['db_charset']}";
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', $config['db_name']);
    if ($dbName === '') throw new RuntimeException('Nombre de BD inválido');
    // En hosting compartido la BD ya existe; si no hay permiso para crearla, seguimos con USE.
    try {
      $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    } catch (Throwable $ignored) {
    }
    $pdo->exec("USE `$dbName`");
    $sql = file_get_contents(__DIR__ . '/database.sql');
    $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);
    $sql = preg_replace('/CREATE DATABASE.*?;\s*/is', '', $sql);
    $sql = preg_replace('/USE\s+.*?;\s*/is', '', $sql);
    $stmts = array_filter(array_map('trim', preg_split('/;\s*\n/', $sql)));
    foreach ($stmts as $s) { if ($s !== '') $pdo->exec($s); }
    $hash = password_hash($config['admin_password'], PASSWORD_DEFAULT);
    $st = $pdo->prepare("SELECT id FROM admins WHERE email=? LIMIT 1");
    $st->execute([$config['admin_email']]);
    if ($st->fetch()) {
      $up = $pdo->prepare("UPDATE admins SET password_hash=?, name='Administrador' WHERE email=?");
      $up->execute([$hash, $config['admin_email']]);
    } else {
      $ins = $pdo->prepare("INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)");
      $ins->execute(['Administrador', $config['admin_email'], $hash]);
    }
    $export = "<?php\ndeclare(strict_types=1);\nreturn " . var_export($config, true) . ";\n";
    file_put_contents($configFile, $export);
    $msg = 'Instalación completada. Ya puedes iniciar sesión en /admin/login.php. Elimina install.php por seguridad.';
  } catch (Throwable $e) {
    $err = 'Error: ' . $e->getMessage();
  }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalador | Luz Divina</title><link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="login-wrap"><div class="card login-card form-wrap" style="width:min(760px,100%)">
  <div class="brand" style="margin-bottom:1rem"><span class="brand-mark">✦</span><div><strong>Luz Divina</strong><small>Instalador</small></div></div>
  <p class="muted">Configura la base de datos MySQL de Hostinger y crea el usuario administrador inicial.</p>
  <?php if ($msg): ?><div class="notice ok"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?>
  <form method="post" class="form-grid">
    <div class="full"><label>Nombre del sitio</label><input name="app_name" value="<?= htmlspecialchars($config['app_name'], ENT_QUOTES, 'UTF-8') ?>"></div>
    <div><label>DB Host</label><input name="db_host" value="<?= htmlspecialchars($config['db_host'], ENT_QUOTES, 'UTF-8') ?>" required></div>
    <div><label>DB Puerto</label><input name="db_port" type="number" value="<?= (int)$config['db_port'] ?>" required></div>
    <div><label>DB Nombre</label><input name="db_name" value="<?= htmlspecialchars($config['db_name'], ENT_QUOTES, 'UTF-8') ?>" required></div>
    <div><label>DB Usuario</label><input name="db_user" value="<?= htmlspecialchars($config['db_user'], ENT_QUOTES, 'UTF-8') ?>" required></div>
    <div><label>DB Contraseña</label><input name="db_pass" value="<?= htmlspecialchars($config['db_pass'], ENT_QUOTES, 'UTF-8') ?>"></div>
    <div><label>WhatsApp (con país)</label><input name="whatsapp_number" value="<?= htmlspecialchars($config['whatsapp_number'], ENT_QUOTES, 'UTF-8') ?>"></div>
    <div><label>Idioma por defecto</label><select name="default_lang"><?php foreach (['es','en','pt','fr','it'] as $l): ?><option value="<?= $l ?>" <?= $config['default_lang'] === $l ? 'selected' : '' ?>><?= strtoupper($l) ?></option><?php endforeach; ?></select></div>
    <div class="full"><label>Mensaje WhatsApp</label><input name="whatsapp_message" value="<?= htmlspecialchars($config['whatsapp_message'], ENT_QUOTES, 'UTF-8') ?>"></div>
    <div><label>Email admin</label><input type="email" name="admin_email" value="<?= htmlspecialchars($config['admin_email'], ENT_QUOTES, 'UTF-8') ?>" required></div>
    <div><label>Contraseña admin</label><input type="text" name="admin_password" value="<?= htmlspecialchars($config['admin_password'], ENT_QUOTES, 'UTF-8') ?>" required></div>
    <div class="full"><label>Groq API Key (opcional)</label><input name="groq_api_key" value="<?= htmlspecialchars($config['groq_api_key'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></div>
    <div><label>Modelo Groq</label><input name="groq_model" value="<?= htmlspecialchars($config['groq_model'] ?? 'llama-3.3-70b-versatile', ENT_QUOTES, 'UTF-8') ?>"></div>
    <div class="full"><button class="btn btn-primary" type="submit">Instalar / Configurar</button></div>
  </form>
</div></div></body></html>
