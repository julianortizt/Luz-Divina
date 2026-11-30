<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (is_admin()) { header('Location: /admin/index.php'); exit; }
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim($_POST['email'] ?? ''); $pass=(string)($_POST['password'] ?? '');
  if(!csrf_check($_POST['csrf'] ?? '')) $err='SesiÃ³n invÃ¡lida.';
  else {
    try{
      $st=db()->prepare("SELECT * FROM admins WHERE email=? LIMIT 1"); $st->execute([$email]); $admin=$st->fetch();
      if($admin && password_verify($pass, $admin['password_hash'])){
        session_regenerate_id(true);
        $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['name'];
        header('Location: /admin/index.php'); exit;
      } else $err='Credenciales incorrectas.';
    }catch(Throwable $e){ $err='Error de conexiÃ³n. Verifica la configuraciÃ³n de base de datos.'; }
  }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | Luz Divina</title><link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="login-wrap"><div class="card login-card form-wrap"><?php $cfg = require __DIR__ . '/../config.php'; ?>
<div class="brand" style="margin-bottom:1rem"><?php if(!empty($cfg['site_logo'])): ?><img src="<?= e($cfg['site_logo']) ?>" alt="<?= e($cfg['app_name'] ?? 'Luz Divina') ?>" class="brand-logo"><?php else: ?><span class="brand-mark">★</span><?php endif; ?><div><strong><?= e($cfg['app_name'] ?? 'Luz Divina') ?></strong><small>Panel Admin</small></div></div>
<?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?><form method="post" class="form-grid" style="grid-template-columns:1fr">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div><label>Email</label><input type="email" name="email" required></div>
<div><label>ContraseÃ±a</label><input type="password" name="password" required></div>
<div><button class="btn btn-primary" type="submit">Entrar</button></div>
</form><p class="muted" style="margin-top:1rem;font-size:.9rem">Usa el instalador en <code>/install.php</code> para configurar la BD y el admin inicial.</p></div></div>
</body></html>

