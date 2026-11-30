<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$config = require __DIR__ . '/../config.php';
require_admin();
function admin_header(string $title, string $active=''): void { global $config; ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($title) ?> | Admin Luz Divina</title><link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="/assets/css/style.css"></head><?php
$themeMode = $config['theme_mode'] ?? 'celestial';
$bar = preg_match('/^#[0-9a-fA-F]{6}$/',$config['theme_bar'] ?? '') ? $config['theme_bar'] : '#2a1b45';
$gf = preg_match('/^#[0-9a-fA-F]{6}$/',$config['theme_grad_from'] ?? '') ? $config['theme_grad_from'] : '#8fd3ff';
$gt = preg_match('/^#[0-9a-fA-F]{6}$/',$config['theme_grad_to'] ?? '') ? $config['theme_grad_to'] : '#2b184a';
$fontBody = $config['font_body'] ?? 'Manrope'; $fontHead=$config['font_heading'] ?? 'Cinzel';
$textAlign = (string)($config['text_align'] ?? 'left'); if(!in_array($textAlign,['left','center','justify'],true)) $textAlign='left';
$textBold = !empty($config['text_bold']) ? '600' : '400';
$bodyStyle = "--bar-color:".e($bar).";--grad-from:".e($gf).";--grad-to:".e($gt).";--font-body:'".e($fontBody)."',sans-serif;--font-heading:'".e($fontHead)."',serif;--text-align:".e($textAlign).";--text-weight:".e($textBold).";";
?>
<body class="theme-<?= e($themeMode) ?>" style="<?= $bodyStyle ?>">
<div class="admin-shell">
  <aside class="admin-side">
    <div class="brand" style="margin-bottom:1.5rem">
      <?php if(!empty($config['site_logo'])): ?><img src="<?= e($config['site_logo']) ?>" alt="<?= e($config['app_name'] ?? 'Luz Divina') ?>" class="brand-logo"><?php else: ?><span class="brand-mark">★</span><?php endif; ?>
      <div><strong><?= e($config['app_name'] ?? 'Luz Divina') ?></strong><small>Administración</small></div>
    </div>
    <nav>
      <a class="<?= $active==='dash'?'active':'' ?>" href="/admin/index.php">Dashboard</a>
      <?php if(module_enabled('shop')): ?><a class="<?= $active==='orders'?'active':'' ?>" href="/admin/orders.php">Pedidos</a><?php endif; ?>
      <?php if(module_enabled('booking_whatsapp')||module_enabled('booking_form')): ?><a class="<?= $active==='bookings'?'active':'' ?>" href="/admin/bookings.php">Reservas</a><?php endif; ?>
      <?php if(module_enabled('shop')): ?><a class="<?= $active==='products'?'active':'' ?>" href="/admin/products.php">Productos</a><?php endif; ?>
      <?php if(module_enabled('services')): ?><a class="<?= $active==='services'?'active':'' ?>" href="/admin/services.php">Servicios</a><?php endif; ?>
      <?php if(module_enabled('contact')): ?><a class="<?= $active==='contacts'?'active':'' ?>" href="/admin/contacts.php">Contactos</a><?php endif; ?>
      <a class="<?= $active==='testimonials'?'active':'' ?>" href="/admin/testimonials.php">Testimonios</a>
      <a class="<?= $active==='content'?'active':'' ?>" href="/admin/content.php">Contenido</a>
      <a class="<?= $active==='settings'?'active':'' ?>" href="/admin/settings.php">Ajustes</a>
      <a href="/index.php" target="_blank">Ver sitio</a>
      <a href="/admin/logout.php">Salir</a>
    </nav>
  </aside>
  <main class="admin-main">
<?php }
function admin_footer(): void { echo '</main></div></body></html>'; }
