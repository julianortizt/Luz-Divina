<?php
$pageTitle = 'Reservar | Luz Divina Consultas Espirituales';
require_once __DIR__ . '/includes/bootstrap.php';
$lang=current_lang();
$config = require __DIR__ . '/config.php';
if(!module_enabled('booking_whatsapp') && !module_enabled('booking_form')){ header('Location: /index.php?lang='.$lang); exit; }
$services=[]; $ok=false; $err='';
try{ $services=db()->query("SELECT id,name_es,name_en,name_pt,name_fr,name_it FROM services WHERE active=1 ORDER BY id ASC")->fetchAll(); }catch(Throwable $e){}
if(module_enabled('booking_form') && $_SERVER['REQUEST_METHOD']==='POST'){
  if(!csrf_check($_POST['csrf'] ?? '')) { $err='Sesión inválida. Recarga la página.'; }
  else {
    $name=trim($_POST['name'] ?? ''); $email=trim($_POST['email'] ?? ''); $phone=trim($_POST['phone'] ?? '');
    $service_id=(int)($_POST['service_id'] ?? 0); $date=trim($_POST['preferred_date'] ?? ''); $msg=trim($_POST['message'] ?? '');
    if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) $err='Completa nombre y correo válidos.';
    else {
      try{
        $dt = $date!=='' ? date('Y-m-d H:i:s', strtotime($date)) : null;
        $st=db()->prepare("INSERT INTO bookings(service_id,name,email,phone,preferred_date,message,status) VALUES(,,,,,, 'new')");
        $st->execute([($service_id ?: null),$name,$email,$phone,$dt,$msg]);
        $ok=true;
      }catch(Throwable $e){ $err='No se pudo guardar la reserva. Intenta de nuevo.'; }
    }
  }
}
require_once __DIR__ . '/includes/header.php';
$selected=(int)($_GET['service'] ?? 0);
function L($arr,$lang,$key){ $k=$key.'_'.$lang; return $arr[$k] ?: ($arr[$key.'_es'] ?? ''); }
$wa = preg_replace('/\D+/', '', $config['whatsapp_number'] ?? '');
$waMsg = urlencode($config['whatsapp_message'] ?? 'Hola, deseo reservar una consulta.');
?>
<section class="page-hero"><div class="container"><span class="badge"><?= e(t('section.booking')) ?></span><h1><?= e(t('section.booking')) ?></h1><p><?= e(t('services.lead')) ?></p></div></section>
<section class="section"><div class="container grid-2">
  <div class="form-wrap reveal">
    <?php if(module_enabled('booking_whatsapp')): ?>
      <div class="notice ok" style="margin-bottom:1rem">Reserva rápida por WhatsApp. Te atenderemos personalmente para coordinar tu consulta.</div>
      <a class="btn btn-primary" href="https://wa.me/<?= e($wa) ?>text=<?= $waMsg ?>" target="_blank" rel="noopener">Reservar por WhatsApp</a>
      <?php if(module_enabled('booking_form')): ?><hr style="border:0;border-top:1px solid rgba(255,255,255,.1);margin:1.5rem 0"><?php endif; ?><?php endif; ?><?php if(module_enabled('booking_form')): ?>
      <?php if($ok): ?><div class="notice ok"><?= e(t('booking.success')) ?></div><?php endif; ?><?php if($err): ?><div class="notice err"><?= e($err) ?></div><?php endif; ?><form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div><label><?= e(t('booking.name')) ?></label><input name="name" required></div>
        <div><label><?= e(t('booking.email')) ?></label><input type="email" name="email" required></div>
        <div><label><?= e(t('booking.phone')) ?></label><input name="phone"></div>
        <div><label><?= e(t('booking.service')) ?></label><select name="service_id"><option value="0">--</option><?php foreach($services as $s): ?><option value="<?= (int)$s['id'] ?>" <?= $selected===(int)$s['id']?'selected':'' ?>><?= e(L($s,$lang,'name')) ?></option><?php endforeach; ?></select></div>
        <div class="full"><label><?= e(t('booking.date')) ?></label><input type="datetime-local" name="preferred_date"></div>
        <div class="full"><label><?= e(t('booking.message')) ?></label><textarea name="message"></textarea></div>
        <div class="full"><button class="btn btn-primary" type="submit"><?= e(t('btn.book')) ?></button></div>
      </form>
    <?php endif; ?></div>
  <div class="reveal">
    <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1200&q=80" alt="Lectura espiritual" style="border-radius:24px;border:1px solid var(--line);min-height:420px;object-fit:cover;width:100%">
    <div class="slogan-box" style="margin-top:1rem"><p><?= e(t('slogan')) ?></p></div>
  </div>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
